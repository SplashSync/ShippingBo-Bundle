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
use Splash\Connectors\ShippingBo\Oauth2\SandboxClient;
use Splash\Connectors\ShippingBo\Test\Models\SecuredActionsTrait;
use Splash\Security\Oauth2\Dictionary\Oauth2Parameters;
use Symfony\Bundle\FrameworkBundle\KernelBrowser;
use Symfony\Component\BrowserKit\HttpBrowser;
use Symfony\Component\HttpClient\HttpClient;
use Symfony\Component\HttpFoundation\Response;

/**
 * Test of ShippingBo Oauth2 Authentication, against the Api Sandbox
 *
 * Complete flow: connect, authorize on the sandbox, callback, refresh, revoke.
 */
class S03Oauth2FlowTest extends ConnectorTestCase
{
    use SecuredActionsTrait;

    /**
     * Connector Server ID, without Api User
     */
    const CONNECTOR = 'ThisIsSandBoxOauth2WsId';

    /**
     * Connector Server ID, with Api User & Token
     */
    const CREDENTIALS_CONNECTOR = 'ThisIsSandBoxWsId';

    /**
     * Connector Name
     */
    const CONNECTOR_NAME = 'shippingbo';

    /**
     * Sandbox User & Password, registered by the Sandbox image at startup
     */
    const SANDBOX_USER = "toolkit";

    /**
     * Test Authentication Mode Selection
     *
     * @throws Exception
     */
    public function testAuthenticationModes(): void
    {
        //====================================================================//
        // No Authentication Mode => Api User Mode, untouched
        $connector = self::getConnector(self::CREDENTIALS_CONNECTOR);
        Assert::assertInstanceOf(ShippingBoConnector::class, $connector);
        Assert::assertFalse($connector->isOauth2Mode());
        Assert::assertTrue($connector->selfTest());
        //====================================================================//
        // Oauth2 Mode Selected => Oauth2, with the Sandbox Application
        $connector = self::getConnector(self::CONNECTOR);
        Assert::assertInstanceOf(ShippingBoConnector::class, $connector);
        Assert::assertTrue($connector->isOauth2Mode());
        Assert::assertSame(SandboxClient::CODE, $connector->getOauth2ClientCode());
        Assert::assertSame(SandboxClient::CLIENT_ID, $connector->getOauth2Application()?->getClientId());
        Assert::assertTrue($connector->selfTest());
    }

    /**
     * The complete flow: connect, authorize, callback, refresh, revoke
     *
     * @throws Exception
     */
    public function testCompleteOauth2Flow(): void
    {
        $client = $this->getAuthenticatedClient();
        $this->revoke($client);
        Assert::assertFalse(self::getConnector(self::CONNECTOR)->connect(), "Connect succeeded without Token");
        //====================================================================//
        // Connect => Redirect to the Sandbox Authorization page
        $authorizationUrl = $this->connect($client);
        Assert::assertStringStartsWith(SandboxClient::ENDPOINT."/authorize", $authorizationUrl);
        //====================================================================//
        // Authorize on the Sandbox, as the user would
        $callbackUrl = $this->authorize($authorizationUrl);
        Assert::assertStringStartsWith(self::getMasterUrl()."?", $callbackUrl);
        //====================================================================//
        // Callback => Access Token is stored, along with its Application
        $client->request("GET", $callbackUrl);
        self::assertClosingResponse($client->getResponse());
        $connector = self::getConnector(self::CONNECTOR);
        $accessToken = $connector->getParameter(Oauth2Parameters::ACCESS_TOKEN);
        Assert::assertIsArray($accessToken);
        Assert::assertNotEmpty($accessToken["access_token"] ?? null);
        Assert::assertNotEmpty($accessToken["refresh_token"] ?? null);
        Assert::assertSame(SandboxClient::CLIENT_ID, $connector->getParameter(Oauth2Parameters::TOKEN_CLIENT_ID));
        //====================================================================//
        // Connector now reads the Api with this Token
        Assert::assertTrue($connector->connect(), "Connector cannot read the Api with the received Token");
        //====================================================================//
        // Sandbox Api is open: ensure Oauth2 headers are really sent
        Assert::assertInstanceOf(ShippingBoConnector::class, $connector);
        $headers = $connector->getConnexion()->getTemplate()->headers;
        $bearer = "Bearer ".self::toTokenString($accessToken["access_token"]);
        Assert::assertSame($bearer, $headers["Authorization"] ?? null);
        Assert::assertSame(SandboxClient::APP_ID, $headers["X-API-APP-ID"] ?? null);
        Assert::assertArrayNotHasKey("X-API-USER", $headers);
        //====================================================================//
        // Refresh => A new Access Token replaces the previous one
        $client->request("GET", self::getSecuredUrl("refresh"));
        self::assertClosingResponse($client->getResponse());
        $refreshed = self::getConnector(self::CONNECTOR)->getParameter(Oauth2Parameters::ACCESS_TOKEN);
        Assert::assertIsArray($refreshed);
        Assert::assertNotEmpty($refreshed["access_token"] ?? null);
        Assert::assertNotSame($accessToken["access_token"], $refreshed["access_token"]);
        //====================================================================//
        // Revoke => Nothing is left
        $this->revoke($client);
        $connector = self::getConnector(self::CONNECTOR);
        Assert::assertEmpty($connector->getParameter(Oauth2Parameters::ACCESS_TOKEN));
        Assert::assertFalse($connector->connect(), "Connector still reads the Api after Revoke");
    }

    //====================================================================//
    // PRIVATE METHODS
    //====================================================================//

    /**
     * Start the Authorization Flow, and get the Provider Authorization Url
     */
    private function connect(KernelBrowser $client): string
    {
        $client->request("GET", self::getSecuredUrl("connect"));
        $response = $client->getResponse();
        Assert::assertSame(
            Response::HTTP_FOUND,
            $response->getStatusCode(),
            "Connect did not redirect: ".substr((string) $response->getContent(), 0, 500)
        );
        $authorizationUrl = $response->headers->get("Location");
        Assert::assertIsString($authorizationUrl);

        return $authorizationUrl;
    }

    /**
     * Log in on the Sandbox, then follow the Authorization Url
     *
     * @return string Callback url, carrying the authorization code & state
     */
    private function authorize(string $authorizationUrl): string
    {
        $browser = new HttpBrowser(HttpClient::create());
        $browser->followRedirects(false);
        //====================================================================//
        // Load the Login Page, for its Csrf Token, then Submit the Login Form
        $crawler = $browser->request("GET", SandboxClient::ENDPOINT."/admin/login");
        $csrfInput = $crawler->filterXPath('//input[@name="_csrf_token"]');
        $browser->request("POST", SandboxClient::ENDPOINT."/admin/login_check", array(
            "_username" => self::SANDBOX_USER,
            "_password" => self::SANDBOX_USER,
            "_csrf_token" => (string) ($csrfInput->count() ? $csrfInput->attr("value") : null),
        ));
        Assert::assertSame(302, $browser->getInternalResponse()->getStatusCode(), "Sandbox login failed");
        //====================================================================//
        // Follow the Authorization Url: the Sandbox approves & calls back
        $browser->request("GET", $authorizationUrl);
        $response = $browser->getInternalResponse();
        Assert::assertSame(
            302,
            $response->getStatusCode(),
            "Sandbox did not redirect back: ".substr($response->getContent(), 0, 500)
        );
        $callbackUrl = $response->getHeader("Location");
        Assert::assertIsString($callbackUrl);
        Assert::assertStringContainsString("code=", $callbackUrl, "No authorization code in Sandbox callback");

        return $callbackUrl;
    }

    /**
     * Revoke the Connector Access Token, so that each test starts clean
     */
    private function revoke(KernelBrowser $client): void
    {
        $client->request("GET", self::getSecuredUrl("revoke"));
        self::assertClosingResponse($client->getResponse());
    }

    /**
     * Master Action Url of the Connector, i.e. its Redirect Uri
     */
    private static function getMasterUrl(): string
    {
        return sprintf("%s/ws/%s", self::HOST, self::CONNECTOR_NAME);
    }

    /**
     * Secured Action Url of the Connector
     */
    private static function getSecuredUrl(string $action): string
    {
        return self::getSecuredActionUrl(self::CONNECTOR_NAME, self::CONNECTOR, $action);
    }

    /**
     * Ensure a Token Value is a String
     */
    private static function toTokenString(mixed $value): string
    {
        Assert::assertIsString($value);

        return $value;
    }

    /**
     * Ensure a Response is the closing page of a completed flow
     */
    private static function assertClosingResponse(Response $response): void
    {
        Assert::assertSame(
            Response::HTTP_OK,
            $response->getStatusCode(),
            "Flow was refused: ".substr((string) $response->getContent(), 0, 500)
        );
        Assert::assertStringContainsString("window.close()", (string) $response->getContent());
    }
}
