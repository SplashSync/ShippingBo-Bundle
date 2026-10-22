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

namespace Splash\Connectors\ShippingBo\Dictionary;

/**
 * Dictionary of ShippingBo Connector Configuration Keys
 *
 * Values are stored as is in existing connections configurations:
 * they MUST never change.
 */
class ConfigKeys
{
    //==============================================================================
    // Api Connexion
    //==============================================================================

    /**
     * Webservice Host, only used by Sandbox connections
     */
    const WS_HOST = "WsHost";

    /**
     * ShippingBo Api User (Account ID or User Email)
     */
    const API_USER = "ApiUser";

    /**
     * ShippingBo Api Key (Token)
     */
    const API_KEY = "ApiKey";

    /**
     * ShippingBo Private Oauth2 Application ID, sent as X-API-APP-ID
     */
    const APP_ID = "ApiAppId";

    /**
     * Sandbox Mode Flag
     */
    const IS_SANDBOX = "isSandbox";

    //==============================================================================
    // User Settings
    //==============================================================================

    /**
     * Timezone used for ShippingBo Dates
     */
    const TIMEZONE = "timezone";

    /**
     * Minimum Origin Creation Date, previous objects are not exported
     */
    const MIN_OBJECT_DATE = "minObjectDate";

    /**
     * Default Shipping Method
     */
    const DEFAULT_SHIPPING_METHOD = "DefaultShippingMethod";

    /**
     * Known Shipping Methods Names & Behaviors
     */
    const SHIPPING_METHODS = "ShippingMethods";

    /**
     * Known Order Origins & Behaviors
     */
    const ORDER_ORIGINS = "OrderOrigins";

    /**
     * Forced Products Count on Objects Lists
     */
    const FORCE_PRODUCT_COUNT = "ForceProductCount";

    //==============================================================================
    // Data Fetched from Api on Connect
    //==============================================================================

    /**
     * ShippingBo Shipping Methods List
     */
    const SHIPPING_METHODS_LIST = "ShippingMethodsList";

    /**
     * Shipping Methods Choices for Configuration Form
     */
    const SHIPPING_METHOD_CHOICES = "ShippingMethodChoices";
}
