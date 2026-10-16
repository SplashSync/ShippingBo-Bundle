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
use Splash\OpenApi\Dictionary\SerializerGroups as SplGroups;
use Symfony\Component\Serializer\Attribute as Serializer;
use Symfony\Component\Validator\Constraints as Assert;

/**
 * Class representing a Product Additional Reference.
 *
 * @SuppressWarnings(CamelCasePropertyName)
 */
class AdditionalReference
{
    //====================================================================//
    // SBO CORE DATA
    use Core\SboCoreTrait;

    /**
     * Unique Identifier.
     */
    #[Assert\NotNull]
    #[Assert\Type("string")]
    #[Serializer\SerializedName("id")]
    #[Serializer\Groups(array(SplGroups::READ))]
    #[SPL\IsReadOnly]
    public ?string $id = null;

    /**
     * Matched Quantities.
     */
    #[Assert\NotNull]
    #[Assert\Type("integer")]
    #[Serializer\SerializedName("matched_quantity")]
    #[Serializer\Groups(array(SplGroups::READ))]
    #[SPL\IsReadOnly]
    public int $matchedQuantity = 1;

    /**
     * Field for Orders Item.
     */
    #[Assert\NotNull]
    #[Assert\Type("string")]
    #[Serializer\SerializedName("order_item_field")]
    #[Serializer\Groups(array(SplGroups::READ))]
    #[SPL\IsReadOnly]
    public string $orderItemField = "product_ref";

    /**
     * Field for Orders Value.
     *
     * @var string
     */
    #[Assert\NotNull]
    #[Assert\Type("string")]
    #[Serializer\SerializedName("order_item_value")]
    #[Serializer\Groups(array(SplGroups::READ))]
    #[SPL\IsReadOnly]
    public string $orderItemValue;

    /**
     * Product Target Field.
     */
    #[Assert\NotNull]
    #[Assert\Type("string")]
    #[Serializer\SerializedName("product_field")]
    #[Serializer\Groups(array(SplGroups::READ))]
    #[SPL\IsReadOnly]
    public string $productField = "id";

    /**
     * Product Target Value.
     */
    #[Assert\NotNull]
    #[Assert\Type("string")]
    #[Serializer\SerializedName("product_value")]
    #[Serializer\Groups(array(SplGroups::READ))]
    #[SPL\IsReadOnly]
    public ?string $productValue = null;

    public function __toString(): string
    {
        return (string) $this->orderItemValue;
    }

    public function toArray(): array
    {
        return array(
            "matched_quantity" => $this->matchedQuantity,
            "order_item_field" => $this->orderItemField,
            "order_item_value" => $this->orderItemValue,
            "product_field" => $this->productField,
            "product_value" => $this->productValue,
        );
    }
}
