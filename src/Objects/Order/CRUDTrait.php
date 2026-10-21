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

namespace Splash\Connectors\ShippingBo\Objects\Order;

use Exception;
use Splash\Connectors\ShippingBo\DataTransformer\TotalsTransformer;
use Splash\Connectors\ShippingBo\Models\Metadata\Order;
use Splash\Core\Client\Splash;

/**
 * ShippingBo Orders CRUD Functions
 */
trait CRUDTrait
{
    /**
     * Load Request Object
     *
     * @param string $objectId Object id
     *
     * @return null|Order
     */
    public function load(string $objectId): ?Order
    {
        //====================================================================//
        // Stack Trace
        Splash::log()->trace();
        //====================================================================//
        // Detect Rejected Order Id => Init Rejected Object
        if ($this->isRejectedId($objectId)) {
            return $this->initRejected();
        }
        //====================================================================//
        // Execute Core Action
        $order = $this->coreLoad($objectId);

        return ($order instanceof Order) ? $order : null;
    }

    /**
     * @throws Exception
     *
     * @return null|Order
     */
    public function create(): ?Order
    {
        //====================================================================//
        // Stack Trace
        Splash::log()->trace();
        //====================================================================//
        // Ensure Default Source
        $this->in['source'] = $this->in['source'] ?? "Splashsync";
        //====================================================================//
        // Ensure Default State
        $this->in['state'] = $this->in['state'] ?? "waiting_for_payment";
        //====================================================================//
        // Check if Order is Allowed for Creation
        if (!$this->isAllowedDate()) {
            // Filtered By Date
            $this->logFilteredDate();
        } elseif (!$this->isAllowedDeliveryService()) {
            // Filtered By Delivery Service Name
            $this->logFilteredMethod();
        } elseif (!$this->isAllowedOrigin()) {
            // Filtered By Origin
            $this->logFilteredOrigin();
        } else {
            //====================================================================//
            // Complete Create Request with Items Attributes
            $this->connector->getHydrator()->setExtractExtra(TotalsTransformer::getInitialValues($this->in));
            //====================================================================//
            // Execute Core Action
            $order = $this->coreCreate();
            //====================================================================//
            // Unset State to Prevent Already Validated/Cancelled Rollback
            unset($this->in['state']);

            return ($order instanceof Order) ? $order : null;
        }

        return $this->initRejected();
    }

    /**
     * {@inheritDoc}
     *
     * @throws Exception
     *
     * @return null|string Object ID of False if Failed to Update
     */
    public function update(bool $needed): ?string
    {
        //====================================================================//
        // Detect Rejected Order Id => Init Rejected Object
        if ($this->isRejectedId($this->object->id)) {
            return $this->getObjectIdentifier();
        }
        //====================================================================//
        // Execute Core Action
        $response = $this->coreUpdate($needed);
        if (!$response) {
            return null;
        }
        //====================================================================//
        // Update Order Shipping Address
        if ($this->isToUpdate("ShippingAddress")) {
            if (!$this->connector->getLocator()->getShippingAddressManager()->update($this->object)) {
                return null;
            }
        }
        //====================================================================//
        // Update Order Items
        // Writing a whole list only flags the object as updated: items
        // changes are detected by comparing them with the loaded ones.
        if (!$this->connector->getLocator()->getOrderItemsManager()->update($this->object)) {
            return null;
        }

        return $response;
    }
}
