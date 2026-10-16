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

use Splash\Core\Dictionary\SplFields;

/**
 * Dictionary for Product Additional Fields Configurations
 */
class ProductAdditionalFields
{
    /**
     * Storage Key on Connector Configuration
     */
    const KEY = "ProductAdditionalFields";

    /**
     * Get Configuration Form Modes Choices
     */
    public static function getChoices() : array
    {
        return array(
            self::toTransKey(strtolower(SplFields::VARCHAR)) => SplFields::VARCHAR,
            self::toTransKey(strtolower(SplFields::BOOL)) => SplFields::BOOL,
        );
    }

    /**
     * Get Translation Keys with Prefix on Connector Translation Files
     */
    public static function toTransKey(string $key) : string
    {
        return sprintf("var.products.additionalFields.%s", $key);
    }
}
