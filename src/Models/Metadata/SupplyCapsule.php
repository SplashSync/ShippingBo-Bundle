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

use Splash\Metadata\Attributes as SPL;
use Splash\OpenApi\Attributes\Rest\RestResource;
use Splash\OpenApi\Dictionary\SerializerGroups as SplGroups;
use Splash\OpenApi\Interfaces\HydratorAwareObjectInterface;
use Symfony\Component\Serializer\Attribute as Serializer;
use Symfony\Component\Validator\Constraints as Assert;

/**
 * @SuppressWarnings(CamelCasePropertyName)
 */
#[SPL\SplashObject(
    name: "Supplier Order",
    description: "ShippingBo Supply Capsule Object",
    ico: "fa fa-truck",
)]
#[RestResource(
    collectionUri: "/supply_capsules",
    itemUri: "/supply_capsules/{id}",
)]
class SupplyCapsule implements HydratorAwareObjectInterface
{
    use Core\SboHydratorAwareTrait;

    //====================================================================//
    // SBO CORE DATA
    use Core\SboCoreTrait;
    use Core\SboSourceTrait;
    //====================================================================//
    // Supply Capsule Data
    use SupplyCapsule\SupplierTrait;
    use SupplyCapsule\DatesTrait;
    use SupplyCapsule\ItemsTrait;
    use SupplyCapsule\ReceptionsTrait;
    use SupplyCapsule\StatusTrait;

    const COLLECTION_PROP = "supply_capsules";
    const ITEMS_PROP = "supply_capsule";

    #[Assert\NotNull]
    #[Assert\Type("string")]
    #[Serializer\Groups(array(SplGroups::READ, SplGroups::WRITE, SplGroups::LIST))]
    #[SPL\Exclude]
    public string $id;

    #[Assert\NotNull]
    #[Assert\Type("string")]
    #[Serializer\SerializedName("source_ref")]
    #[Serializer\Groups(array(SplGroups::READ, SplGroups::WRITE, SplGroups::LIST, SplGroups::REQUIRED))]
    #[SPL\Flags(
        required: true,
        listed: true,
        primary: true,
        searchable: true
    )]
    #[SPL\Microdata("http://schema.org/Order", "name")]
    #[SPL\Accessor(
        setter: "setSourceRef"
    )]
    public ?string $source_ref = null;
}
