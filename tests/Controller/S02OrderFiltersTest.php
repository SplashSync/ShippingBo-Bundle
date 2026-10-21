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

use DateTime;
use Exception;
use PHPUnit\Framework\Assert;
use Splash\Bundle\Phpunit\ConnectorTestCase;
use Splash\Connectors\ShippingBo\Connector\ShippingBoConnector;
use Splash\Connectors\ShippingBo\Dictionary\ConfigKeys;
use Splash\Validator\Phpunit\TestContext;
use Splash\Validator\Phpunit\TestFields;
use Splash\Validator\Phpunit\Tests\Write\ObjectWritingTest;
use Splash\Validator\Phpunit\TestSequences;

/**
 * Test of ShippingBo Connector Order Filters
 */
class S02OrderFiltersTest extends ConnectorTestCase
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
     * Response of Rejected Orders Creation
     */
    const REJECTED = 'REJECTED';

    /**
     * Verify Connector Setup
     *
     * @throws Exception
     */
    public function testCheckConnectorSetup(): void
    {
        $connector = self::getShippingBoConnector();
        //====================================================================//
        // Setup Connector
        $minDate = new DateTime('2000-01-01');
        $connector->setParameter(ConfigKeys::MIN_OBJECT_DATE, $minDate);
        $connector->updateConfiguration();
        //====================================================================//
        // Verify
        Assert::assertEquals($minDate, $connector->getParameter(ConfigKeys::MIN_OBJECT_DATE));
        Assert::assertEquals(array(
            "DropShipping" => "REJECTED",
            "Colissimo" => "default"
        ), $connector->getParameter(ConfigKeys::SHIPPING_METHODS));
        Assert::assertEquals(array(
            "AllowedWebsite" => "pass",
            "RejectedWebsite" => "REJECTED"
        ), $connector->getParameter(ConfigKeys::ORDER_ORIGINS));
    }

    /**
     * Test Order Filtered / Rejected by Fields Values
     *
     * @dataProvider orderDataProvider
     *
     * @throws Exception
     */
    public function testOrderFiltered(string $fieldId, string $value, bool $rejected): void
    {
        $objectType = "Order";
        TestSequences::configure(self::SEQUENCE);
        TestContext::init(self::SEQUENCE, $objectType);
        $connector = self::getShippingBoConnector();
        //====================================================================//
        // Get Target Field
        $field = TestFields::getAll($objectType)->get($fieldId);
        Assert::assertNotNull($field);
        //====================================================================//
        // Generate Dummy Object Data & Force Tested Value
        $dataset = (new ObjectWritingTest())->generateDataset($objectType, $field);
        Assert::assertIsArray($dataset);
        $dataset[$fieldId] = $value;
        //====================================================================//
        // Verify Create Works, or is Rejected
        $objectId = $connector->setObject($objectType, null, $dataset);
        if ($rejected) {
            Assert::assertEquals(self::REJECTED, $objectId);

            return;
        }
        Assert::assertIsString($objectId);
        Assert::assertNotEquals(self::REJECTED, $objectId);
    }

    /**
     * Get Order Tested Fields.
     *
     * @return array<string, array>
     */
    public function orderDataProvider() : array
    {
        return array(
            // Filter Orders by Date
            "DateOk" => array("origin_created_at", "2001-01-01 00:00:00", false),
            "DateKo" => array("origin_created_at", "1998-01-01 00:00:00", true),
            // Filter Orders by Delivery method
            "MethodOk" => array("chosen_delivery_service", "Colissimo", false),
            "MethodOk2" => array("chosen_delivery_service", "DPD", false),
            "MethodKo" => array("chosen_delivery_service", "DropShipping", true),
            // Filter Orders by Origin
            "OriginOk" => array("origin", "AllowedWebsite", false),
            "OriginOk2" => array("origin", "AnyWebsite", false),
            "OriginKo" => array("origin", "RejectedWebsite", true),
        );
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
