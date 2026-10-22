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
 * Dictionary of ShippingBo Api Endpoints
 */
class ApiEndpoints
{
    /**
     * ShippingBo Production Api Host
     */
    const HOST = "https://app.shippingbo.com";

    /**
     * ShippingBo Api Version, sent on every request
     */
    const VERSION = 1;

    /**
     * User Agent, sent on every request: [OauthApplicationName]/[Version]
     */
    const USER_AGENT = "SplashSync/3.0 (ShippingBo Connector)";

    /**
     * Api Path used for Ping
     */
    const PING = "/products";

    /**
     * Api Path of Connected User Information
     */
    const USER_ME = "/users/me";

    /**
     * Api Path of Shipping Methods List
     */
    const SHIPPING_METHODS = "/shipping_methods";
}
