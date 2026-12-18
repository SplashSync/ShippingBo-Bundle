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
 * Dictionary for ShippingBo WebHooks Signature
 *
 * In Oauth2 mode, each WebHook call is signed with the Application client
 * secret: base64 encoded HMAC of the raw request body.
 */
class WebhooksSignature
{
    /**
     * Signature Request Header
     */
    const HEADER = "X-Shippingbo-Hmac-SHA256";

    /**
     * Signature HMAC Algorithm
     */
    const ALGORITHM = "sha256";
}
