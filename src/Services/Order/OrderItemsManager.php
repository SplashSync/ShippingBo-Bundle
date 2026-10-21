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

namespace Splash\Connectors\ShippingBo\Services\Order;

use Splash\Connectors\ShippingBo\DataTransformer\StatusTransformer;
use Splash\Connectors\ShippingBo\Interfaces\ShippingBoConnectorAwareInterface;
use Splash\Connectors\ShippingBo\Models\Connector\ShippingBoConnectorAwareTrait;
use Splash\Connectors\ShippingBo\Models\Metadata\Order;
use Splash\Connectors\ShippingBo\Models\Metadata\OrderItem;
use Splash\Core\Client\Splash;

/**
 * Manage Order Items, pushed one by one after the Order Update
 */
class OrderItemsManager implements ShippingBoConnectorAwareInterface
{
    use ShippingBoConnectorAwareTrait;

    /**
     * Api Path of an Order Items Collection
     */
    public const ORDER_ITEMS_URI = "/orders/%s/order_items";

    /**
     * Api Path of an Order Item
     */
    public const ITEM_URI = "/order_items/%s";

    /**
     * Api Path to Recompute an Order Mapped Products
     */
    public const RECOMPUTE_URI = "/orders/%s/recompute_mapped_products";

    /**
     * Update Order Items after Main Update & Recompute Mapped Products
     *
     * Items changes are detected by comparing them with the loaded ones.
     *
     * @return bool False if any request failed
     */
    public function update(Order $order): bool
    {
        $itemsUpdate = $this->updateItems($order);
        //====================================================================//
        // Nothing to Update
        if (null === $itemsUpdate) {
            return true;
        }

        return $itemsUpdate && $this->computeItems($order);
    }

    /**
     * Push Order Items Changes
     *
     * @return null|bool Null if nothing to do, else success of all requests
     */
    private function updateItems(Order $order): ?bool
    {
        //====================================================================//
        // Update All Order Items Sources
        $order->updateItemsSources();
        //====================================================================//
        // Detect Order Items Changes
        $inserted = $order->getInsertedItems();
        $updated = $order->getUpdatedItems();
        $deleted = $order->getDeletedItems();
        if (empty($inserted) && empty($updated) && empty($deleted)) {
            return null;
        }
        //====================================================================//
        // Check if Order Items Updates are Allowed
        if (!$this->isUpdateAllowed($order)) {
            return null;
        }
        $expected = $success = 0;
        //====================================================================//
        // Create All Inserted Order Items
        foreach ($inserted as $newItem) {
            $expected++;
            $success += (int) $this->createItem($order, $newItem);
        }
        //====================================================================//
        // Update All Modified Order Items
        foreach ($updated as $upItem) {
            $expected++;
            $success += (int) $this->updateItem($upItem);
        }
        //====================================================================//
        // Delete All Removed Order Items
        foreach ($deleted as $delItem) {
            $expected++;
            $success += (int) $this->updateItem($delItem->setDeleted());
        }

        return $expected == $success;
    }

    /**
     * Recompute Order Mapped Products after Items Updates
     */
    private function computeItems(Order $order): bool
    {
        $uri = sprintf(self::RECOMPUTE_URI, $order->id);
        if (!$this->connector->getConnexion()->post($uri, array())) {
            return Splash::log()->err("An error occurred while computing Order Items");
        }
        Splash::log()->msg("Order Items Computed");

        return true;
    }

    /**
     * Create an Order Item
     */
    private function createItem(Order $order, OrderItem $item): bool
    {
        //====================================================================//
        // Safety Check
        if (!$item->isNew()) {
            return Splash::log()->err(sprintf("Invalid New %s", $item));
        }
        if (!$item->isValid()) {
            return Splash::log()->msg(sprintf("Skipped %s", $item));
        }
        //====================================================================//
        // Execute Item Create Request
        $createResponse = $this->connector->getConnexion()->post(
            sprintf(self::ORDER_ITEMS_URI, $order->id),
            $this->connector->getHydrator()->extract($item)
        );
        if (!$createResponse) {
            return Splash::log()->err(sprintf("Unable to create %s", $item));
        }
        $itemId = $createResponse['order_item']['id'] ?? null;
        $item->id = is_scalar($itemId) ? (string) $itemId : null;

        return Splash::log()->msg(sprintf("%s Created", $item));
    }

    /**
     * Update an Order Item
     */
    private function updateItem(OrderItem $item): bool
    {
        //====================================================================//
        // Safety Check
        if (!$item->isValid()) {
            return Splash::log()->err(sprintf("Invalid %s", $item));
        }
        //====================================================================//
        // Extract Item Data
        $itemData = $this->connector->getHydrator()->extract($item);
        $itemData['quantity'] ??= 0;
        //====================================================================//
        // Execute Item Update Request
        $updateResponse = $this->connector->getConnexion()->patch(
            sprintf(self::ITEM_URI, $item->getId()),
            $itemData
        );
        if (!$updateResponse) {
            return Splash::log()->err(sprintf("Unable to update %s", $item));
        }

        return Splash::log()->msg(sprintf("%s Updated", $item));
    }

    /**
     * Check if Order Items Updates are Allowed for Current Order State
     *
     * Always allowed in Sandbox mode.
     */
    private function isUpdateAllowed(Order $order): bool
    {
        if (StatusTransformer::isAllowedUpdates($order->state) || $this->connector->isSandbox()) {
            return true;
        }

        return Splash::log()->err("Update of Order Items not allowed");
    }
}
