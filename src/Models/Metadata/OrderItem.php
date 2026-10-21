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
use Splash\OpenApi\Interfaces\HydratorAwareObjectInterface;
use Symfony\Component\Serializer\Attribute as Serializer;
use Symfony\Component\Validator\Constraints as Assert;

/**
 * Class representing the Order Item model.
 *
 * @SuppressWarnings(CamelCasePropertyName)
 */
class OrderItem implements HydratorAwareObjectInterface
{
    use Core\SboHydratorAwareTrait;

    //====================================================================//
    // Splash Core Traits

    //====================================================================//
    // SBO CORE DATA
    use Core\SboCoreTrait;
    use Core\SboSourceTrait;

    //====================================================================//
    // SBO ORDER ITEM DATA
    use OrderItem\PriceTrait;
    //====================================================================//
    // JSON PREFIXES
    const COLLECTION_PROP = "order_items";
    const ITEMS_PROP = "order_item";

    /**
     * Unique identifier.
     *
     * @var null|string
     */
    #[Assert\NotNull]
    #[Assert\Type("string")]
    #[Serializer\SerializedName("id")]
    #[Serializer\Groups(array(SplGroups::READ, SplGroups::WRITE, SplGroups::LIST))]
    #[SPL\Exclude]
    public ?string $id = null;

    //====================================================================//
    // ORDER PRODUCT INFO
    //====================================================================//

    /**
     * Product Name.
     *
     * @var string
     */
    #[Assert\NotNull]
    #[Assert\Type("string")]
    #[Serializer\SerializedName("title")]
    #[Serializer\Groups(array(SplGroups::READ, SplGroups::WRITE, SplGroups::REQUIRED))]
    #[SPL\Microdata("http://schema.org/partOfInvoice", "description")]
    #[SPL\IsRequired]
    public ?string $title = null;

    /**
     * Product SKU.
     *
     * @var string
     */
    #[Assert\NotNull]
    #[Assert\Type("string")]
    #[Serializer\SerializedName("product_ref")]
    #[Serializer\Groups(array(SplGroups::READ, SplGroups::WRITE, SplGroups::REQUIRED))]
    #[SPL\Microdata("http://schema.org/Product", "sku")]
    #[SPL\IsRequired]
    public ?string $product_ref;

    /**
     * Product EAN 13.
     *
     * @var null|string
     */
    #[Assert\NotNull]
    #[Assert\Type("string")]
    #[Serializer\SerializedName("product_ean")]
    #[Serializer\Groups(array(SplGroups::READ, SplGroups::WRITE))]
    #[SPL\Microdata("http://schema.org/Product", "gtin13")]
    public ?string $product_ean = null;

    //====================================================================//
    // ORDER ITEM QTY
    //====================================================================//

    /**
     * Ordered Quantities.
     *
     * @var int
     */
    #[Assert\NotNull]
    #[Assert\Type("integer")]
    #[Serializer\SerializedName("quantity")]
    #[Serializer\Groups(array(SplGroups::READ, SplGroups::WRITE, SplGroups::REQUIRED))]
    #[SPL\Microdata("http://schema.org/QuantitativeValue", "value")]
    #[SPL\IsRequired]
    public ?int $quantity = null;

    //====================================================================//
    // ORDER ITEM MAIN METHODS
    //====================================================================//

    /**
     * Convert to String
     *
     * @return string
     */
    public function __toString(): string
    {
        return 'Order Item '.($this->id ?? "NEW");
    }

    /**
     * Get Order Item ID
     *
     * @return null|string
     */
    public function getId(): ?string
    {
        return $this->id ?? null;
    }

    /**
     * Check if Order Item is to Create= on API
     *
     * @return bool
     */
    public function isNew(): bool
    {
        return empty($this->id ?? null);
    }

    /**
     * Check if Order Item is Valid for Create/Update
     *
     * @return bool
     */
    public function isValid(): bool
    {
        return !empty($this->title)
            && (!empty($this->product_ref ?? null) || !empty($this->product_ean ?? null))
            && (($this->quantity ?? 0) >= 0)
        ;
    }

    /**
     * Check if Order Item is Considered as Deleted
     *
     * @return bool
     */
    public function isDeleted(): bool
    {
        return empty($this->quantity ?? 0);
    }

    /**
     * Mark this Item as Deleted
     *
     * @return $this
     */
    public function setDeleted(): self
    {
        $this->title = "DELETED";
        $this->quantity = 0;

        return $this;
    }

    /**
     * Compute Order Item Md5
     *
     * @return string
     */
    public function getMd5(): string
    {
        return md5(serialize(array(
            $this->title,
            $this->product_ref ?? null,
            $this->product_ean ?? null,
            $this->quantity ?? null,
            $this->price_tax_included_cents ?? null,
            $this->price_tax_included_currency ?? null,
            $this->price_cents ?? null,
            $this->tax_cents ?? null,
        )));
    }

    //====================================================================//
    // FAKE ORDER ITEM GENERATOR
    //====================================================================//

    /**
     * @return OrderItem
     */
    public static function fake(): OrderItem
    {
        $orderItem = new self();
        $orderItem->id = (string) rand(10, 1000);
        $orderItem->title = "Fake me up";
        $orderItem->product_ref = "FakeSKU".rand(1000, 9999);
        $orderItem->quantity = rand(1, 10);
        $orderItem->source = "SplashSync";
        $orderItem->source_ref = $orderItem->product_ref."-".rand(1, 10);

        return $orderItem;
    }
}
