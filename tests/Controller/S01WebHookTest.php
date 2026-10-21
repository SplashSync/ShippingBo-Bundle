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
use Splash\Bundle\Phpunit\Assertions\ConnectorValidator;
use Splash\Bundle\Phpunit\ConnectorTestCase;
use Splash\Connectors\ShippingBo\Connector\ShippingBoConnector;
use Splash\Core\Dictionary\SplOperations;
use Splash\Validator\Assertions\Objects\CommitValidator;
use Symfony\Component\HttpFoundation\JsonResponse;

/**
 * Test of ShippingBo Connector WebHook Controller
 */
class S01WebHookTest extends ConnectorTestCase
{
    /**
     * Connector Server ID
     */
    const CONNECTOR = 'ThisIsSandBoxWsId';

    /**
     * Connector Webhook Action
     */
    const ACTION = 'index';

    /**
     * Test Connector Loading
     *
     * @throws Exception
     */
    public function testConnectorLoading(): void
    {
        Assert::assertInstanceOf(ShippingBoConnector::class, self::getConnector(self::CONNECTOR));
    }

    /**
     * Test WebHook HTTP Methods
     *
     * @throws Exception
     */
    public function testWebhookMethods(): void
    {
        $connector = self::getConnector(self::CONNECTOR);
        //====================================================================//
        // PING -> OK
        ConnectorValidator::assertPublicActionWorks($connector, null, array(), "GET");
        Assert::assertStringContainsString("Pong", ConnectorValidator::getResponseContents());
        ConnectorValidator::assertPublicActionWorks($connector, self::ACTION, array(), "GET");
        Assert::assertStringContainsString("Pong", ConnectorValidator::getResponseContents());
        //====================================================================//
        // POST without Contents, PUT, PATCH, DELETE -> BAD_REQUEST
        foreach (array("POST", "PUT", "PATCH", "DELETE") as $method) {
            ConnectorValidator::assertPublicActionFail($connector, self::ACTION, array(), $method);
            Assert::assertEquals(JsonResponse::HTTP_BAD_REQUEST, self::getResponseCode());
        }
    }

    /**
     * Test WebHook with Errors
     *
     * @throws Exception
     */
    public function testWebhookErrors(): void
    {
        $connector = self::getConnector(self::CONNECTOR);
        $malformed = array(
            // Empty Contents
            "Empty" => array(),
            // Partial Contents
            "Partial" => array("object" => array()),
            // No Type Contents
            "NoType" => array("object" => array("ids" => uniqid())),
            // No Id Contents
            "NoId" => array("object_class" => "Order", "object" => array("noId" => uniqid())),
            // Wrong Ids Contents
            "WrongId" => array("object_class" => "Product", "object" => array("id" => "")),
        );
        foreach ($malformed as $contents) {
            ConnectorValidator::assertPublicActionFail($connector, self::ACTION, $contents, "POST");
            Assert::assertEquals(JsonResponse::HTTP_BAD_REQUEST, self::getResponseCode());
        }
    }

    /**
     * Test WebHook Updates
     *
     * @dataProvider webHooksInputsProvider
     *
     * @throws Exception
     */
    public function testWebhookOkRequest(array $data, string $objectType, string $action, string $objectId): void
    {
        $connector = self::getConnector(self::CONNECTOR);
        //====================================================================//
        // POST MODE
        ConnectorValidator::assertPublicActionWorks($connector, self::ACTION, $data, "POST");
        Assert::assertEquals(JsonResponse::HTTP_OK, self::getResponseCode());
        CommitValidator::assertIsLastCommitted($action, $objectType, $objectId);
        //====================================================================//
        // JSON POST MODE
        ConnectorValidator::assertPublicActionWorks($connector, self::ACTION, $data, "JSON");
        Assert::assertEquals(JsonResponse::HTTP_OK, self::getResponseCode());
        CommitValidator::assertIsLastCommitted($action, $objectType, $objectId);
    }

    /**
     * Generate Fake Inputs for WebHook Requests
     *
     * @return array<string, array>
     */
    public function webHooksInputsProvider(): array
    {
        $hooks = array();
        //====================================================================//
        // Add Products & Orders WebHooks
        foreach (array("Product", "Order") as $objectType) {
            for ($i = 0; $i < 10; $i++) {
                $uniqueId = uniqid($objectType."-");
                $hooks[$uniqueId] = array(
                    array("object_class" => $objectType, "object" => array("id" => $uniqueId)),
                    $objectType,
                    SplOperations::UPDATE,
                    $uniqueId,
                );
            }
        }

        return $hooks;
    }

    /**
     * Get Webhook Response Code from Json Contents
     */
    private static function getResponseCode(): int
    {
        $response = json_decode(ConnectorValidator::getResponseContents(), true);
        Assert::assertIsArray($response);
        Assert::assertArrayHasKey("code", $response);
        Assert::assertIsInt($response["code"]);

        return $response["code"];
    }
}
