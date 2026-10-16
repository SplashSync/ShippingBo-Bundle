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

namespace Splash\Connectors\ShippingBo\Models\Metadata\Core;

use Splash\Core\Helpers\ObjectsHelper;

/**
 * Encode ShippingBo Ids as Splash Object Ids
 *
 * Setters receive raw ShippingBo ids from the Api, but also already encoded
 * Splash object ids when a new object is hydrated from Splash data.
 */
trait SboObjectIdTrait
{
    /**
     * Encode a Raw or Already Encoded ID as a Splash Object ID
     */
    protected static function toObjectId(string $objectType, null|int|string $objectId): ?string
    {
        if (is_string($objectId) && ObjectsHelper::isIdField($objectId)) {
            $objectId = ObjectsHelper::id($objectId);
        }

        return $objectId
            ? (string) ObjectsHelper::encode($objectType, (string) $objectId)
            : null
        ;
    }
}
