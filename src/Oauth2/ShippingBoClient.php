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
use Splash\Connectors\ShippingBo\Dictionary\Oauth2Scopes;
use Splash\Security\Oauth2\Models\ConfigurableProvider;

/**
 * Oauth2 Client for ShippingBo Production Api
 *
 * Credentials of the shared Splash application are read from the process
 * environment, never from the container parameters.
 */
class ShippingBoClient extends ConfigurableProvider
{
    use BearerAuthorizationTrait;

    /**
     * Knpu Oauth2 Client Code
     */
    const CODE = "shippingbo";

    /**
     * ShippingBo Oauth2 Authorization Server
     */
    const SERVER = "https://oauth.shippingbo.com";

    /**
     * Environment Variable of the Shared Application Client ID
     */
    const CLIENT_ID_VAR = "SHIPPINGBO_CLIENT_ID";

    /**
     * Environment Variable of the Shared Application Client Secret
     */
    const CLIENT_SECRET_VAR = "SHIPPINGBO_CLIENT_SECRET";

    /**
     * Environment Variable of the Shared Application ID (X-API-APP-ID header)
     */
    const APP_ID_VAR = "SHIPPINGBO_APP_ID";

    /**
     * {@inheritDoc}
     */
    public function getBaseAuthorizationUrl(): string
    {
        return sprintf("%s/oauth/authorize", self::SERVER);
    }

    /**
     * {@inheritDoc}
     */
    public function getBaseAccessTokenUrl(array $params): string
    {
        return sprintf("%s/oauth/token", self::SERVER);
    }

    /**
     * {@inheritDoc}
     */
    public function getResourceOwnerDetailsUrl(AccessToken $token): string
    {
        return sprintf("%s%s", ApiEndpoints::HOST, ApiEndpoints::USER_ME);
    }

    /**
     * {@inheritDoc}
     */
    protected function getDefaultScopes(): array
    {
        return Oauth2Scopes::REQUESTED;
    }

    /**
     * {@inheritDoc}
     */
    protected function getScopeSeparator(): string
    {
        return ' ';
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
