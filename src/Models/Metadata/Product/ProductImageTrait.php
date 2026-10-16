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

use Splash\Core\Dictionary\SplFields;
use Splash\Core\Helpers\ImagesHelper;
use Splash\Metadata\Attributes as SPL;
use Splash\OpenApi\Dictionary\SerializerGroups as SplGroups;
use Symfony\Component\Serializer\Attribute as Serializer;
use Symfony\Component\Validator\Constraints as Assert;

/**
 * Product Image Models
 */
trait ProductImageTrait
{
    /**
     * Product Picture Url.
     *
     * @var null|string
     */
    #[Assert\Type("string")]
    #[Serializer\SerializedName("picture_url")]
    #[Serializer\Groups(array(SplGroups::READ, SplGroups::WRITE))]
    #[SPL\Field(type: SplFields::URL, group: "Meta")]
    #[SPL\Microdata("http://schema.org/Product", "coverImageUrl")]
    public ?string $pictureUrl = null;

    /**
     * Product Picture Definition.
     *
     * @var null|array
     */
    #[Assert\Type("string")]
    #[Serializer\Groups(array(SplGroups::READ))]
    #[SPL\Field(type: SplFields::IMG, group: "Meta")]
    #[SPL\Microdata("http://schema.org/Product", "coverImage")]
    #[SPL\IsReadOnly]
    public ?array $picture = null;

    //====================================================================//
    // GENERIC GETTERS & SETTERS
    //====================================================================//

    /**
     * @return null|array
     */
    public function getPicture(): ?array
    {
        //====================================================================//
        // No Image Defined
        if (empty($this->pictureUrl)) {
            return null;
        }
        //====================================================================//
        // Touch Image with Curl (In Case first reading)
        if (!ImagesHelper::touchRemoteFile($this->pictureUrl)) {
            return null;
        }

        //====================================================================//
        // Encode Image Infos from Url
        return ImagesHelper::encodeFromUrl(
            "Product Picture",
            $this->pictureUrl,
            $this->pictureUrl
        ) ?: null;
    }
}
