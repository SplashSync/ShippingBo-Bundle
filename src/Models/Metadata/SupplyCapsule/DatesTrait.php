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

namespace Splash\Connectors\ShippingBo\Models\Metadata\SupplyCapsule;

use DateTime;
use Splash\Metadata\Attributes as SPL;
use Splash\OpenApi\Dictionary\SerializerGroups as SplGroups;
use Symfony\Component\Serializer\Attribute as Serializer;
use Symfony\Component\Serializer\Normalizer\DateTimeNormalizer;
use Symfony\Component\Validator\Constraints as Assert;

trait DatesTrait
{
    /**
     * The Expected Delivery Date.
     */
    #[Assert\Type("DateTime")]
    #[Serializer\SerializedName("expected_delivery_date")]
    #[Serializer\Groups(array(SplGroups::READ, SplGroups::WRITE))]
    #[Serializer\Context(normalizationContext: array(DateTimeNormalizer::FORMAT_KEY => 'Y-m-d\TH:i:s.v\Z'))]
    #[SPL\Microdata("https://schema.org/ParcelDelivery", "expectedArrivalFrom")]
    #[SPL\Field(
        name: "Expected At",
        desc: "Expected Delivery Date.",
    )]
    public ?DateTime $expectedDeliveryDate = null;
}
