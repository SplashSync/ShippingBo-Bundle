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

use Httpful\Mime;
use Httpful\Request;
use RuntimeException;
use Splash\Connectors\ShippingBo\Connexion\RateLimiter;
use Splash\Connectors\ShippingBo\Dictionary\ApiEndpoints;
use Splash\Connectors\ShippingBo\Dictionary\ConfigKeys;
use Splash\Connectors\ShippingBo\Hydrator\Hydrator;
use Splash\Connectors\ShippingBo\Services\ShippingBoLocator;
use Splash\Metadata\Services\MetadataAdapter;
use Splash\OpenApi\Connexion\JsonConnexion;
use Splash\OpenApi\Interfaces\ConnexionInterface;
use Splash\OpenApi\Visitor\JsonVisitor;

/**
 * ShippingBo Connector Api Connexion, Hydrator, Visitors & Services
 */
trait ConnexionTrait
{
    /**
     * ShippingBo Api Connexion, built on first use
     */
    private ConnexionInterface $connexion;

    /**
     * Get Connector Api Connexion
     *
     * @throws RuntimeException
     */
    public function getConnexion() : ConnexionInterface
    {
        //====================================================================//
        // Safety Check
        if (!$this->selfTest()) {
            throw new RuntimeException("Self-test fails... Unable to create API Connexion!");
        }
        //====================================================================//
        // Connexion already created with the same Credentials
        $headers = $this->isOauth2Mode() ? $this->getOauth2Headers() : $this->getApiHeaders();
        if (isset($this->connexion) && $this->isSameHeaders($headers)) {
            return $this->connexion;
        }
        //====================================================================//
        // Httpful keeps the last Connexion as a static Template: reset it,
        // or the new Connexion inherits previous Authentication Headers
        Request::resetIni();
        //====================================================================//
        // Setup Api Connexion
        $this->connexion = new JsonConnexion($this->getApiHost(), $headers);
        $this->connexion->setRateLimiter(new RateLimiter());
        //====================================================================//
        // ShippingBo expects plain Json on Patch requests
        if (!$this->isSandbox()) {
            $this->connexion->setPatchMimeType(Mime::JSON);
        }

        return $this->connexion;
    }

    /**
     * Get Object Hydrator
     */
    public function getHydrator(): Hydrator
    {
        return $this->hydrator;
    }

    /**
     * Build the Api Visitor of a Model
     *
     * ShippingBo Api answers plain Json, objects are updated with PATCH.
     *
     * @param class-string $model
     */
    public function getVisitor(string $model): JsonVisitor
    {
        return new JsonVisitor(
            $this->getRestAdapter(),
            $this->getConnexion(),
            $this->getHydrator(),
            $model,
        );
    }

    /**
     * Get Splash Metadata Adapter
     */
    public function getMetadataAdapter(): MetadataAdapter
    {
        return $this->metadataAdapter;
    }

    /**
     * Get ShippingBo Services Locator
     */
    public function getLocator(): ShippingBoLocator
    {
        return $this->locator->configure($this);
    }

    /**
     * Get ShippingBo Api Host
     *
     * Sandbox connections target the configured host, others the production Api.
     */
    private function getApiHost(): string
    {
        $wsHost = $this->getParameter(ConfigKeys::WS_HOST);

        return ($this->isSandbox() && is_string($wsHost) && !empty($wsHost))
            ? $wsHost
            : ApiEndpoints::HOST
        ;
    }

    /**
     * Get ShippingBo Api Authentication Headers
     *
     * @return array<string, int|string>
     */
    private function getApiHeaders(): array
    {
        $apiUser = $this->getParameter(ConfigKeys::API_USER);
        $apiKey = $this->getParameter(ConfigKeys::API_KEY);

        return array(
            'X-API-USER' => is_string($apiUser) ? $apiUser : "",
            'X-API-TOKEN' => is_string($apiKey) ? $apiKey : "",
            'X-API-VERSION' => ApiEndpoints::VERSION,
            'User-Agent' => ApiEndpoints::USER_AGENT,
        );
    }

    /**
     * Check if current Connexion was built with the same Authentication Headers
     *
     * A refreshed Oauth2 token, or another Api User, needs a new Connexion.
     *
     * @param array<string, int|string> $headers
     */
    private function isSameHeaders(array $headers): bool
    {
        $current = $this->connexion->getTemplate()->headers;
        foreach ($headers as $name => $value) {
            if (($current[$name] ?? null) != $value) {
                return false;
            }
        }

        return true;
    }
}
