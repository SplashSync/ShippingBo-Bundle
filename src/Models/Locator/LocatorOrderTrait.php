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

use Splash\Connectors\ShippingBo\Services\Order\OrderItemsManager;
use Splash\Connectors\ShippingBo\Services\Order\ShippingAddressManager;
use Symfony\Contracts\Service\Attribute\SubscribedService;

/**
 * ShippingBo Locator Access for Orders Services
 */
trait LocatorOrderTrait
{
    /**
     * Get Order Items Manager — order lines updates.
     */
    #[SubscribedService(OrderItemsManager::class)]
    public function getOrderItemsManager(): OrderItemsManager
    {
        return $this->get(OrderItemsManager::class);
    }

    /**
     * Get Shipping Address Manager — order delivery address updates.
     */
    #[SubscribedService(ShippingAddressManager::class)]
    public function getShippingAddressManager(): ShippingAddressManager
    {
        return $this->get(ShippingAddressManager::class);
    }
}
