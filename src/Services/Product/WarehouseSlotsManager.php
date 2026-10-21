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
use Symfony\Component\HttpFoundation\Response;

/**
 * Manage Shipping Bo Warehouse Slots
 */
class WarehouseSlotsManager implements ShippingBoConnectorAwareInterface
{
    use ShippingBoConnectorAwareTrait;

    /**
     * Parameters Storage Key
     */
    const STORAGE = "WarehouseSlots";

    /**
     * Default Slot Storage Key
     */
    const DEFAULT = "DefaultWarehouseSlot";

    /**
     * Read Slots Storage Key
     */
    const READ = "ReadWarehouseSlots";

    /**
     * Write Slots Storage Key
     */
    const WRITE = "WriteWarehouseSlots";

    /**
     * List of Slot Data Key to Store
     */
    const SLOT_KEYS = array(
        "id" => true,
        "updated_at" => true,
        "name" => true,
        "priority" => true,
        "picking_disabled" => true,
        "warehouse_zone_name" => true,
        "stock_disabled" => true,
    );

    /**
     * Search by Slot ID
     */
    const BY_SLOT_ID = "search[id__eq]";

    /**
     * Search by Product ID
     */
    const BY_PRODUCT_ID = "search[product_id__eq]";

    /**
     * Temporary Storage for Last Fetched Warehouse Slots Content IDs
     *
     * @var array<string, int>
     */
    private array $lastSlotsContentsIds = array();

    /**
     * Fetch List of Customer Warehouse Slots from API
     */
    public function fetchWarehouseSlots(): bool
    {
        $page = 0;
        $slots = array();
        //====================================================================//
        // Loop on Warehouse Slots Pages
        do {
            $slotsPage = $this->fetchWarehouseSlotsPage($page);
            //====================================================================//
            // Reading of Warehouse Slots Failed
            if (null === $slotsPage) {
                return false;
            }
            $page++;
            $slots = array_replace_recursive($slots, $slotsPage);
        } while (!empty($slotsPage));
        //====================================================================//
        // Store in Connector Settings
        $this->connector->setParameter(self::STORAGE, $slots);
        $this->connector->updateConfiguration();

        return true;
    }

    /**
     * Get List of Customer Active Warehouse Slots from Connector Configuration
     */
    public function getActiveSlots(): array
    {
        $slots = array();
        //====================================================================//
        // Walk on Defined Slots
        foreach ($this->getAllSlots() as $warehouseSlot) {
            if (empty($warehouseSlot["stock_disabled"])) {
                $slots[$warehouseSlot["id"]] = $warehouseSlot;
            }
        }

        return $slots;
    }

    /**
     * Check if a Warehouse Slot should be Read
     */
    public function isReadableSlots(int $slotId): bool
    {
        return in_array($slotId, $this->getReadableSlots(), false);
    }

    /**
     * Check if a Warehouse Slot can be Updated
     */
    public function isWritableSlots(int $slotId): bool
    {
        return in_array($slotId, $this->getWritableSlots(), false);
    }

    /**
     * Get Products Stocks on a Given Warehouse Slot
     *
     * @return array<int|string, int>
     */
    public function getSlotProducts(int $slotId): array
    {
        $productStocks = array();
        //====================================================================//
        // Fetch a Slots by ID
        $rawSlots = $this->connector->getConnexion()->get(
            "/warehouse_slots",
            array(self::BY_SLOT_ID => (string) $slotId)
        );
        if (!$rawSlots) {
            return array();
        }
        //====================================================================//
        // Extract First Slot
        $whSlots = $rawSlots["warehouse_slots"] ?? array();
        if (!is_array($whSlots) || (1 != count($whSlots))) {
            return array();
        }
        //====================================================================//
        // Walk on Warehouse Slot Contents
        foreach (self::getSlotContents(array_shift($whSlots)) as $whSlotContent) {
            $productRef = $whSlotContent["product_ref"] ?? null;
            $productStock = self::toInt($whSlotContent["stock"] ?? null);
            //====================================================================//
            // Register Product Stock
            if (is_scalar($productRef) && !empty($productRef) && ($productStock > 0)) {
                $productStocks[(string) $productRef] = $productStock;
            }
        }

        return $productStocks;
    }

    /**
     * Get List of Warehouse Slots Stocks for a Given Product
     *
     * @return array<int|string, int>
     */
    public function getSlotsForProduct(int $productId): array
    {
        $this->lastSlotsContentsIds = $stocks = array();
        //====================================================================//
        // Fetch List of Slots with this ID
        $whSlots = $this->connector->getConnexion()->get(
            "/warehouse_slots",
            array(self::BY_PRODUCT_ID => (string) $productId)
        );
        if (empty($whSlots["warehouse_slots"]) || !is_array($whSlots["warehouse_slots"])) {
            return $stocks;
        }
        //====================================================================//
        // Walk on Warehouse Slots
        foreach ($whSlots["warehouse_slots"] as $whSlot) {
            $slotId = is_array($whSlot) ? self::toInt($whSlot["id"] ?? null) : 0;
            //====================================================================//
            // Walk on Warehouse Slot Contents
            foreach (self::getSlotContents($whSlot) as $whSlotContent) {
                //====================================================================//
                // This is Expected Product
                if (!$slotId || ($productId != ($whSlotContent["product_id"] ?? null))) {
                    continue;
                }
                $stocks[$slotId] = self::toInt($whSlotContent['stock'] ?? null);
                if ($contentId = self::toInt($whSlotContent['id'] ?? null)) {
                    $this->lastSlotsContentsIds[$this->getCacheKey($slotId, $productId)] = $contentId;
                }
            }
        }

        return $stocks;
    }

    /**
     * Create Warehouse Slot Content for Product
     */
    public function createSlotContentForProduct(int $slotId, int $productId, int $stock): bool
    {
        //====================================================================//
        // Prepare Request Parameters
        $request = array(
            "product_id" => $productId,
            "warehouse_slot_id" => $slotId,
            "stock" => $stock,
        );
        //====================================================================//
        // Create Stock Slot Content
        if (null === $this->connector->getConnexion()->post("/slot_contents", $request)) {
            Splash::log()->err("Is this warehouse slot a multi-product slot?");

            return Splash::log()->err(sprintf("Unable to create stock on Slot %s", $this->getSlotName($slotId)));
        }

        return true;
    }

    /**
     * Update Warehouse Slots Stocks for a Given Product
     */
    public function updateSlotContentForProduct(int $slotId, int $productId, int $variation): bool
    {
        $slotName = $this->getSlotName($slotId);
        //====================================================================//
        // Prepare Request Parameters
        $request = array(
            "product_id" => $productId,
            "warehouse_slot_id" => $slotId,
            "warehouse_slot_name" => (string) $slotName,
            "variation" => $variation,
        );
        //====================================================================//
        // Request Stock Variation on this Slot Content
        if (null === $this->connector->getConnexion()->post("/slot_stock_variations", $request)) {
            return Splash::log()->err(sprintf("Unable to update stock on Slot %s", $slotName));
        }

        return true;
    }

    /**
     * Update Warehouse Slots Stocks for a Given Product by Reference
     */
    public function updateSlotContentForProductRef(
        int $slotId,
        string $productRef,
        int $variation,
        string $reason = null
    ): bool {
        $slotName = $this->getSlotName($slotId);
        //====================================================================//
        // Prepare Request Parameters
        $request = array(
            "product_ref" => $productRef,
            "warehouse_slot_id" => $slotId,
            "warehouse_slot_name" => (string) $slotName,
            "variation" => $variation,
            "reason" => $reason ?: "Updated by Splash",
        );
        //====================================================================//
        // Request Stock Variation on this Slot Content
        if (null === $this->connector->getConnexion()->post("/slot_stock_variations", $request)) {
            return Splash::log()->err(sprintf("Unable to update stock on Slot %s", $slotName));
        }

        return true;
    }

    public function removeSlotContentForProduct(int $slotId, int $productId): bool
    {
        $cacheKey = $this->getCacheKey($slotId, $productId);
        //====================================================================//
        // Search for Slot Content ID
        if (!$slotContentId = $this->lastSlotsContentsIds[$cacheKey]) {
            return true;
        }
        //====================================================================//
        // Delete Stock Slot Content
        if (null === $this->connector->getConnexion()->delete(sprintf("/slot_contents/%d", $slotContentId))) {
            return Splash::log()->err(sprintf("Unable to delete stock on Slot %s", $this->getSlotName($slotId)));
        }

        return true;
    }

    /**
     * Get List of All Warehouse Slots
     *
     * @return array[]
     */
    public function getAllSlots(): array
    {
        $slots = $this->connector->getParameter(self::STORAGE, array());

        return is_array($slots) ? array_filter($slots, "is_array") : array();
    }

    /**
     * Get List of All Readable Warehouse Slots
     *
     * @return int[]
     */
    public function getReadableSlots(): array
    {
        $slots = $this->connector->getParameter(self::READ, array());

        return is_array($slots) ? self::toSlotIds($slots) : array();
    }

    /**
     * Get List of All Writable Warehouse Slots
     *
     * @return int[]
     */
    public function getWritableSlots(): array
    {
        $slots = $this->connector->getParameter(self::WRITE, array());

        return is_array($slots) ? self::toSlotIds($slots) : array();
    }

    /**
     * Fetch List of Customer Warehouse Slots from API
     */
    private function fetchWarehouseSlotsPage(int $page = 0, int $limit = 50): ?array
    {
        //====================================================================//
        // Get Lists of Available Slots from Api
        try {
            $sandbox = $this->connector->isSandbox();
            $response = $this->connector->getConnexion()->get("/warehouse_slots", array(
                "offset" => $sandbox ? (string) ($page + 1) : (string) ($page * $limit),
                "limit" => (string) $limit,
            ));
        } catch (\Exception $e) {
            Splash::log()->report($e);

            return null;
        }
        if (!is_array($response)) {
            return (Response::HTTP_FORBIDDEN == $this->connector->getConnexion()->getLastResponse()?->code)
                ? array()
                : null
            ;
        }
        if (!is_array($whSlots = $response['warehouse_slots'] ?? null)) {
            return null;
        }
        //====================================================================//
        // Reformat results, indexed by Slot Id
        $slots = array();
        foreach ($whSlots as $slot) {
            if (is_array($slot) && is_scalar($slotId = $slot["id"] ?? null)) {
                $slots[(string) $slotId] = array_intersect_key($slot, self::SLOT_KEYS);
            }
        }

        return $slots;
    }

    /**
     * Extract Contents of a Raw Warehouse Slot
     *
     * @return array<array<string, mixed>>
     */
    private static function getSlotContents(mixed $whSlot): array
    {
        if (!is_array($whSlot) || !is_array($slotContents = $whSlot["slot_contents"] ?? null)) {
            return array();
        }

        /** @var array<array<string, mixed>> */
        return array_filter($slotContents, "is_array");
    }

    /**
     * Convert a Raw Api Value to Integer, 0 if not Numeric
     */
    private static function toInt(mixed $value): int
    {
        return is_numeric($value) ? (int) $value : 0;
    }

    /**
     * Keep Numeric Warehouse Slots Ids only
     *
     * @return int[]
     */
    private static function toSlotIds(array $slots): array
    {
        return array_values(array_map("intval", array_filter($slots, "is_numeric")));
    }

    /**
     * Get Warehouse Slot
     */
    private function getSlotById(int $slotId): ?array
    {
        return $this->getAllSlots()[$slotId] ?? null;
    }

    /**
     * Get Warehouse Slot Name
     */
    private function getSlotName(int $slotId): ?string
    {
        if ($slot = $this->getSlotById($slotId)) {
            return $slot["name"] ?? null;
        }

        return null;
    }

    /**
     * Get Warehouse Slot Name
     */
    private function getCacheKey(int $slotId, int $productId): string
    {
        return sprintf("%s-%s", $slotId, $productId);
    }
}
