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

namespace Splash\Connectors\ShippingBo\Services\Product;

use Splash\Connectors\ShippingBo\Interfaces\ShippingBoConnectorAwareInterface;
use Splash\Connectors\ShippingBo\Models\Connector\ShippingBoConnectorAwareTrait;
use Splash\Connectors\ShippingBo\Models\Metadata\AdditionalReference;
use Splash\Core\Client\Splash;

/**
 * Manage Product Additional References (Order Items to Product Mappings)
 */
class AdditionalReferencesManager implements ShippingBoConnectorAwareInterface
{
    use ShippingBoConnectorAwareTrait;

    /**
     * Api Path of Order Items to Product Mappings
     */
    public const URI = "/order_item_product_mappings";

    /**
     * Create a Product Additional Reference
     *
     * @param string $productId ProductId
     * @param string $reference Reference
     *
     * @return AdditionalReference
     */
    public function create(string $productId, string $reference): AdditionalReference
    {
        $addRef = new AdditionalReference();
        $addRef->productValue = $productId;
        $addRef->orderItemValue = $reference;

        return $addRef;
    }

    /**
     * Add Product Additional Reference
     */
    public function add(AdditionalReference $addRef): bool
    {
        //====================================================================//
        // Safety Check
        if (!$addRef->orderItemValue || !$addRef->productValue) {
            return false;
        }
        //====================================================================//
        // Execute Item Create Request
        $createResponse = $this->connector->getConnexion()->post(
            self::URI,
            $addRef->toArray()
        );
        if (!$createResponse) {
            return Splash::log()->err(
                sprintf("Unable to create Additional Ref. %s for %s", $addRef->orderItemValue, $addRef->productValue)
            );
        }

        return true;
    }

    /**
     * Delete Product Additional Reference
     */
    public function remove(string $resourceId): bool
    {
        //====================================================================//
        // Execute Delete Item Request
        if (null === $this->connector->getConnexion()->delete(self::URI."/".$resourceId)) {
            return Splash::log()->err(
                sprintf("Unable to delete Additional Ref. %s", $resourceId)
            );
        }

        return true;
    }
}
