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
use Splash\Bundle\Phpunit\SymfonyBridge;
use Splash\Connectors\ShippingBo\Connector\ShippingBoConnector;
use Splash\Connectors\ShippingBo\Dictionary\WebhooksSignature;
use Splash\Connectors\ShippingBo\Oauth2\SandboxClient;
use Splash\Connectors\ShippingBo\Services\WebhooksManager;
use Splash\Core\Dictionary\SplOperations;
use Splash\Validator\Assertions\Objects\CommitValidator;
use Symfony\Component\HttpFoundation\JsonResponse;

/**
 * Test of ShippingBo WebHooks Signature, in Oauth2 Mode
 *
 * Each WebHook call is signed with the Application client secret, here the
 * well known Sandbox application.
 */
class S06WebHooksSignatureTest extends ConnectorTestCase
{
    /**
     * Connector Server ID, Oauth2 Mode
     */
    const CONNECTOR = 'ThisIsSandBoxOauth2WsId';

    /**
     * Connector WebHook Action Path
     */
    const PATH = '/ws/shippingbo/'.self::CONNECTOR.'/index';

    /**
     * Test Connector is in Oauth2 Mode, with the Sandbox Application
     *
     * @throws Exception
     */
    public function testConnectorLoading(): void
    {
        $connector = self::getConnector(self::CONNECTOR);
        Assert::assertInstanceOf(ShippingBoConnector::class, $connector);
        Assert::assertTrue($connector->isOauth2Mode());
        Assert::assertSame(SandboxClient::CLIENT_SECRET, $connector->getOauth2Application()?->getClientSecret());
    }

    /**
     * Test Ping is not Signed
     *
     * @throws Exception
     */
    public function testPingIsNotSigned(): void
    {
        Assert::assertSame(JsonResponse::HTTP_OK, $this->sendWebHook("GET", "", null));
        Assert::assertStringContainsString(
            "Pong",
            (string) SymfonyBridge::getTestClient()->getResponse()->getContent()
        );
    }

    /**
     * Test WebHooks with Missing or Wrong Signatures are Rejected
     *
     * @dataProvider wrongSignaturesProvider
     *
     * @throws Exception
     */
    public function testWrongSignatureIsRejected(?string $secret, ?string $tamper): void
    {
        $contents = self::getContents(uniqid("Order-"));
        $signature = $secret ? WebhooksManager::sign($contents, $secret) : null;
        Assert::assertSame(
            JsonResponse::HTTP_UNAUTHORIZED,
            $this->sendWebHook("POST", $tamper ?? $contents, $signature)
        );
        Assert::assertStringContainsString(
            "Invalid webhook signature",
            (string) SymfonyBridge::getTestClient()->getResponse()->getContent()
        );
    }

    /**
     * Test Signed WebHooks are Processed
     *
     * @throws Exception
     */
    public function testSignedWebHookIsProcessed(): void
    {
        $objectId = uniqid("Order-");
        $contents = self::getContents($objectId);
        $signature = WebhooksManager::sign($contents, SandboxClient::CLIENT_SECRET);
        Assert::assertSame(JsonResponse::HTTP_OK, $this->sendWebHook("POST", $contents, $signature));
        CommitValidator::assertIsLastCommitted(SplOperations::UPDATE, "Order", $objectId);
    }

    /**
     * Missing & Wrong Signatures
     *
     * @return array<string, array<null|string>>
     */
    public function wrongSignaturesProvider(): array
    {
        return array(
            "NoSignature" => array(null, null),
            "WrongSecret" => array("ThisIsNotTheClientSecret", null),
            "TamperedBody" => array(SandboxClient::CLIENT_SECRET, self::getContents("Tampered")),
        );
    }

    /**
     * Send a WebHook Request, with its Signature
     *
     * @return int Response Status Code
     */
    private function sendWebHook(string $method, string $contents, ?string $signature): int
    {
        $server = array("CONTENT_TYPE" => "application/json");
        if ($signature) {
            $server["HTTP_".strtoupper(str_replace("-", "_", WebhooksSignature::HEADER))] = $signature;
        }
        $client = SymfonyBridge::getTestClient();
        $client->request($method, self::PATH, array(), array(), $server, $contents);

        return $client->getResponse()->getStatusCode();
    }

    /**
     * Build WebHook Json Contents for an Order
     */
    private static function getContents(string $objectId): string
    {
        return (string) json_encode(array(
            "object_class" => "Order",
            "object" => array("id" => $objectId),
        ));
    }
}
