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

use Splash\Metadata\Attributes as SPL;
use Splash\OpenApi\Dictionary\SerializerGroups as SplGroups;
use Symfony\Component\Serializer\Attribute as Serializer;
use Symfony\Component\Validator\Constraints as Assert;

/**
 * Sbo Order Delivery Service Management
 */
trait DeliveryServiceTrait
{
    /**
     * Order Delivery Service.
     *
     * @var null|string
     */
    #[Assert\Type("string")]
    #[Serializer\SerializedName("chosen_delivery_service")]
    #[Serializer\Groups(array(SplGroups::READ, SplGroups::WRITE, SplGroups::REQUIRED))]
    #[SPL\Microdata("http://schema.org/ParcelDelivery", "identifier")]
    #[SPL\IsRequired]
    public ?string $chosen_delivery_service = null;
}
