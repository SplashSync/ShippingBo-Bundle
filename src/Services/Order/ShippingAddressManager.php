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

use Splash\Connectors\ShippingBo\Interfaces\ShippingBoConnectorAwareInterface;
use Splash\Connectors\ShippingBo\Models\Connector\ShippingBoConnectorAwareTrait;
use Splash\Connectors\ShippingBo\Models\Metadata\Order;
use Splash\Core\Client\Splash;

/**
 * Manage Order Shipping Address, pushed to the Address after the Order Update
 */
class ShippingAddressManager implements ShippingBoConnectorAwareInterface
{
    use ShippingBoConnectorAwareTrait;

    /**
     * Api Path of an Address
     */
    public const ADDRESS_URI = "/addresses/%s";

    /**
     * Update Order Shipping Address
     *
     * @return bool False if the Address is unknown or the request failed
     */
    public function update(Order $order): bool
    {
        $address = $order->shippingAddress;
        $addressId = $order->getShippingAddressId() ?? $address->id ?? null;
        //====================================================================//
        // Safety Check
        if (!$address || empty($addressId)) {
            return false;
        }
        //====================================================================//
        // Execute Request
        $response = $this->connector->getConnexion()->patch(
            sprintf(self::ADDRESS_URI, $addressId),
            $this->connector->getHydrator()->extract($address)
        );
        if (!$response) {
            return Splash::log()->err("An error occurred while updating Order Shipping Address");
        }
        Splash::log()->war("Order Shipping Address Updated");

        return true;
    }
}
