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

use Splash\Core\Dictionary\SplFields;
use Splash\Core\Helpers\ObjectsHelper;
use Splash\Metadata\Attributes as SPL;
use Splash\OpenApi\Dictionary\SerializerGroups as SplGroups;
use Symfony\Component\Serializer\Attribute as Serializer;
use Symfony\Component\Validator\Constraints as Assert;

/**
 * Class representing the Order Item model.
 *
 * @SuppressWarnings(CamelCasePropertyName)
 */
class PackComponent
{
    //====================================================================//
    // Splash Core Traits
    //====================================================================//
    // SBO CORE DATA
    use Core\SboCoreTrait;
    use Core\SboObjectIdTrait;

    /**
     * Unique Identifier.
     *
     * @var string
     */
    #[Assert\NotNull]
    #[Assert\Type("string")]
    #[Serializer\SerializedName("id")]
    #[Serializer\Groups(array(SplGroups::READ))]
    #[SPL\IsReadOnly]
    public string $id;

    /**
     * Products Quantities.
     *
     * @var int
     */
    #[Assert\NotNull]
    #[Assert\Type("integer")]
    #[Serializer\SerializedName("quantity")]
    #[Serializer\Groups(array(SplGroups::READ))]
    #[SPL\Microdata("https://schema.org/ProductCollection", "size")]
    #[SPL\IsReadOnly]
    public int $quantity;

    /**
     * Child Product Unique Identifier.
     *
     * @var string
     */
    #[Assert\NotNull]
    #[Assert\Type("string")]
    #[Serializer\SerializedName("component_product_id")]
    #[Serializer\Groups(array(SplGroups::READ))]
    #[SPL\Field(type: SplFields::ID.ObjectsHelper::SPLIT."Product")]
    #[SPL\Microdata("https://schema.org/ProductCollection", "identifier")]
    #[SPL\IsReadOnly]
    public string $component_product_id;

    /**
     * Get Child Product Id for the Api
     *
     * Found by the Serializer from the property name: the Splash field keeps
     * the encoded object id, the Api expects the raw ShippingBo id.
     */
    public function getComponentProductId(): ?int
    {
        if ($this->component_product_id ?? null) {
            return (int) ObjectsHelper::id($this->component_product_id);
        }

        return null;
    }

    /**
     * Set Child Product Id from the Api
     */
    public function setComponentProductId(null|int|string $productId): self
    {
        $this->component_product_id = (string) self::toObjectId("Product", $productId);

        return $this;
    }
}
