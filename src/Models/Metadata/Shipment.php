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

namespace Splash\Connectors\ShippingBo\Models\Metadata;

use DateTime;
use Splash\Core\Dictionary\SplFields;
use Splash\Metadata\Attributes as SPL;
use Splash\OpenApi\Dictionary\SerializerGroups as SplGroups;
use Splash\OpenApi\Interfaces\HydratorAwareObjectInterface;
use Symfony\Component\Serializer\Attribute as Serializer;
use Symfony\Component\Validator\Constraints as Assert;

/**
 * Class representing the Order Shipment model.
 */
class Shipment implements HydratorAwareObjectInterface
{
    use Core\SboHydratorAwareTrait;

    //====================================================================//
    // JSON PREFIXES
    const COLLECTION_PROP = "shipments";
    const ITEMS_PROP = "shipment";

    /**
     * Unique Identifier.
     *
     * @var null|string
     */
    #[Assert\NotNull]
    #[Assert\Type("string")]
    #[SPL\Exclude]
    public ?string $id = null;

    //====================================================================//
    // CARRIER
    //====================================================================//

    /**
     * Carrier ID.
     *
     * @var null|string
     */
    #[Assert\Type("string")]
    #[Serializer\SerializedName("carrier_id")]
    #[Serializer\Groups(array(SplGroups::READ))]
    #[SPL\IsReadOnly]
    public ?string $carrierId;

    /**
     * Carrier Name.
     *
     * @var null|string
     */
    #[Assert\Type("string")]
    #[Serializer\SerializedName("carrier_name")]
    #[Serializer\Groups(array(SplGroups::READ))]
    #[SPL\IsReadOnly]
    public ?string $carrierName;

    //====================================================================//
    // SHIPPING
    //====================================================================//

    /**
     * Shipping Method ID.
     *
     * @var null|string
     */
    #[Assert\Type("string")]
    #[Serializer\SerializedName("shipping_method_id")]
    #[Serializer\Groups(array(SplGroups::READ))]
    #[SPL\IsReadOnly]
    public ?string $shippingMethodId = null;

    /**
     * Shipping Method NAme.
     *
     * @var null|string
     */
    #[Assert\Type("string")]
    #[Serializer\SerializedName("shipping_method_name")]
    #[Serializer\Groups(array(SplGroups::READ))]
    #[SPL\IsReadOnly]
    public ?string $shippingMethodName = null;

    /**
     * Shipping Reference.
     *
     * @var null|string
     */
    #[Assert\Type("string")]
    #[Serializer\SerializedName("shipping_ref")]
    #[Serializer\Groups(array(SplGroups::READ))]
    #[SPL\IsReadOnly]
    public ?string $shippingRef = null;

    //====================================================================//
    // TRACKING
    //====================================================================//

    /**
     * Tracking Url.
     *
     * @var null|string
     */
    #[Assert\Type("string")]
    #[Serializer\SerializedName("tracking_url")]
    #[Serializer\Groups(array(SplGroups::READ))]
    #[SPL\Field(type: SplFields::URL)]
    #[SPL\IsReadOnly]
    public ?string $trackingUrl = null;

    /**
     * Delivery Date.
     *
     * @var null|DateTime
     */
    #[Serializer\SerializedName("delivery_at")]
    #[Serializer\Groups(array(SplGroups::READ))]
    #[SPL\Exclude]
    public ?DateTime $deliveryAt = null;
}
