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

/**
 * ShippingBo Wraps Objects in a Key named after the Object Type
 *
 * Read:  { "order": {...} } & { "orders": [{...}, {...}] }
 * Write: objects are sent unwrapped.
 *
 * Models define ITEMS_PROP & COLLECTION_PROP constants.
 */
trait SboHydratorAwareTrait
{
    /**
     * @inheritDoc
     */
    public static function getItemReadProp(): ?string
    {
        return static::ITEMS_PROP;
    }

    /**
     * @inheritDoc
     */
    public static function getItemWriteProp(): ?string
    {
        return null;
    }

    /**
     * @inheritDoc
     */
    public static function getCollectionReadProp(): ?string
    {
        return static::COLLECTION_PROP;
    }
}
