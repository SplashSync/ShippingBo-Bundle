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

use Splash\Metadata\Attributes as SPL;
use Splash\OpenApi\Dictionary\SerializerGroups as SplGroups;
use Symfony\Component\Serializer\Attribute as Serializer;
use Symfony\Component\Validator\Constraints as Assert;

/**
 * Product User Other Refs Models
 */
trait ProductOtherRefsTrait
{
    /**
     * Other Ref 1.
     *
     * @var null|string
     */
    #[Assert\Type("string")]
    #[Serializer\SerializedName("other_ref1")]
    #[Serializer\Groups(array(SplGroups::READ, SplGroups::WRITE))]
    #[SPL\Field(desc: "[Technical] Description", group: "Other Refs")]
    #[SPL\Microdata("http://schema.org/Product", "description")]
    public ?string $otherRef1 = null;

    /**
     * Other Ref 2.
     *
     * @var null|string
     */
    #[Assert\Type("string")]
    #[Serializer\SerializedName("other_ref2")]
    #[Serializer\Groups(array(SplGroups::READ, SplGroups::WRITE))]
    #[SPL\Field(group: "Other Refs")]
    public ?string $otherRef2 = null;

    /**
     * Other Ref 3.
     *
     * @var null|string
     */
    #[Assert\Type("string")]
    #[Serializer\SerializedName("other_ref3")]
    #[Serializer\Groups(array(SplGroups::READ, SplGroups::WRITE))]
    #[SPL\Field(group: "Other Refs")]
    public ?string $otherRef3 = null;

    /**
     * Other Ref 4.
     *
     * @var null|string
     */
    #[Assert\Type("string")]
    #[Serializer\SerializedName("other_ref4")]
    #[Serializer\Groups(array(SplGroups::READ, SplGroups::WRITE))]
    #[SPL\Field(group: "Other Refs")]
    public ?string $otherRef4 = null;

    /**
     * Other Ref 5.
     *
     * @var null|string
     */
    #[Assert\Type("string")]
    #[Serializer\SerializedName("other_ref5")]
    #[Serializer\Groups(array(SplGroups::READ, SplGroups::WRITE))]
    #[SPL\Field(group: "Other Refs")]
    public ?string $otherRef5 = null;

    /**
     * Other Ref 6.
     *
     * @var null|string
     */
    #[Assert\Type("string")]
    #[Serializer\SerializedName("other_ref6")]
    #[Serializer\Groups(array(SplGroups::READ, SplGroups::WRITE))]
    #[SPL\Field(group: "Other Refs")]
    public ?string $otherRef6 = null;

    /**
     * Other Ref 7.
     *
     * @var null|string
     */
    #[Assert\Type("string")]
    #[Serializer\SerializedName("other_ref7")]
    #[Serializer\Groups(array(SplGroups::READ, SplGroups::WRITE))]
    #[SPL\Field(group: "Other Refs")]
    public ?string $otherRef7 = null;

    /**
     * Other Ref 8.
     *
     * @var null|string
     */
    #[Assert\Type("string")]
    #[Serializer\SerializedName("other_ref8")]
    #[Serializer\Groups(array(SplGroups::READ, SplGroups::WRITE))]
    #[SPL\Field(group: "Other Refs")]
    public ?string $otherRef8 = null;

    /**
     * Other Ref 9.
     *
     * @var null|string
     */
    #[Assert\Type("string")]
    #[Serializer\SerializedName("other_ref9")]
    #[Serializer\Groups(array(SplGroups::READ, SplGroups::WRITE))]
    #[SPL\Field(group: "Other Refs")]
    public ?string $otherRef9 = null;

    /**
     * Other Ref 10.
     *
     * @var null|string
     */
    #[Assert\Type("string")]
    #[Serializer\SerializedName("other_ref10")]
    #[Serializer\Groups(array(SplGroups::READ, SplGroups::WRITE))]
    #[SPL\Field(group: "Other Refs")]
    public ?string $otherRef10 = null;

    /**
     * Other Ref 11.
     *
     * @var null|string
     */
    #[Assert\Type("string")]
    #[Serializer\SerializedName("other_ref11")]
    #[Serializer\Groups(array(SplGroups::READ, SplGroups::WRITE))]
    #[SPL\Field(group: "Other Refs")]
    public ?string $otherRef11 = null;

    /**
     * Other Ref 12.
     *
     * @var null|string
     */
    #[Assert\Type("string")]
    #[Serializer\SerializedName("other_ref12")]
    #[Serializer\Groups(array(SplGroups::READ, SplGroups::WRITE))]
    #[SPL\Field(group: "Other Refs")]
    public ?string $otherRef12 = null;

    /**
     * Other Ref 13.
     *
     * @var null|string
     */
    #[Assert\Type("string")]
    #[Serializer\SerializedName("other_ref13")]
    #[Serializer\Groups(array(SplGroups::READ, SplGroups::WRITE))]
    #[SPL\Field(group: "Other Refs")]
    public ?string $otherRef13 = null;

    /**
     * Other Ref 14.
     *
     * @var null|string
     */
    #[Assert\Type("string")]
    #[Serializer\SerializedName("other_ref14")]
    #[Serializer\Groups(array(SplGroups::READ, SplGroups::WRITE))]
    #[SPL\Field(group: "Other Refs")]
    public ?string $otherRef14 = null;

    /**
     * Other Ref 15.
     *
     * @var null|string
     */
    #[Assert\Type("string")]
    #[Serializer\SerializedName("other_ref15")]
    #[Serializer\Groups(array(SplGroups::READ, SplGroups::WRITE))]
    #[SPL\Field(group: "Other Refs")]
    public ?string $otherRef15 = null;
}
