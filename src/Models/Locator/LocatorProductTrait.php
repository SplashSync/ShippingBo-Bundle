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

use Splash\Connectors\ShippingBo\Services\Product\AdditionalFieldsManager;
use Splash\Connectors\ShippingBo\Services\Product\AdditionalReferencesManager;
use Splash\Connectors\ShippingBo\Services\Product\BarcodesManager;
use Splash\Connectors\ShippingBo\Services\Product\WarehouseSlotsManager;
use Symfony\Contracts\Service\Attribute\SubscribedService;

/**
 * ShippingBo Locator Access for Products Services
 */
trait LocatorProductTrait
{
    /**
     * Get Warehouse Slots Manager — advanced stocks by warehouse slots.
     */
    #[SubscribedService(WarehouseSlotsManager::class)]
    public function getWarehouseSlotsManager(): WarehouseSlotsManager
    {
        return $this->get(WarehouseSlotsManager::class);
    }

    /**
     * Get Additional Fields Manager — products additional fields.
     */
    #[SubscribedService(AdditionalFieldsManager::class)]
    public function getAdditionalFieldsManager(): AdditionalFieldsManager
    {
        return $this->get(AdditionalFieldsManager::class);
    }

    /**
     * Get Additional References Manager — order items to product mappings.
     */
    #[SubscribedService(AdditionalReferencesManager::class)]
    public function getAdditionalReferencesManager(): AdditionalReferencesManager
    {
        return $this->get(AdditionalReferencesManager::class);
    }

    /**
     * Get Barcodes Manager — products multi-ean barcodes.
     */
    #[SubscribedService(BarcodesManager::class)]
    public function getBarcodesManager(): BarcodesManager
    {
        return $this->get(BarcodesManager::class);
    }
}
