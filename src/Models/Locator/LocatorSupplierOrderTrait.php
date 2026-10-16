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

namespace Splash\Connectors\ShippingBo\Models\Locator;

use Splash\Connectors\ShippingBo\Services\SupplyCapsule\SupplyCapsuleItemsManager;
use Symfony\Contracts\Service\Attribute\SubscribedService;

/**
 * ShippingBo Locator Access for Supplier Orders Services
 */
trait LocatorSupplierOrderTrait
{
    /**
     * Get Supply Capsule Items Manager — supplier order lines updates.
     */
    #[SubscribedService(SupplyCapsuleItemsManager::class)]
    public function getSupplyCapsuleItemsManager(): SupplyCapsuleItemsManager
    {
        return $this->get(SupplyCapsuleItemsManager::class);
    }
}
