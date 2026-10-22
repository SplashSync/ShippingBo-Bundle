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

namespace Splash\Connectors\ShippingBo\Oauth2;

use League\OAuth2\Client\Token\AccessToken;
use League\OAuth2\Client\Tool\BearerAuthorizationTrait;
use Splash\Connectors\ShippingBo\Dictionary\ApiEndpoints;
use Splash\Security\Oauth2\Models\ConfigurableProvider;

/**
 * Oauth2 Client for ShippingBo Api Sandbox
 *
 * The sandbox registers its own Oauth2 application at startup, with well
 * known credentials: see docker/sandbox/Dockerfile.
 */
class SandboxClient extends ConfigurableProvider
{
    use BearerAuthorizationTrait;

    /**
     * Knpu Oauth2 Client Code
     */
    const CODE = "shippingbo_sandbox";

    /**
     * ShippingBo Api Sandbox, also its Oauth2 Authorization Server
     */
    const ENDPOINT = "http://sandbox.shipping-bo.local";

    /**
     * Sandbox Application Client ID (not a secret)
     */
    const CLIENT_ID = "ShippingBoSandbox";

    /**
     * Sandbox Application Client Secret (not a secret)
     */
    const CLIENT_SECRET = "ShippingBoSandboxSecret";

    /**
     * Sandbox Application ID, sent as X-API-APP-ID
     */
    const APP_ID = "ShippingBoSandbox";

    /**
     * {@inheritDoc}
     */
    public function getBaseAuthorizationUrl(): string
    {
        return sprintf("%s/authorize", self::ENDPOINT);
    }

    /**
     * {@inheritDoc}
     */
    public function getBaseAccessTokenUrl(array $params): string
    {
        return sprintf("%s/token", self::ENDPOINT);
    }

    /**
     * {@inheritDoc}
     */
    public function getResourceOwnerDetailsUrl(AccessToken $token): string
    {
        return sprintf("%s%s", self::ENDPOINT, ApiEndpoints::USER_ME);
    }

    /**
     * {@inheritDoc}
     */
    protected function getDefaultScopes(): array
    {
        return array("USER");
    }

    /**
     * {@inheritDoc}
     *
     * @SuppressWarnings(UnusedFormalParameter)
     */
    protected function createResourceOwner(array $response, AccessToken $token)
    {
        // Nothing to Do Here
        /** @phpstan-ignore-line  */
    }
}
