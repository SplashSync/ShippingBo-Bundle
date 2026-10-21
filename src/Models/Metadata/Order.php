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
 * Class representing the Order model.
 *
 * @SuppressWarnings(TooManyFields)
 */
#[SPL\SplashObject(
    name: "Customer Order",
    description: "ShippingBo Order Object",
    ico: "fa fa-shopping-cart",
)]
#[RestResource(
    collectionUri: "/orders",
    itemUri: "/orders/{id}",
)]
class Order implements HydratorAwareObjectInterface
{
    use Core\SboHydratorAwareTrait;

    //====================================================================//
    // Splash Core Traits
    //====================================================================//
    // SBO CORE DATA
    use Core\SboCoreTrait;
    use Core\SboSourceTrait;
    use Core\SboOriginTrait;

    //====================================================================//
    // SBO ORDER DATA
    use Order\StatusTrait;
    use Order\OrderItemsTrait;
    use Order\DatesTrait;
    use Order\DeliveryAddressTrait;
    use Order\DeliveryServiceTrait;
    use Order\ShipmentsTrait;
    use Order\TotalsTrait;
    use Order\AdminUrlsTrait;
    //====================================================================//
    // JSON PREFIXES
    const COLLECTION_PROP = "orders";
    const ITEMS_PROP = "order";

    /**
     * Unique Identifier.
     *
     * @var string
     */
    #[Assert\NotNull]
    #[Assert\Type("string")]
    #[Serializer\SerializedName("id")]
    #[Serializer\Groups(array(SplGroups::READ, SplGroups::LIST))]
    #[SPL\Exclude]
    public string $id;

    //====================================================================//
    // MAIN METHODS
    //====================================================================//

    /**
     * Product Constructor
     */
    public function __construct()
    {
        $this->source = "Splash";
    }
}
