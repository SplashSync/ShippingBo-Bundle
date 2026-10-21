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

use Splash\Core\Dictionary\SplFields;
use Splash\Metadata\Attributes as SPL;
use Splash\OpenApi\Attributes\Rest\RestResource;
use Splash\OpenApi\Dictionary\SerializerGroups as SplGroups;
use Splash\OpenApi\Interfaces\HydratorAwareObjectInterface;
use Symfony\Component\Serializer\Attribute as Serializer;
use Symfony\Component\Validator\Constraints as Assert;

/**
 * Class representing the Address model.
 *
 * @SuppressWarnings(TooManyFields)
 */
#[SPL\SplashObject(
    name: "Customer Address",
    description: "ShippingBo Address Object",
    ico: "fa fa-envelope",
)]
#[RestResource(
    collectionUri: "/addresses",
    itemUri: "/addresses/{id}",
)]
class Address implements HydratorAwareObjectInterface
{
    use Core\SboHydratorAwareTrait;

    use Core\SboCoreTrait;

    const COLLECTION_PROP = "addresses";
    const ITEMS_PROP = "address";

    /**
     * Unique identifier.
     *
     * @var string
     */
    #[Assert\NotNull]
    #[Assert\Type("string")]
    #[Serializer\SerializedName("id")]
    #[Serializer\Groups(array(SplGroups::READ, SplGroups::LIST))]
    #[SPL\Exclude]
    public string $id;

    /**
     * Client's full name.
     *
     * @var null|string
     */
    #[Assert\Type("string")]
    #[Serializer\SerializedName("fullname")]
    #[Serializer\Groups(array(SplGroups::READ, SplGroups::WRITE))]
    #[SPL\Microdata("http://schema.org/PostalAddress", "alternateName")]
    public ?string $fullname = null;

    /**
     * Client's firstname.
     *
     * @var null|string
     */
    #[Assert\NotNull]
    #[Assert\Type("string")]
    #[Serializer\SerializedName("firstname")]
    #[Serializer\Groups(array(SplGroups::READ, SplGroups::WRITE, SplGroups::LIST))]
    #[SPL\Microdata("http://schema.org/Person", "familyName")]
    #[SPL\Flags(listed: true)]
    public ?string $firstname = null;

    /**
     * Client's lastname.
     *
     * @var string
     */
    #[Assert\NotNull]
    #[Assert\Type("string")]
    #[Serializer\SerializedName("lastname")]
    #[Serializer\Groups(array(SplGroups::READ, SplGroups::WRITE, SplGroups::LIST))]
    #[SPL\Microdata("http://schema.org/Person", "givenName")]
    #[SPL\Flags(listed: true)]
    public ?string $lastname = null;

    /**
     * Client's Company Name.
     *
     * @var null|string
     */
    #[Assert\Type("string")]
    #[Serializer\SerializedName("company_name")]
    #[Serializer\Groups(array(SplGroups::READ, SplGroups::WRITE))]
    #[SPL\Microdata("http://schema.org/Organization", "legalName")]
    public ?string $company = null;

    /**
     * Client's Email.
     *
     * @var null|string
     */
    #[Assert\Type("string")]
    #[Serializer\SerializedName("email")]
    #[Serializer\Groups(array(SplGroups::READ, SplGroups::WRITE, SplGroups::LIST))]
    #[SPL\Field(type: SplFields::EMAIL)]
    #[SPL\Microdata("http://schema.org/ContactPoint", "email")]
    #[SPL\Flags(listed: true)]
    public ?string $email = null;

    /**
     * Client's Phone 1.
     *
     * @var null|string
     */
    #[Assert\Type("string")]
    #[Serializer\SerializedName("phone1")]
    #[Serializer\Groups(array(SplGroups::READ, SplGroups::WRITE))]
    #[SPL\Field(type: SplFields::PHONE)]
    #[SPL\Microdata("http://schema.org/PostalAddress", "telephone")]
    public ?string $phone1 = null;

    /**
     * Client's Phone 2.
     *
     * @var null|string
     */
    #[Assert\Type("string")]
    #[Serializer\SerializedName("phone2")]
    #[Serializer\Groups(array(SplGroups::READ, SplGroups::WRITE))]
    #[SPL\Field(type: SplFields::PHONE)]
    #[SPL\Microdata("http://schema.org/Person", "telephone")]
    public ?string $phone2 = null;

    /**
     * Client's Street 1.
     *
     * @var null|string
     */
    #[Assert\Type("string")]
    #[Serializer\SerializedName("street1")]
    #[Serializer\Groups(array(SplGroups::READ, SplGroups::WRITE))]
    #[SPL\Microdata("http://schema.org/PostalAddress", "streetAddress")]
    public ?string $street1 = null;

    /**
     * Client's Street 2.
     *
     * @var null|string
     */
    #[Assert\Type("string")]
    #[Serializer\SerializedName("street2")]
    #[Serializer\Groups(array(SplGroups::READ, SplGroups::WRITE))]
    #[SPL\Microdata("http://schema.org/PostalAddress", "postOfficeBoxNumber")]
    public ?string $street2 = null;

    /**
     * Client's Street 3.
     *
     * @var null|string
     */
    #[Assert\Type("string")]
    #[Serializer\SerializedName("street3")]
    #[Serializer\Groups(array(SplGroups::READ, SplGroups::WRITE))]
    #[SPL\Field]
    public ?string $street3 = null;

    /**
     * Client's Street 4.
     *
     * @var null|string
     */
    #[Assert\Type("string")]
    #[Serializer\SerializedName("street4")]
    #[Serializer\Groups(array(SplGroups::READ, SplGroups::WRITE))]
    #[SPL\Field]
    public ?string $street4 = null;

    /**
     * Client's City.
     *
     * @var null|string
     */
    #[Assert\Type("string")]
    #[Serializer\SerializedName("city")]
    #[Serializer\Groups(array(SplGroups::READ, SplGroups::WRITE, SplGroups::LIST))]
    #[SPL\Microdata("http://schema.org/PostalAddress", "addressLocality")]
    #[SPL\Flags(listed: true)]
    public ?string $city = null;

    /**
     * Client's Zip.
     *
     * @var null|string
     */
    #[Assert\Type("string")]
    #[Serializer\SerializedName("zip")]
    #[Serializer\Groups(array(SplGroups::READ, SplGroups::WRITE))]
    #[SPL\Microdata("http://schema.org/PostalAddress", "postalCode")]
    public ?string $zip = null;

    /**
     * Client's State.
     *
     * @var null|string
     */
    #[Assert\Type("string")]
    #[Serializer\SerializedName("state")]
    #[Serializer\Groups(array(SplGroups::READ, SplGroups::WRITE))]
    #[SPL\Microdata("http://schema.org/PostalAddress", "addressRegion")]
    public ?string $state = null;

    /**
     * Client's Country.
     *
     * @var string
     */
    #[Assert\NotNull]
    #[Assert\Type("string")]
    #[Serializer\SerializedName("country")]
    #[Serializer\Groups(array(SplGroups::READ, SplGroups::WRITE, SplGroups::REQUIRED))]
    #[SPL\Field(type: SplFields::COUNTRY)]
    #[SPL\Microdata("http://schema.org/PostalAddress", "addressCountry")]
    #[SPL\IsRequired]
    public string $country;

    /**
     * Client's Building.
     *
     * @var null|string
     */
    #[Assert\Type("string")]
    #[Serializer\SerializedName("building")]
    #[Serializer\Groups(array(SplGroups::READ, SplGroups::WRITE))]
    #[SPL\Field]
    public ?string $building = null;

    /**
     * Client's Apartment Number.
     *
     * @var null|string
     */
    #[Assert\Type("string")]
    #[Serializer\SerializedName("apartment_number")]
    #[Serializer\Groups(array(SplGroups::READ, SplGroups::WRITE))]
    #[SPL\Field]
    public ?string $apartment = null;

    /**
     * Client's Instruction.
     *
     * @var null|string
     */
    #[Assert\Type("string")]
    #[Serializer\SerializedName("instructions")]
    #[Serializer\Groups(array(SplGroups::READ, SplGroups::WRITE))]
    #[SPL\Field]
    public ?string $instructions = null;
}
