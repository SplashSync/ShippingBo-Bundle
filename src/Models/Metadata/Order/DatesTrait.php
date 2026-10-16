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

use DateTime;
use Splash\Metadata\Attributes as SPL;
use Splash\OpenApi\Dictionary\SerializerGroups as SplGroups;
use Symfony\Component\Serializer\Attribute as Serializer;
use Symfony\Component\Validator\Constraints as Assert;

/**
 * Sbo Order Dates Fields
 */
trait DatesTrait
{
    //====================================================================//
    // STATUS DATES - READ ONLY
    //====================================================================//

    /**
     * @var null|DateTime
     */
    #[Assert\Type("DateTime")]
    #[Serializer\SerializedName("shipped_at")]
    #[Serializer\Groups(array(SplGroups::READ))]
    #[SPL\Field(group: "Meta")]
    #[SPL\IsReadOnly]
    public ?DateTime $shippedAt;

    /**
     * @var null|DateTime
     */
    #[Assert\Type("DateTime")]
    #[Serializer\SerializedName("closed_at")]
    #[Serializer\Groups(array(SplGroups::READ))]
    #[SPL\Field(group: "Meta")]
    #[SPL\IsReadOnly]
    public ?DateTime $closedAt;

    /**
     * @var null|DateTime
     */
    #[Assert\Type("DateTime")]
    #[Serializer\SerializedName("state_changed_at")]
    #[Serializer\Groups(array(SplGroups::READ))]
    #[SPL\Field(group: "Meta")]
    #[SPL\IsReadOnly]
    public ?DateTime $stateChangedAt;

    //====================================================================//
    // SHIPPING DATES - READ ONLY
    //====================================================================//

    /**
     * @var null|DateTime
     */
    #[Assert\Type("DateTime")]
    #[Serializer\SerializedName("latest_shipped_at")]
    #[Serializer\Groups(array(SplGroups::READ))]
    #[SPL\Field(group: "Meta")]
    #[SPL\IsReadOnly]
    public ?DateTime $latestShippedAt;

    /**
     * @var null|DateTime
     */
    #[Assert\Type("DateTime")]
    #[Serializer\SerializedName("earliest_shipped_at")]
    #[Serializer\Groups(array(SplGroups::READ))]
    #[SPL\Field(group: "Meta")]
    #[SPL\IsReadOnly]
    public ?DateTime $earliestShippedAt;

    //====================================================================//
    // DELIVERY DATES - READ ONLY
    //====================================================================//

    /**
     * @var null|DateTime
     */
    #[Assert\Type("DateTime")]
    #[Serializer\SerializedName("latest_delivery_at")]
    #[Serializer\Groups(array(SplGroups::READ))]
    #[SPL\Field(group: "Meta")]
    #[SPL\IsReadOnly]
    public ?DateTime $latestDeliveryAt;

    /**
     * @var null|DateTime
     */
    #[Assert\Type("DateTime")]
    #[Serializer\SerializedName("earliest_delivery_at")]
    #[Serializer\Groups(array(SplGroups::READ))]
    #[SPL\Field(group: "Meta")]
    #[SPL\IsReadOnly]
    public ?DateTime $earliestDeliveryAt;
}
