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

use Splash\Connectors\ShippingBo\Dictionary\ApiEndpoints;
use Splash\Connectors\ShippingBo\Dictionary\ConfigKeys;
use Splash\Connectors\ShippingBo\Form\EditFormType;

/**
 * ShippingBo Remote Lists, Fetched on Connect & Stored in Connector Settings
 */
trait ApiCatalogTrait
{
    /**
     * Get ShippingBo User Information
     */
    private function fetchUserInformation(): bool
    {
        //====================================================================//
        // Get User Infos from Api
        $response = $this->getConnexion()->get(ApiEndpoints::USER_ME);
        if (!isset($response["user"]) || !is_array($response["user"])) {
            return false;
        }
        //====================================================================//
        // Store in Connector Settings
        $this->setParameter(ConfigKeys::USER_INFORMATIONS, $response["user"]);

        return true;
    }

    /**
     * Get List of Configured Shipping Methods
     */
    private function fetchShippingMethods(): bool
    {
        //====================================================================//
        // Get Shipping Methods from Api
        $response = $this->getConnexion()->get(ApiEndpoints::SHIPPING_METHODS);
        if (!isset($response["shipping_methods"]) || !is_array($response["shipping_methods"])) {
            return false;
        }
        //====================================================================//
        // Store in Connector Settings
        $this->setParameter(ConfigKeys::SHIPPING_METHODS_LIST, $response["shipping_methods"]);

        return true;
    }

    /**
     * Get ShippingBo Logistic Services Choices
     */
    private function fetchLogisticServices(): void
    {
        //====================================================================//
        // Store in Connector Settings
        $this->setParameter(
            ConfigKeys::SHIPPING_METHOD_CHOICES,
            EditFormType::getStaticShippingMethodsChoices()
        );
    }
}
