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

namespace Splash\Connectors\ShippingBo\Models\Metadata\Product;

use Splash\Core\Components\UnitConverter;
use Splash\Metadata\Attributes as SPL;
use Splash\OpenApi\Dictionary\SerializerGroups as SplGroups;
use Splash\Templates\ProductFields;
use Symfony\Component\Serializer\Attribute as Serializer;
use Symfony\Component\Validator\Constraints as Assert;

/**
 * Product Dimensions
 *
 * ShippingBo stores weight in grams and dimensions in millimeters, Splash
 * expects Kg and meters: properties hold the ShippingBo values, read & written
 * as is by the Serializer, Splash goes through the converting getApi* / setApi*.
 */
trait ProductDimensionsTrait
{
    /**
     * Product Weight, in grams as stored by ShippingBo.
     */
    #[Assert\Type("integer")]
    #[Serializer\SerializedName("weight")]
    #[Serializer\Groups(SplGroups::DEFAULT)]
    #[SPL\Template(ProductFields::WEIGHT)]
    #[SPL\Accessor(getter: "getApiWeight", setter: "setApiWeight")]
    public ?int $weight = null;

    /**
     * Product Height, in millimeters as stored by ShippingBo.
     */
    #[Assert\Type("integer")]
    #[Serializer\SerializedName("height")]
    #[Serializer\Groups(SplGroups::DEFAULT)]
    #[SPL\Template(ProductFields::HEIGHT)]
    #[SPL\Accessor(getter: "getApiHeight", setter: "setApiHeight")]
    public ?int $height = null;

    /**
     * Product Length, in millimeters as stored by ShippingBo.
     */
    #[Assert\Type("integer")]
    #[Serializer\SerializedName("length")]
    #[Serializer\Groups(SplGroups::DEFAULT)]
    #[SPL\Template(ProductFields::LENGTH)]
    #[SPL\Accessor(getter: "getApiLength", setter: "setApiLength")]
    public ?int $length = null;

    /**
     * Product Width, in millimeters as stored by ShippingBo.
     */
    #[Assert\Type("integer")]
    #[Serializer\SerializedName("width")]
    #[Serializer\Groups(SplGroups::DEFAULT)]
    #[SPL\Template(ProductFields::WIDTH)]
    #[SPL\Accessor(getter: "getApiWidth", setter: "setApiWidth")]
    public ?int $width = null;

    //====================================================================//
    // SPLASH CONVERTING ACCESSORS
    //====================================================================//

    /**
     * Get Product Weight for Splash, in Kg
     */
    public function getApiWeight(): ?float
    {
        return is_null($this->weight) ? null : $this->weight / UnitConverter::MASS_GRAM;
    }

    /**
     * Set Product Weight from Splash, in Kg
     */
    public function setApiWeight(?float $weight): static
    {
        $this->weight = ((int) round(UnitConverter::MASS_GRAM * (float) $weight)) ?: null;

        return $this;
    }

    /**
     * Get Product Height for Splash, in meters
     */
    public function getApiHeight(): ?float
    {
        return is_null($this->height) ? null : $this->height / UnitConverter::LENGTH_MILIMETER;
    }

    /**
     * Set Product Height from Splash, in meters
     */
    public function setApiHeight(?float $height): static
    {
        $this->height = ((int) round(UnitConverter::LENGTH_MILIMETER * (float) $height)) ?: null;

        return $this;
    }

    /**
     * Get Product Length for Splash, in meters
     */
    public function getApiLength(): ?float
    {
        return is_null($this->length) ? null : $this->length / UnitConverter::LENGTH_MILIMETER;
    }

    /**
     * Set Product Length from Splash, in meters
     */
    public function setApiLength(?float $length): static
    {
        $this->length = ((int) round(UnitConverter::LENGTH_MILIMETER * (float) $length)) ?: null;

        return $this;
    }

    /**
     * Get Product Width for Splash, in meters
     */
    public function getApiWidth(): ?float
    {
        return is_null($this->width) ? null : $this->width / UnitConverter::LENGTH_MILIMETER;
    }

    /**
     * Set Product Width from Splash, in meters
     */
    public function setApiWidth(?float $width): static
    {
        $this->width = ((int) round(UnitConverter::LENGTH_MILIMETER * (float) $width)) ?: null;

        return $this;
    }
}
