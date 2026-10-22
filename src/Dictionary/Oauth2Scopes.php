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
 * Dictionary of ShippingBo Api Oauth2 Scopes
 *
 * Scopes must be enabled on the Oauth2 Application, in ShippingBo back-office.
 */
class Oauth2Scopes
{
    /**
     * Orders & Addresses
     */
    const ORDER = "order";

    /**
     * Returns
     */
    const RETURN = "return";

    /**
     * Products
     */
    const PRODUCT = "product";

    /**
     * Stocks & Warehouse Slots
     */
    const STOCK = "stock";

    /**
     * Supplier Orders
     */
    const SUPPLY_CAPSULE = "supply_capsule";

    /**
     * Label Providers
     */
    const LABEL_PROVIDER = "label_provider";

    /**
     * Scopes Requested by the Connector
     *
     * Required on authorization: ShippingBo has no default scopes.
     */
    const REQUESTED = array(
        self::ORDER,
        self::PRODUCT,
        self::STOCK,
        self::SUPPLY_CAPSULE,
    );
}
