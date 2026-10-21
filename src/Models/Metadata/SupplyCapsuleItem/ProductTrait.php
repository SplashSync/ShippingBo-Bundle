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

namespace Splash\Connectors\ShippingBo\Models\Metadata\SupplyCapsuleItem;

use Splash\Core\Dictionary\SplFields;
use Splash\Core\Helpers\ObjectsHelper;
use Splash\Metadata\Attributes as SPL;
use Splash\OpenApi\Dictionary\SerializerGroups as SplGroups;
use Symfony\Component\Serializer\Attribute as Serializer;
use Symfony\Component\Validator\Constraints as Assert;

trait ProductTrait
{
    /**
     * Product ID.
     */
    #[Assert\Type("int")]
    #[Serializer\SerializedName("product_id")]
    #[Serializer\Groups(array(SplGroups::READ))]
    #[SPL\Field(
        type: SplFields::ID.ObjectsHelper::SPLIT."Product",
        name: "Product ID",
        desc: "Product Identifier",
    )]
    #[SPL\Microdata("http://schema.org/Product", "productID")]
    #[SPL\IsReadOnly]
    public ?int $productId = null;

    /**
     * Product SKU.
     */
    #[Assert\Type("string")]
    #[Serializer\SerializedName("product_ref")]
    #[Serializer\Groups(array(SplGroups::READ, SplGroups::WRITE))]
    #[SPL\Microdata("http://schema.org/Product", "sku")]
    #[SPL\IsRequired]
    public ?string $productRef = null;

    /**
     * Product Identified SKU.
     */
    #[Assert\Type("string")]
    #[Serializer\SerializedName("product_user_ref")]
    #[Serializer\Groups(array(SplGroups::READ))]
    #[SPL\IsReadOnly]
    public ?string $productUserRef = null;

    /**
     * Product EAN 13.
     */
    #[Assert\Type("string")]
    #[Serializer\SerializedName("product_ean")]
    #[Serializer\Groups(array(SplGroups::READ, SplGroups::WRITE))]
    #[SPL\Microdata("http://schema.org/Product", "gtin13")]
    public ?string $productEan = null;

    /**
     * Convert Product ID for Splash
     */
    public function getProductId(): ?string
    {
        return $this->productId
            ? (string) ObjectsHelper::encode("Product", (string) $this->productId)
            : null
        ;
    }

    /**
     * Update Product ID from Splash
     */
    public function setProductId(?string $productId): self
    {
        $this->productId = $productId
            ? (int) ObjectsHelper::id($productId)
            : null
        ;

        return $this;
    }
}
