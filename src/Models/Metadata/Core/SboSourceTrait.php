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

namespace Splash\Connectors\ShippingBo\Models\Metadata\Core;

use Splash\Metadata\Attributes as SPL;
use Splash\OpenApi\Dictionary\SerializerGroups as SplGroups;
use Symfony\Component\Serializer\Attribute as Serializer;
use Symfony\Component\Validator\Constraints as Assert;

/**
 * ShippingBo Objects Source: the Application that pushed the Object
 */
trait SboSourceTrait
{
    /**
     * Default Source Name of Objects pushed by Splash
     */
    public const DEFAULT_SOURCE = "Splashsync";

    /**
     * The Entity Source Name.
     */
    #[Assert\NotNull]
    #[Assert\Type("string")]
    #[Serializer\SerializedName("source")]
    #[Serializer\Groups(SplGroups::ALL)]
    #[SPL\Field(name: "Source", desc: "The Entity Source Name.")]
    #[SPL\IsRequired]
    #[SPL\Flags(listed: true)]
    public ?string $source = self::DEFAULT_SOURCE;

    /**
     * The Entity Source Reference.
     */
    #[Assert\NotNull]
    #[Assert\Type("string")]
    #[Serializer\SerializedName("source_ref")]
    #[Serializer\Groups(SplGroups::ALL)]
    #[SPL\Field(name: "Source ref.", desc: "The Entity Source Reference.")]
    #[SPL\Microdata("http://splashync.com/schemas", "ObjectId")]
    #[SPL\IsRequired]
    #[SPL\Flags(listed: true, searchable: true)]
    public ?string $source_ref = null;

    /**
     * Set Source ref
     */
    public function setSourceRef(?string $sourceRef): static
    {
        $this->source_ref = $sourceRef;

        return $this;
    }

    /**
     * Get Source ref
     */
    public function getSourceRef(): ?string
    {
        return $this->source_ref;
    }
}
