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
 * @SuppressWarnings(CamelCasePropertyName)
 */
#[SPL\SplashObject(
    name: "Webhook",
    description: "ShippingBo Webhook Object",
    ico: "fa fa-rss",
    allowPushDeleted: true,
)]
#[RestResource(
    collectionUri: "/update_hooks",
    itemUri: "/update_hooks/{id}",
)]
class Webhook implements HydratorAwareObjectInterface
{
    use Core\SboHydratorAwareTrait;

    const COLLECTION_PROP = "update_hooks";
    const ITEMS_PROP = "update_hook";

    #[Assert\NotNull]
    #[Assert\Type("string")]
    #[Serializer\Groups(array(SplGroups::READ, SplGroups::WRITE, SplGroups::LIST))]
    #[SPL\Exclude]
    public string $id;

    #[Assert\NotNull]
    #[Assert\Type("bool")]
    #[Serializer\Groups(array(SplGroups::READ, SplGroups::WRITE, SplGroups::LIST, SplGroups::REQUIRED))]
    #[SPL\Field(
        name: "Activated",
        desc: "Is this Webhook Activated"
    )]
    #[SPL\Flags(listed: true)]
    public bool $activated = true;

    #[Assert\Type("bool")]
    #[Serializer\Groups(array(SplGroups::READ, SplGroups::WRITE))]
    #[SPL\Field(
        name: "Visible",
        desc: "Is this Webhook Visible"
    )]
    public ?bool $visible = true;

    #[Assert\NotNull]
    #[Assert\Type("bool")]
    #[Serializer\SerializedName("trigger_on_destroy")]
    #[Serializer\Groups(array(SplGroups::READ, SplGroups::WRITE, SplGroups::LIST))]
    #[SPL\Field(
        name: "On destroy",
        desc: "Trigger Webhook on Destroy / Delete"
    )]
    public bool $triggerOnDestroy = true;

    #[Assert\Type("string")]
    #[Serializer\SerializedName("endpoint_url")]
    #[Serializer\Groups(array(SplGroups::READ, SplGroups::WRITE, SplGroups::LIST, SplGroups::REQUIRED))]
    #[SPL\Field(
        type: SplFields::URL,
        name: "Endpoint",
        desc: "Webhook Target Url"
    )]
    #[SPL\Flags(listed: true)]
    #[SPL\IsRequired]
    public ?string $endpoint_url = "";

    #[Assert\Type("string")]
    #[Serializer\SerializedName("object_class")]
    #[Serializer\Groups(array(SplGroups::READ, SplGroups::WRITE, SplGroups::LIST, SplGroups::REQUIRED))]
    #[SPL\Field(name: "Object Type", desc: "Target Object Class")]
    #[SPL\Flags(listed: true)]
    #[SPL\IsRequired]
    public ?string $object_class = null;
}
