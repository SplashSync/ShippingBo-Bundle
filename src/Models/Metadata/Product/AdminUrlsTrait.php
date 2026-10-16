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

namespace Splash\Connectors\ShippingBo\Models\Metadata\Product;

use Splash\Connectors\ShippingBo\Dictionary\ApiEndpoints;
use Splash\Core\Dictionary\SplFields;
use Splash\Metadata\Attributes as SPL;

/**
 * ShippingBo Back Office Url, computed from the Product Id
 */
trait AdminUrlsTrait
{
    /**
     * ShippingBo Back Office Url, never sent to the Api
     */
    #[SPL\Field(type: SplFields::URL, group: "Meta")]
    #[SPL\Microdata("https://schema.org/Product", "adminUrl")]
    #[SPL\Accessor(getter: "getAdminUrl")]
    #[SPL\IsReadOnly]
    public ?string $admin_url = null;

    /**
     * Get ShippingBo Back Office Url
     */
    public function getAdminUrl(): string
    {
        return sprintf("%s/#/products/%s/summary", ApiEndpoints::HOST, $this->id ?? "new");
    }
}
