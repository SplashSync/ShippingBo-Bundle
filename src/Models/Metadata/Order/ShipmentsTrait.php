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

use Splash\Connectors\ShippingBo\Models\Metadata\Shipment;
use Splash\Metadata\Attributes as SPL;
use Splash\OpenApi\Dictionary\SerializerGroups as SplGroups;
use Symfony\Component\Serializer\Attribute as Serializer;
use Symfony\Component\Validator\Constraints as Assert;

trait ShipmentsTrait
{
    /**
     * Order Shipments List.
     *
     * @var Shipment[]
     */
    #[Assert\All(array(new Assert\Type(Shipment::class)))]
    #[Serializer\SerializedName("shipments")]
    #[Serializer\Groups(array(SplGroups::READ))]
    #[SPL\ListResource(Shipment::class)]
    public array $shipments = array();
}
