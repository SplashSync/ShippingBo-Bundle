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
 * Represents a Supply Capsule Item with its related data and utility methods.
 */
class SupplyCapsuleItem
{
    //====================================================================//
    // SBO CORE DATA
    use Core\SboCoreTrait;
    use Core\SboSourceTrait;

    //====================================================================//
    // Supply Capsule Item DATA
    use SupplyCapsuleItem\ProductTrait;

    /**
     * Unique ID.
     */
    #[Assert\NotNull()]
    #[Assert\Type("int")]
    #[Serializer\Groups(array(SplGroups::READ, SplGroups::WRITE))]
    #[SPL\Exclude]
    public ?int $id = null;

    /**
     * Item Source Name, copied from the Supply Capsule.
     */
    #[Assert\Type("string")]
    #[Serializer\SerializedName("source")]
    #[Serializer\Groups(SplGroups::DEFAULT)]
    #[SPL\IsReadOnly]
    public ?string $source = self::DEFAULT_SOURCE;

    /**
     * Expected Quantity.
     */
    #[Assert\NotNull()]
    #[Assert\Type("int")]
    #[Serializer\SerializedName("quantity")]
    #[Serializer\Groups(array(SplGroups::READ, SplGroups::WRITE, SplGroups::REQUIRED))]
    #[SPL\Microdata("http://schema.org/QuantitativeValue", "value")]
    #[SPL\IsRequired]
    #[SPL\PreferWrite]
    public int $quantity = 0;

    /**
     * Received Quantity.
     */
    #[Assert\NotNull()]
    #[Assert\Type("int")]
    #[Serializer\SerializedName("received_quantity")]
    #[Serializer\Groups(array(SplGroups::READ))]
    #[SPL\IsReadOnly]
    public int $receivedQuantity = 0;

    /**
     * Convert to String
     *
     * @return string
     */
    public function __toString(): string
    {
        return 'Capsule Item '.($this->id ?? "NEW");
    }

    /**
     * Ensure Source ref is Defined (MPN or SKU))
     */
    public function setSourceRef(?string $sourceRef): static
    {
        if (!empty($sourceRef)) {
            $this->source_ref = $sourceRef;
        }

        return $this;
    }

    /**
     * Ensure Source ref is Defined (MPN or SKU))
     */
    public function getSourceRef(): string
    {
        return $this->source_ref ?? $this->productRef ?? "";
    }

    /**
     * Check if Item is to Create on API
     */
    public function isNew(): bool
    {
        return empty($this->id ?? null);
    }

    /**
     * Check if Supply Capsule Item is Valid for Create/Update
     */
    public function isValid(): bool
    {
        return !empty($this->productRef)
            && !empty($this->quantity)
            && ($this->quantity >= 0)
        ;
    }

    /**
     * Compute Item Md5
     */
    public function getMd5(): string
    {
        return md5(serialize(array(
            $this->sourceRef ?? null,
            $this->productRef ?? null,
            $this->productUserRef ?? null,
            $this->productEan ?? null,
            $this->quantity,
        )));
    }
}
