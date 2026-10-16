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
use Symfony\Component\Validator\Constraints as Assert;

/**
 * ShippingBo Objects Creation & Update Dates
 */
trait SboCoreTrait
{
    /**
     * The creation timestamp of the entity.
     */
    #[Assert\Type("DateTime")]
    #[Serializer\SerializedName("created_at")]
    #[Serializer\Groups(array(SplGroups::READ))]
    #[SPL\Field(name: "Created At", desc: "The creation timestamp of the entity.", group: "Meta")]
    #[SPL\Microdata("http://schema.org/DataFeedItem", "dateCreated")]
    #[SPL\IsReadOnly]
    public ?DateTime $createdAt = null;

    /**
     * The update timestamp of the entity.
     */
    #[Assert\Type("DateTime")]
    #[Serializer\SerializedName("updated_at")]
    #[Serializer\Groups(array(SplGroups::READ))]
    #[SPL\Field(name: "Updated At", desc: "The update timestamp of the entity.", group: "Meta")]
    #[SPL\Microdata("http://schema.org/DataFeedItem", "dateUpdated")]
    #[SPL\IsReadOnly]
    public ?DateTime $updatedAt = null;
}
