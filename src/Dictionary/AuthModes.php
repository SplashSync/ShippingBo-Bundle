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
 * Dictionary for ShippingBo Api Authentication Modes
 *
 * Stored on Connector Configuration: an empty value is the Api User mode,
 * so that existing connections keep working untouched.
 */
class AuthModes
{
    /**
     * Storage Key on Connector Configuration
     */
    const KEY = "AuthMode";

    /**
     * Api User & Token, configured on ShippingBo back-office
     * - This is the Default Mode
     */
    const API_USER = "api-user";

    /**
     * Oauth2, with the shared Splash Application or a private one
     */
    const OAUTH2 = "oauth2";

    /**
     * Default Mode, when nothing is selected
     */
    const DEFAULT = self::API_USER;

    /**
     * Check if a Stored Mode is the Oauth2 Mode
     */
    public static function isOauth2(mixed $mode): bool
    {
        return self::OAUTH2 === $mode;
    }

    /**
     * Get Configuration Form Modes Choices
     *
     * @return array<string, string>
     */
    public static function getChoices() : array
    {
        return array(
            self::toTransKey(self::API_USER) => self::API_USER,
            self::toTransKey(self::OAUTH2) => self::OAUTH2,
        );
    }

    /**
     * Get Translation Keys with Prefix on Connector Translation Files
     */
    public static function toTransKey(string $key) : string
    {
        return sprintf("var.authMode.%s", $key);
    }
}
