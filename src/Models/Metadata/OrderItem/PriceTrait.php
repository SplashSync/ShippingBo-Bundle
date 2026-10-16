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

namespace Splash\Connectors\ShippingBo\Models\Metadata\OrderItem;

use ArrayObject;
use Splash\Connectors\ShippingBo\DataTransformer\PriceTransformer as PT;
use Splash\Core\Dictionary\SplFields;
use Splash\Core\Helpers\PricesHelper;
use Splash\Metadata\Attributes as SPL;
use Splash\OpenApi\Dictionary\SerializerGroups as SplGroups;
use Symfony\Component\Serializer\Attribute as Serializer;
use Symfony\Component\Validator\Constraints as Assert;

/**
 * Order Item Price Parsing
 */
trait PriceTrait
{
    /**
     * Order Line Discount Percent.
     *
     * @var null|float
     */
    #[Assert\Type("float")]
    #[Serializer\SerializedName("discount")]
    #[Serializer\Groups(array(SplGroups::WRITE))]
    #[SPL\Field(type: SplFields::DOUBLE)]
    #[SPL\Microdata("http://schema.org/Order", "discount")]
    #[SPL\IsWriteOnly]
    #[SPL\PreferRead]
    protected ?float $discount = 0.0;

    //====================================================================//
    // SBO PRICE PROPERTIES
    //====================================================================//

    /**
     * Order Line Items Price Tax Included.
     *
     * @var null|int
     */
    #[Assert\Type("integer")]
    #[Serializer\SerializedName("price_tax_included_cents")]
    #[Serializer\Groups(array(SplGroups::READ, SplGroups::WRITE))]
    #[SPL\Exclude]
    protected ?int $price_tax_included_cents = 0;

    /**
     * Order Line Items Price Currency.
     *
     * @var string
     */
    #[Assert\Type("string")]
    #[Serializer\SerializedName("price_tax_included_currency")]
    #[Serializer\Groups(array(SplGroups::READ, SplGroups::WRITE))]
    #[SPL\Exclude]
    protected ?string $price_tax_included_currency = "EUR";

    /**
     * Order Line Items Price Tax Excluded.
     *
     * @var null|int
     */
    #[Assert\Type("integer")]
    #[Serializer\SerializedName("price_cents")]
    #[Serializer\Groups(array(SplGroups::READ, SplGroups::WRITE))]
    #[SPL\Exclude]
    protected ?int $price_cents = null;

    /**
     * Order Line Items Price Tax Amount.
     *
     * @var null|int
     */
    #[Assert\Type("integer")]
    #[Serializer\SerializedName("tax_cents")]
    #[Serializer\Groups(array(SplGroups::READ, SplGroups::WRITE))]
    #[SPL\Exclude]
    protected ?int $tax_cents = null;

    //====================================================================//
    // SPLASH PRICE FIELDS
    //====================================================================//

    /**
     * Order Item Unit Price.
     *
     * @var null|array
     */
    #[Assert\Type("array")]
    #[Serializer\SerializedName("price")]
    #[Serializer\Groups(array(SplGroups::READ, SplGroups::WRITE, SplGroups::REQUIRED))]
    #[SPL\Field(type: SplFields::PRICE)]
    #[SPL\Microdata("http://schema.org/PriceSpecification", "price")]
    #[SPL\IsRequired]
    #[SPL\PreferWrite]
    private ?array $price = null;

    //====================================================================//
    // SBO PRICE ACCESSORS, USED BY THE SERIALIZER
    //====================================================================//

    /**
     * Get Order Line Discount Percent
     */
    public function getDiscount(): ?float
    {
        return $this->discount;
    }

    /**
     * Get Line Price Tax Included, in Cents
     */
    public function getPriceTaxIncludedCents(): ?int
    {
        return $this->price_tax_included_cents;
    }

    /**
     * Set Line Price Tax Included, in Cents
     */
    public function setPriceTaxIncludedCents(?int $value): static
    {
        $this->price_tax_included_cents = $value;

        return $this;
    }

    /**
     * Get Line Price Currency
     */
    public function getPriceTaxIncludedCurrency(): ?string
    {
        return $this->price_tax_included_currency;
    }

    /**
     * Set Line Price Currency
     */
    public function setPriceTaxIncludedCurrency(?string $value): static
    {
        $this->price_tax_included_currency = $value;

        return $this;
    }

    /**
     * Get Line Price Tax Excluded, in Cents
     */
    public function getPriceCents(): ?int
    {
        return $this->price_cents;
    }

    /**
     * Set Line Price Tax Excluded, in Cents
     */
    public function setPriceCents(?int $value): static
    {
        $this->price_cents = $value;

        return $this;
    }

    /**
     * Get Line Tax Amount, in Cents
     */
    public function getTaxCents(): ?int
    {
        return $this->tax_cents;
    }

    /**
     * Set Line Tax Amount, in Cents
     */
    public function setTaxCents(?int $value): static
    {
        $this->tax_cents = $value;

        return $this;
    }

    //====================================================================//
    // PRICE TRANSFORMERS
    //====================================================================//

    /**
     * Get Order Item Unit Price
     *
     * @return null|array
     */
    public function getPrice(): ?array
    {
        //====================================================================//
        // Detect Line Unit Price
        $price = PricesHelper::encode(
            $this->getUnitPriceWithoutTax(),
            $this->getTaxPercent(),
            null,
            $this->price_tax_included_currency ?? "EUR",
        );

        return is_array($price) ? $price : null;
    }

    /**
     * Set Order Item Unit Price
     *
     * @param null|array|ArrayObject $unitPrice
     *
     * @return void
     */
    public function setPrice($unitPrice): void
    {
        //====================================================================//
        // Store Unit Price
        $this->price = $unitPrice ? (array) $unitPrice : null;
        //====================================================================//
        // Update Order Item Prices
        $this->updateItemPrices();
    }

    /**
     * Set Order Item Price Discount
     *
     * @param null|float $discount
     *
     * @return void
     */
    public function setDiscount(?float $discount): void
    {
        //====================================================================//
        // Store Price Discount
        $this->discount = $discount;
        //====================================================================//
        // Update Order Item Prices
        $this->updateItemPrices();
    }

    /**
     * Update Order Item Prices Properties
     *
     * @return void
     */
    private function updateItemPrices(): void
    {
        if (!is_array($this->price)) {
            return;
        }

        $this->price_tax_included_cents = $this->toPricesInCents((float) PricesHelper::taxIncluded($this->price));
        $this->price_cents = $this->toPricesInCents((float) PricesHelper::taxExcluded($this->price));
        $this->tax_cents = $this->toPricesInCents((float) PricesHelper::taxAmount($this->price));
        $this->price_tax_included_currency = $this->price['code'] ?? "EUR";
    }

    /**
     * Convert Float Prices to Cents with Discount
     *
     * @param float $amount
     *
     * @return int
     */
    private function toPricesInCents(float $amount): int
    {
        //====================================================================//
        // Convert Unit to Total Price
        $price = ($this->quantity ?? 1) * $amount;
        //====================================================================//
        // Apply Discount
        if ($this->discount > 0) {
            $price -= $this->discount * $price / 100;
        }

        return PT::toCents($price);
    }

    /**
     * Get Order Item Unit Price without Tax
     *
     * @return float
     */
    private function getUnitPriceWithoutTax(): float
    {
        //====================================================================//
        // Detect Line Total Price without Tax
        $total = $this->price_cents ?? $this->price_tax_included_cents ?? 0;
        //====================================================================//
        // Convert to Unit Price
        if (($this->quantity ?? 0) > 0) {
            return round((float) ($total / $this->quantity) / 100, 3);
        }

        return 0.0;
    }

    /**
     * Get Order Item Price Tax Percentile
     *
     * @return float
     */
    private function getTaxPercent(): float
    {
        //====================================================================//
        // Both Price without Tax & Tax are defined
        if (($this->price_cents > 0) && ($this->tax_cents > 0)) {
            return round((float) ($this->tax_cents / $this->price_cents) * 100, 3);
        }

        return 0.0;
    }
}
