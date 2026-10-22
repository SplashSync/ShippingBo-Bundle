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

use ArrayObject;
use Exception;
use Splash\Connectors\ShippingBo\Dictionary\ApiEndpoints;
use Splash\Connectors\ShippingBo\Dictionary\ConfigKeys;
use Splash\Core\Client\Splash;
use Splash\OpenApi\Action;

/**
 * ShippingBo Connector Administration: Ping, Connect, Self-Test & Information
 */
trait AdminTrait
{
    /**
     * {@inheritdoc}
     */
    public function ping() : bool
    {
        //====================================================================//
        // Safety Check => Verify Self-test Pass
        if (!$this->selfTest()) {
            return false;
        }

        //====================================================================//
        // Perform Ping Test
        try {
            return Action\Ping::execute($this->getConnexion(), ApiEndpoints::PING);
        } catch (Exception $exception) {
            return Splash::log()->err($exception->getMessage());
        }
    }

    /**
     * {@inheritdoc}
     */
    public function connect() : bool
    {
        //====================================================================//
        // Safety Check => Verify Self-test Pass
        if (!$this->selfTest()) {
            return false;
        }

        //====================================================================//
        // Perform Connect Test
        try {
            if (!Action\Connect::execute($this->getConnexion(), ApiEndpoints::PING)) {
                return false;
            }
        } catch (Exception $exception) {
            return Splash::log()->err($exception->getMessage());
        }

        try {
            //====================================================================//
            // Get Available Shipping Methods
            if (!$this->fetchShippingMethods()) {
                return false;
            }
        } catch (Exception $exception) {
            return Splash::log()->err($exception->getMessage());
        }
        //====================================================================//
        // Get Logistic Services Choices
        $this->fetchLogisticServices();
        //====================================================================//
        // Update Connector Settings
        $this->updateConfiguration();

        return true;
    }

    /**
     * {@inheritdoc}
     */
    public function informations(ArrayObject  $informations) : ArrayObject
    {
        //====================================================================//
        // Server General Description
        $informations->shortdesc = "ShippingBo API";
        $informations->longdesc = "Splash Integration for ShippingBo OpenApi V1";
        //====================================================================//
        // Company Information
        $informations->company = "ShippingBo";
        $informations->address = "3 Av. de l'Europe Bat D";
        $informations->zip = "31400";
        $informations->town = "Toulouse";
        $informations->country = "France";
        $informations->www = "https://shippingbo.com/";
        $informations->email = "contact@shippingbo.com";
        $informations->phone = "+33 (0) 5 34 41 23 43";
        //====================================================================//
        // Server Logo & Ico
        $informations->icoraw = Splash::file()->readFileContents(
            dirname(__FILE__, 3)."/Resources/public/img/ShippingBo-Icon.jpg"
        );
        $informations->logourl = null;
        $informations->logoraw = Splash::file()->readFileContents(
            dirname(__FILE__, 3)."/Resources/public/img/ShippingBo-Logo.jpg"
        );
        //====================================================================//
        // Server Information
        $informations->servertype = "ShippingBo Api V1";
        $informations->serverurl = "shippingbo.com";
        //====================================================================//
        // Module Information
        $informations->moduleauthor = "Splash Official <www.splashsync.com>";
        $informations->moduleversion = "3.0";

        return $informations;
    }

    /**
     * {@inheritdoc}
     */
    public function selfTest() : bool
    {
        //====================================================================//
        // Oauth2 Mode Selected, no Api User & Key
        //====================================================================//
        if ($this->isOauth2Mode()) {
            return $this->verifyOauth2Mode();
        }

        $config = $this->getConfiguration();

        //====================================================================//
        // Verify Api User is Set
        //====================================================================//
        if (empty($config[ConfigKeys::API_USER]) || !is_string($config[ConfigKeys::API_USER])) {
            Splash::log()->err("Api User is Invalid");

            return false;
        }

        //====================================================================//
        // Verify Api Key is Set
        //====================================================================//
        if (empty($config[ConfigKeys::API_KEY]) || !is_string($config[ConfigKeys::API_KEY])) {
            Splash::log()->err("Api Key is Invalid");

            return false;
        }

        return true;
    }
}
