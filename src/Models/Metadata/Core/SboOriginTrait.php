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

use DateTime;
use Splash\Metadata\Attributes as SPL;
use Splash\OpenApi\Dictionary\SerializerGroups as SplGroups;
use Symfony\Component\Serializer\Attribute as Serializer;
use Symfony\Component\Serializer\Normalizer\DateTimeNormalizer;
use Symfony\Component\Validator\Constraints as Assert;

/**
 * ShippingBo Objects Origin: the Sales Channel the Object comes from
 */
trait SboOriginTrait
{
    /**
     * The Entity Origin Name.
     */
    #[Assert\NotNull]
    #[Assert\Type("string")]
    #[Serializer\SerializedName("origin")]
    #[Serializer\Groups(SplGroups::DEFAULT_REQUIRED)]
    #[SPL\Field(name: "Origin", desc: "The Entity Origin Name.")]
    #[SPL\Microdata("http://splashync.com/schemas", "SourceNodeName")]
    #[SPL\IsRequired]
    public string $origin;

    /**
     * The Entity Origin Reference.
     */
    #[Assert\NotNull]
    #[Assert\Type("string")]
    #[Serializer\SerializedName("origin_ref")]
    #[Serializer\Groups(SplGroups::ALL)]
    #[SPL\Field(name: "Origin Ref", desc: "The Entity Origin Reference.")]
    #[SPL\Microdata("http://schema.org/Order", "orderNumber")]
    #[SPL\IsRequired]
    #[SPL\Flags(listed: true)]
    public string $origin_ref;

    /**
     * The Entity Origin Creation Date.
     */
    #[Assert\NotNull]
    #[Assert\Type("DateTime")]
    #[Serializer\SerializedName("origin_created_at")]
    #[Serializer\Groups(SplGroups::DEFAULT_REQUIRED)]
    #[Serializer\Context(normalizationContext: array(DateTimeNormalizer::FORMAT_KEY => 'Y-m-d\TH:i:sP'))]
    #[SPL\Field(name: "Origin Created", desc: "The Entity Origin Creation Date.")]
    #[SPL\Microdata("http://schema.org/DataFeedItem", "dateCreated")]
    #[SPL\IsRequired]
    public ?DateTime $origin_created_at = null;
}
