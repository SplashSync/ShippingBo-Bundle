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

namespace Splash\Connectors\ShippingBo\Models\Metadata\Order;

use Splash\Connectors\ShippingBo\Models\Metadata\Address;
use Splash\Connectors\ShippingBo\Models\Metadata\Core\SboObjectIdTrait;
use Splash\Core\Dictionary\SplFields;
use Splash\Core\Helpers\ObjectsHelper;
use Splash\Metadata\Attributes as SPL;
use Splash\OpenApi\Dictionary\SerializerGroups as SplGroups;
use Symfony\Component\Serializer\Attribute as Serializer;
use Symfony\Component\Validator\Constraints as Assert;

/**
 * Sbo Order Address
 */
trait DeliveryAddressTrait
{
    use SboObjectIdTrait;

    /**
     * Order Shipping Address ID.
     *
     * @var null|string
     */
    #[Assert\Type("string")]
    #[Serializer\SerializedName("shipping_address_id")]
    #[Serializer\Groups(array(SplGroups::READ, SplGroups::WRITE, SplGroups::REQUIRED))]
    #[SPL\Field(type: SplFields::ID.ObjectsHelper::SPLIT."Address")]
    #[SPL\Microdata("http://schema.org/Order", "orderDelivery")]
    #[SPL\IsRequired]
    public ?string $shipping_address_id;

    /**
     * Order Billing Address ID.
     *
     * @var null|string
     */
    #[Assert\Type("string")]
    #[Serializer\SerializedName("billing_address_id")]
    #[Serializer\Groups(array(SplGroups::READ, SplGroups::WRITE))]
    #[SPL\Field(type: SplFields::ID.ObjectsHelper::SPLIT."Address")]
    #[SPL\Microdata("http://schema.org/Order", "billingAddress")]
    public ?string $billing_address_id;

    /**
     * Order Delivery Relay Code.
     *
     * @var null|string
     */
    #[Assert\Type("string")]
    #[Serializer\SerializedName("relay_ref")]
    #[Serializer\Groups(array(SplGroups::READ, SplGroups::WRITE))]
    #[SPL\Microdata("http://schema.org/PostalAddress", "description")]
    public ?string $relayRef = null;

    /**
     * Order Delivery Address.
     *
     * Read from the Api only: changes are pushed to the Address itself.
     *
     * @var null|Address
     */
    #[Assert\Type(Address::class)]
    #[Serializer\SerializedName("shipping_address")]
    #[Serializer\Groups(array(SplGroups::READ))]
    #[SPL\SubResource(Address::class)]
    #[SPL\IsRequired]
    public ?Address $shippingAddress;

    /**
     * Order Billing Address.
     *
     * @var null|Address
     */
    #[Assert\Type(Address::class)]
    #[Serializer\SerializedName("billing_address")]
    #[Serializer\Groups(array(SplGroups::READ))]
    #[SPL\SubResource(Address::class, write: false)]
    public ?Address $billingAddress;

    //====================================================================//
    // GETTERS & SETTERS
    //====================================================================//

    /**
     * @return null|int
     */
    public function getShippingAddressId(): ?int
    {
        if ($this->shipping_address_id ?? null) {
            return (int) ObjectsHelper::id((string) $this->shipping_address_id);
        }

        return null;
    }

    /**
     * @param null|int|string $shippingAddressId
     *
     * @return self
     */
    public function setShippingAddressId(null|int|string $shippingAddressId): self
    {
        $this->shipping_address_id = self::toObjectId("Address", $shippingAddressId);

        return $this;
    }

    /**
     * @return null|int
     */
    public function getBillingAddressId(): ?int
    {
        if ($this->billing_address_id ?? null) {
            return (int) ObjectsHelper::id((string) $this->billing_address_id);
        }

        return null;
    }

    /**
     * @param null|int|string $billingAddressId
     *
     * @return self
     */
    public function setBillingAddressId(null|int|string $billingAddressId): self
    {
        $this->billing_address_id = self::toObjectId("Address", $billingAddressId);

        return $this;
    }

    /**
     * @param null|Address $billingAddress
     *
     * @return self
     */
    public function setBillingAddress(?Address $billingAddress): self
    {
        $this->billingAddress = $billingAddress;
        $this->setBillingAddressId(!empty($billingAddress->id) ? (int) $billingAddress->id : null);

        return $this;
    }
}
