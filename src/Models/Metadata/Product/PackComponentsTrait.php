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

use Splash\Connectors\ShippingBo\Models\Metadata\PackComponent;
use Splash\Metadata\Attributes as SPL;
use Splash\OpenApi\Dictionary\SerializerGroups as SplGroups;
use Symfony\Component\Serializer\Attribute as Serializer;
use Symfony\Component\Validator\Constraints as Assert;

trait PackComponentsTrait
{
    /**
     * Product Pack Components List.
     *
     * @var PackComponent[]
     */
    #[Assert\All(array(new Assert\Type(PackComponent::class)))]
    #[Serializer\SerializedName("pack_components")]
    #[Serializer\Groups(array(SplGroups::READ))]
    #[SPL\ListResource(PackComponent::class)]
    public array $pack = array();
}
