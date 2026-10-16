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

namespace Splash\Connectors\ShippingBo\Models\Metadata\Product;

use Splash\Connectors\ShippingBo\Models\Metadata\AdditionalField;
use Splash\Metadata\Attributes as SPL;
use Splash\OpenApi\Dictionary\SerializerGroups as SplGroups;
use Symfony\Component\Serializer\Attribute as Serializer;
use Symfony\Component\Validator\Constraints as Assert;

/**
 * Access to Product Additional Fields
 */
trait AdditionalFieldsTrait
{
    /**
     * Product Additional Fields List.
     *
     * @var AdditionalField[]
     */
    #[Assert\All(array(new Assert\Type(AdditionalField::class)))]
    #[Serializer\SerializedName("product_additional_fields")]
    #[Serializer\Groups(array(SplGroups::READ))]
    #[SPL\ListResource(AdditionalField::class)]
    public array $additionalFields = array();
}
