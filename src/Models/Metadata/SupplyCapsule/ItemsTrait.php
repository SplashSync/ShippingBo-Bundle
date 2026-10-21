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

namespace Splash\Connectors\ShippingBo\Models\Metadata\SupplyCapsule;

use Splash\Connectors\ShippingBo\Models\Metadata\SupplyCapsuleItem;
use Splash\Metadata\Attributes as SPL;
use Splash\OpenApi\Dictionary\SerializerGroups as SplGroups;
use Symfony\Component\Serializer\Attribute as Serializer;
use Symfony\Component\Validator\Constraints as Assert;

trait ItemsTrait
{
    /**
     * Supplier Order Items Lines.
     *
     * @var SupplyCapsuleItem[]
     */
    #[Assert\All(array(
        new Assert\Type(SupplyCapsuleItem::class)
    ))]
    #[SPL\ListResource(targetClass: SupplyCapsuleItem::class)]
    #[SPL\Accessor(factory: "createCapsuleItem")]
    #[SPL\IsRequired]
    public array $supplyCapsuleItems = array();

    /**
     * Original Supplier Order Items Lines.
     *
     * @var SupplyCapsuleItem[]
     */
    #[SPL\Exclude]
    public array $oldSupplyCapsuleItems = array();

    /**
     * Get Supplier Order Items for the Api: only valid items are sent
     *
     * @return SupplyCapsuleItem[]
     */
    #[Serializer\SerializedName("supply_capsule_items")]
    #[Serializer\Groups(SplGroups::DEFAULT_REQUIRED)]
    public function getApiCapsuleItems(): array
    {
        return $this->getValidCapsuleItem();
    }

    /**
     * Set Supplier Order Items from the Api & Archive them for Update Comparisons
     *
     * @param SupplyCapsuleItem[] $items
     */
    #[Serializer\SerializedName("supply_capsule_items")]
    #[Serializer\Groups(SplGroups::DEFAULT_REQUIRED)]
    public function setApiCapsuleItems(array $items): static
    {
        $this->supplyCapsuleItems = $items;
        $this->archiveOriginalItems();

        return $this;
    }

    /**
     * Archive Original Items for Update Comparisons
     */
    public function archiveOriginalItems(): void
    {
        $this->oldSupplyCapsuleItems = array();
        foreach ($this->supplyCapsuleItems as $item) {
            if (empty($item->id)) {
                continue;
            }
            $this->oldSupplyCapsuleItems[(string) $item->id] = clone $item;
        }
    }

    /**
     * Update Order Items Source & Source Ref.
     *
     * @return void
     */
    public function updateItemsSources(): void
    {
        foreach ($this->supplyCapsuleItems as &$upItem) {
            $upItem->source = $this->source ?? self::DEFAULT_SOURCE;
        }
    }

    /**
     * Get Original Supply Capsule Item Md5
     */
    public function getOriginalItemMd5(string $itemId): ?string
    {
        $originalItem = $this->getOriginalItem($itemId);

        return $originalItem?->getMd5();
    }

    /**
     * Delete Original Order Item
     */
    public function deleteOriginalItem(string $itemId): void
    {
        if ($this->getOriginalItem($itemId)) {
            unset($this->oldSupplyCapsuleItems[$itemId]);
        }
    }

    /**
     * Create a New Supply Capsule Item
     */
    public function createCapsuleItem(): SupplyCapsuleItem
    {
        return  new SupplyCapsuleItem();
    }

    /**
     * Only Validated Supply Capsule Items
     *
     * @return SupplyCapsuleItem[]
     */
    public function getValidCapsuleItem(): array
    {
        $capsuleItems = array();
        foreach ($this->supplyCapsuleItems as $capsuleItem) {
            //====================================================================//
            // Product
            if (empty($capsuleItem->productRef) || empty($capsuleItem->quantity)) {
                continue;
            }
            $capsuleItems[] = $capsuleItem;
        }

        return $capsuleItems;
    }

    /**
     * Get Original Order Item
     */
    private function getOriginalItem(string $itemId): ?SupplyCapsuleItem
    {
        return $this->oldSupplyCapsuleItems[$itemId] ?? null;
    }
}
