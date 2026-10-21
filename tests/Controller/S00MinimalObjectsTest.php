<?php

/*
 *  This file is part of SplashSync Project.
 *
 *  Copyright (C) Splash Sync  <www.splashsync.com>
 *
 *  This program is distributed in the hope that it will be useful,
 *  but WITHOUT ANY WARRANTY; without even the implied warranty of
 *  MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.
 *
 *  For the full copyright and license information, please view the LICENSE
 *  file that was distributed with this source code.
 */

namespace Splash\Connectors\ShippingBo\Test\Controller;

use Exception;
use PHPUnit\Framework\Assert;
use Splash\Bundle\Phpunit\ConnectorTestCase;
use Splash\Connectors\ShippingBo\Connector\ShippingBoConnector;
use Splash\Connectors\ShippingBo\Services\Product\WarehouseSlotsManager;
use Splash\Validator\Phpunit\TestContext;
use Splash\Validator\Phpunit\Tests\Create\ObjectCreateTest;
use Splash\Validator\Phpunit\TestSequences;

/**
 * Add Minimal Number of Objects on ShippingBo Sandbox
 */
class S00MinimalObjectsTest extends ConnectorTestCase
{
    /**
     * Connector Server ID
     */
    const CONNECTOR = 'ThisIsSandBoxWsId';

    /**
     * Connector Test Sequence
     */
    const SEQUENCE = 'ShippingBo Sandbox';

    /**
     * Minimum Number of Addresses on Sandbox
     */
    const MIN_ADDRESSES = 200;

    /**
     * Minimum Number of Warehouse Slots on Sandbox
     */
    const MIN_SLOTS = 2;

    /**
     * Connector is loaded, and is the ShippingBo one
     *
     * @throws Exception
     */
    public function testConnectorLoading(): void
    {
        Assert::assertInstanceOf(ShippingBoConnector::class, self::getConnector(self::CONNECTOR));
    }

    /**
     * Ensure at least Two Hundred Addresses are Created
     * This avoid collisions when reading multiple objects
     *
     * @throws Exception
     */
    public function testAtLeastTwoHundredsAddresses(): void
    {
        $objectType = "Address";
        TestSequences::configure(self::SEQUENCE);
        TestContext::init(self::SEQUENCE, $objectType);
        //====================================================================//
        // Count Existing Addresses
        $rawList = self::getShippingBoConnector()->getObjectList($objectType);
        $count = $rawList['meta']['current'] ?? 0;
        //====================================================================//
        // Create Missing Addresses with Fake Data
        $createTest = new ObjectCreateTest();
        while ($count < self::MIN_ADDRESSES) {
            $dataset = $createTest->generateDataset($objectType);
            Assert::assertNotEmpty($dataset);
            $createTest->executeFromModule($objectType, $dataset, false);
            $count++;
        }
    }

    /**
     * Ensure at least Two Warehouse Slots are Created & Writable
     *
     * @throws Exception
     */
    public function testAtLeastTwoWarehouseSlots(): void
    {
        $connector = self::getShippingBoConnector();
        $warehouseSlotManager = $connector->getLocator()->getWarehouseSlotsManager();
        //====================================================================//
        // Count Number of Warehouses Slots
        Assert::assertTrue($connector->connect());
        Assert::assertTrue($warehouseSlotManager->fetchWarehouseSlots());
        $count = count($warehouseSlotManager->getActiveSlots());
        //====================================================================//
        // Add Warehouses Slots
        while ($count < self::MIN_SLOTS) {
            $count++;
            $response = $connector->getConnexion()->post("/warehouse_slots", array(
                "name" => sprintf("TestSlot%d", $count)
            ));
            Assert::assertIsArray($response);
        }
        //====================================================================//
        // Register All Slots as Writable
        Assert::assertTrue($connector->connect());
        Assert::assertTrue($warehouseSlotManager->fetchWarehouseSlots());
        $activeSlots = $warehouseSlotManager->getActiveSlots();
        Assert::assertNotEmpty($activeSlots);
        $connector->setParameter(
            WarehouseSlotsManager::WRITE,
            array_map(fn (array $whSlot) => $whSlot["id"], $activeSlots)
        );
        $connector->updateConfiguration();
    }

    /**
     * Get ShippingBo Sandbox Connector
     *
     * @throws Exception
     */
    private static function getShippingBoConnector(): ShippingBoConnector
    {
        $connector = self::getConnector(self::CONNECTOR);
        Assert::assertInstanceOf(ShippingBoConnector::class, $connector);

        return $connector;
    }
}
