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

namespace Splash\Connectors\ShippingBo\Models\Connector;

use RuntimeException;
use Splash\Connectors\ShippingBo\Dictionary\ApiEndpoints;
use Splash\Connectors\ShippingBo\Dictionary\AuthModes;
use Splash\Connectors\ShippingBo\Dictionary\ConfigKeys;
use Splash\Connectors\ShippingBo\Oauth2\SandboxClient;
use Splash\Connectors\ShippingBo\Oauth2\ShippingBoClient;
use Splash\Core\Client\Splash;
use Splash\Security\Oauth2\Dictionary\Oauth2AppModes;
use Splash\Security\Oauth2\Models\Oauth2Application;
use Splash\Security\Oauth2\Models\Oauth2ConnectorTrait;

/**
 * ShippingBo Connector Oauth2 Authentication
 *
 * Api User & Token remain the default authentication: Oauth2 is only used by
 * connections where it is selected, with the shared Splash application or a
 * private one.
 *
 * Methods declared here override the ones of Oauth2ConnectorTrait.
 */
trait Oauth2Trait
{
    use Oauth2ConnectorTrait {
        Oauth2ConnectorTrait::getSecuredActions as private getOauth2SecuredActions;
    }

    /**
     * Check if Connector authenticates with Oauth2
     */
    public function isOauth2Mode(): bool
    {
        return AuthModes::isOauth2($this->getParameter(AuthModes::KEY));
    }

    /**
     * {@inheritDoc}
     */
    public function getOauth2ClientCode(): string
    {
        return $this->isSandbox() ? SandboxClient::CODE : ShippingBoClient::CODE;
    }

    /**
     * {@inheritDoc}
     *
     * Sandbox uses its own well known application, others the shared Splash
     * application, from the process environment.
     */
    public function getSharedOauth2Application(): ?Oauth2Application
    {
        if ($this->isSandbox()) {
            return new Oauth2Application(SandboxClient::CLIENT_ID, SandboxClient::CLIENT_SECRET);
        }

        return Oauth2Application::fromEnv(ShippingBoClient::CLIENT_ID_VAR, ShippingBoClient::CLIENT_SECRET_VAR);
    }

    /**
     * Verify Oauth2 Authentication is Possible: an Application & its ID
     */
    protected function verifyOauth2Mode(): bool
    {
        if (!$this->verifyOauth2Application()) {
            return false;
        }
        if (!$this->getOauth2AppId()) {
            $isPrivate = (Oauth2AppModes::PRIVATE === $this->getOauth2AppMode());

            return Splash::log()->err(sprintf(
                "ShippingBo Application ID not set (%s)",
                $isPrivate ? ConfigKeys::APP_ID : ShippingBoClient::APP_ID_VAR
            ));
        }

        return true;
    }

    /**
     * Get ShippingBo Api Oauth2 Authentication Headers
     *
     * @throws RuntimeException
     *
     * @return array<string, int|string>
     */
    protected function getOauth2Headers(): array
    {
        $accessToken = $this->getTokenOrRefresh();
        if (!$accessToken) {
            throw new RuntimeException("No valid Oauth2 Access Token: connect to ShippingBo first");
        }

        return array(
            'Authorization' => sprintf("Bearer %s", $accessToken),
            'X-API-APP-ID' => (string) $this->getOauth2AppId(),
            'X-API-VERSION' => ApiEndpoints::VERSION,
            'User-Agent' => ApiEndpoints::USER_AGENT,
        );
    }

    /**
     * Get ShippingBo Application ID, sent as X-API-APP-ID
     *
     * Private Application ID is stored on the Connector, the shared one is
     * read from the process environment.
     */
    private function getOauth2AppId(): ?string
    {
        if (Oauth2AppModes::PRIVATE === $this->getOauth2AppMode()) {
            $appId = $this->getParameter(ConfigKeys::APP_ID);
        } elseif ($this->isSandbox()) {
            return SandboxClient::APP_ID;
        } else {
            $appId = Splash::input(ShippingBoClient::APP_ID_VAR);
        }

        return (is_scalar($appId) && !empty(trim((string) $appId))) ? trim((string) $appId) : null;
    }
}
