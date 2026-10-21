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
use Splash\Core\Client\Splash;

/**
 * Manage Product Multi Ean Barcodes
 */
class BarcodesManager implements ShippingBoConnectorAwareInterface
{
    use ShippingBoConnectorAwareTrait;

    /**
     * Api Path of Product Barcodes
     */
    public const URI = "/product_barcodes";

    /**
     * Get Product Barcodes List
     *
     * @param string $productId ProductId
     *
     * @return array<int, string> Barcodes values, indexed by Barcode Id
     */
    public function list(string $productId): array
    {
        try {
            //====================================================================//
            // Get Product Barcodes List
            $listResponse = $this->connector->getConnexion()->get(
                self::URI,
                array("product_id" => $productId)
            );
            //====================================================================//
            // Safety Check
            if (!$listResponse) {
                return array();
            }
            /** @var array[] $barcodeItems */
            $barcodeItems = $listResponse['product_barcodes'] ?? array();
            //====================================================================//
            // Parse Barcodes
            $barcodes = array();
            foreach ($barcodeItems as $item) {
                if (is_numeric($item["id"] ?? null) && is_scalar($item["value"] ?? null)) {
                    $barcodes[(int) $item["id"]] = (string) $item["value"];
                }
            }

            return $barcodes;
        } catch (\Throwable) {
            return array();
        }
    }

    /**
     * Create Product Barcode
     */
    public function add(string $productId, string $barcode): bool
    {
        //====================================================================//
        // Safety Check
        if (!$productId || !$barcode) {
            return false;
        }
        //====================================================================//
        // Execute Item Create Request
        $createResponse = $this->connector->getConnexion()->post(
            self::URI,
            array(
                "product_id" => (int) $productId,
                "key" => "ean",
                "value" => $barcode
            )
        );
        if (!$createResponse) {
            return Splash::log()->err(
                sprintf("Unable to create Barcode %s for %s", $barcode, $productId)
            );
        }

        return true;
    }

    /**
     * Delete Barcode Item
     */
    public function remove(string $resourceId): bool
    {
        //====================================================================//
        // Execute Delete Item Request
        if (null === $this->connector->getConnexion()->delete(self::URI."/".$resourceId)) {
            return Splash::log()->err(
                sprintf("Unable to delete Barcode %s", $resourceId)
            );
        }

        return true;
    }
}
