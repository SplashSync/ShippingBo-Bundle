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

namespace Splash\Connectors\ShippingBo\Form;

use Splash\Bundle\Form\Type\KeyValueType;
use Splash\Connectors\ShippingBo\Dictionary\AuthModes;
use Splash\Connectors\ShippingBo\Dictionary\ConfigKeys;
use Splash\Connectors\ShippingBo\Dictionary\ProductAdditionalFields;
use Splash\Connectors\ShippingBo\Dictionary\SupplierFilterModes;
use Splash\Connectors\ShippingBo\Services\Product\WarehouseSlotsManager;
use Splash\Security\Oauth2\Form\Oauth2ConfigurationForm;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\DateTimeType;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\Extension\Core\Type\TimezoneType;
use Symfony\Component\Form\Extension\Core\Type\UrlType;
use Symfony\Component\Form\FormBuilderInterface;
use Throwable;

/**
 * Base Form Type for ShippingBo Connectors Servers
 *
 * Authentication fields depend on the selected mode: Api User & Key, or the
 * Oauth2 Application fields. Like the Oauth2 ones, they switch on the next
 * render, once the mode is saved.
 *
 * @SuppressWarnings(CouplingBetweenObjects)
 */
abstract class AbstractShippingBoType extends Oauth2ConfigurationForm
{
    /**
     * Get Default Static Shipping Methods Choices
     *
     * @return string[]
     */
    public static function getStaticShippingMethodsChoices(): array
    {
        return array(
            "var.carriers.default" => "default",
            "var.carriers.rejected" => "REJECTED",
        );
    }

    /**
     * Add Authentication Fields to FormBuilder: Mode Selector, then Mode Fields
     *
     * @param FormBuilderInterface $builder
     * @param array                $options
     *
     * @return $this
     */
    public function addAuthenticationFields(FormBuilderInterface $builder, array $options): self
    {
        $builder
            //==============================================================================
            // ShippingBo Authentication Mode
            ->add(AuthModes::KEY, ChoiceType::class, array(
                'label' => AuthModes::toTransKey("label"),
                'help' => AuthModes::toTransKey("desc"),
                'required' => true,
                'empty_data' => AuthModes::DEFAULT,
                'choices' => AuthModes::getChoices(),
                'translation_domain' => "ShippingBoBundle",
            ))
        ;
        //==============================================================================
        // Oauth2 Mode => Application Mode & Private Application Fields
        /** @var null|array $data */
        $data = $builder->getData();
        if (AuthModes::isOauth2($data[AuthModes::KEY] ?? null)) {
            parent::buildForm($builder, $options);

            return $this;
        }

        //==============================================================================
        // Api User Mode => Api User & Key
        return $this
            ->addApiUserField($builder)
            ->addApiKeyField($builder)
        ;
    }

    /**
     * Add Ws Host Url Field to FormBuilder
     *
     * @param FormBuilderInterface $builder
     *
     * @return $this
     */
    public function addWsHostField(FormBuilderInterface $builder): self
    {
        $builder
            //==============================================================================
            // Optilog Api Host Url
            ->add(ConfigKeys::WS_HOST, UrlType::class, array(
                'label' => "var.apiurl.label",
                'help' => "var.apiurl.desc",
                'required' => true,
                'translation_domain' => "ShippingBoBundle",
            ))
        ;

        return $this;
    }

    /**
     * Add Api User Field to FormBuilder
     *
     * @param FormBuilderInterface $builder
     *
     * @return $this
     */
    public function addApiUserField(FormBuilderInterface $builder): self
    {
        $builder
            //==============================================================================
            // Optilog Api Key For Authentification
            ->add(ConfigKeys::API_USER, TextType::class, array(
                'label' => "var.apiuser.label",
                'help' => "var.apiuser.desc",
                'required' => true,
                'translation_domain' => "ShippingBoBundle",
            ))
        ;

        return $this;
    }

    /**
     * Add Api User Field to FormBuilder
     *
     * @param FormBuilderInterface $builder
     *
     * @return $this
     */
    public function addTimezoneField(FormBuilderInterface $builder): self
    {
        $builder
            //==============================================================================
            // Optilog Api Key For Authentification
            ->add(ConfigKeys::TIMEZONE, TimezoneType::class, array(
                'label' => "var.timezone.label",
                'help' => "var.timezone.desc",
                'placeholder' => "Europe/Paris",
                'required' => true,
                'translation_domain' => "ShippingBoBundle",
            ))
        ;

        return $this;
    }

    /**
     * Add Api Key Field to FormBuilder
     *
     * @param FormBuilderInterface $builder
     *
     * @return $this
     */
    public function addApiKeyField(FormBuilderInterface $builder): self
    {
        $builder
            //==============================================================================
            // Optilog Api Key For Authentification
            ->add(ConfigKeys::API_KEY, TextType::class, array(
                'label' => "var.apikey.label",
                'help' => "var.apikey.desc",
                'required' => true,
                'translation_domain' => "ShippingBoBundle",
            ))
        ;

        return $this;
    }

    /**
     * {@inheritdoc}
     *
     * ShippingBo also identifies a private Application by its App ID.
     */
    protected function addPrivateAppFields(FormBuilderInterface $builder): void
    {
        parent::addPrivateAppFields($builder);
        $builder->add(ConfigKeys::APP_ID, TextType::class, array(
            'label' => "var.appId.label",
            'help' => "var.appId.desc",
            'required' => true,
            'translation_domain' => "ShippingBoBundle",
        ));
    }

    /**
     * Add Order Min Created Date & Time Filter to FormBuilder
     *
     * @param FormBuilderInterface $builder
     *
     * @return $this
     */
    protected function addMinObjectCreateDateField(FormBuilderInterface $builder): self
    {
        $builder
            ->add(ConfigKeys::MIN_OBJECT_DATE, DateTimeType::class, array(
                'label' => "var.minObjectDate.label",
                'help' => "var.minObjectDate.desc",
                'widget' => 'single_text',
                'required' => false,
                'translation_domain' => "ShippingBoBundle",
            ))
        ;

        return $this;
    }

    /**
     * Add Origin Filters Field to FormBuilder
     *
     * @param FormBuilderInterface $builder
     *
     * @return $this
     */
    protected function addDefaultShippingMethodField(FormBuilderInterface $builder): self
    {
        $choices = array();
        /** @var array $data */
        $data = $builder->getData();
        foreach ($data["ShippingMethodsList"] ?? array() as $method) {
            $choices[$method["name"]] = $method["id"];
        }

        $builder
            ->add(ConfigKeys::DEFAULT_SHIPPING_METHOD, ChoiceType::class, array(
                'label' => "var.shipping.default.label",
                'help' => "var.shipping.default.desc",
                'required' => true,
                'choices' => $choices,
                'translation_domain' => "ShippingBoBundle",
            ))
        ;

        return $this;
    }

    /**
     * Add Shipping Methods Names Field to FormBuilder
     *
     * @param FormBuilderInterface $builder
     *
     * @return $this
     */
    protected function addShippingMethodsField(FormBuilderInterface $builder): self
    {
        try {
            /** @var array $data */
            $data = $builder->getData();
            $choices = $data[ConfigKeys::SHIPPING_METHOD_CHOICES] ?? array();
        } catch (Throwable $ex) {
            $choices = self::getStaticShippingMethodsChoices();
        }

        $builder
            ->add(ConfigKeys::SHIPPING_METHODS, KeyValueType::class, array(
                'label' => "var.carriers.label",
                'help' => "var.carriers.desc",
                'required' => false,
                'key_type' => TextType::class,
                'key_options' => array(
                    'label' => "Shipping Method Name",
                ),
                'value_type' => ChoiceType::class,
                'value_options' => array(
                    'label' => "Action",
                    'choices' => $choices,
                ),
                'translation_domain' => "ShippingBoBundle",
            ))
        ;

        return $this;
    }

    /**
     * Add Origin Filters Field to FormBuilder
     *
     * @param FormBuilderInterface $builder
     *
     * @return $this
     */
    protected function addOriginFilterField(FormBuilderInterface $builder): self
    {
        $choices = array(
            "var.origin.default" => "pass",
            "var.origin.rejected" => "REJECTED",
        );

        $builder
            ->add(ConfigKeys::ORDER_ORIGINS, KeyValueType::class, array(
                'label' => "var.origin.label",
                'help' => "var.origin.desc",
                'required' => false,
                'key_type' => TextType::class,
                'key_options' => array(
                    'label' => "Origin",
                ),
                'value_type' => ChoiceType::class,
                'value_options' => array(
                    'label' => "Action",
                    'choices' => $choices,
                ),
                'translation_domain' => "ShippingBoBundle",
            ))
        ;

        return $this;
    }

    /**
     * Add Write Warehouse Slots Field to FormBuilder
     *
     * @param FormBuilderInterface $builder
     *
     * @return $this
     */
    protected function addItemsCountersField(FormBuilderInterface $builder): self
    {
        $builder
            ->add(ConfigKeys::FORCE_PRODUCT_COUNT, IntegerType::class, array(
                'label' => "var.products.forcedCounter.label",
                'help' => "var.products.forcedCounter.desc",
                'required' => false,
                'translation_domain' => "ShippingBoBundle",
            ))
        ;

        return $this;
    }

    /**
     * Add Default Warehouse Slots Field to FormBuilder
     *
     * @param FormBuilderInterface $builder
     *
     * @return $this
     */
    protected function addDefaultWarehouseSlotsField(FormBuilderInterface $builder): self
    {
        /** @var array $config */
        $config = $builder->getData();
        $whSlots = $config[WarehouseSlotsManager::STORAGE] ?? array();
        if (!is_array($whSlots) || empty($whSlots)) {
            return $this;
        }

        $choices = self::getWarehouseSlotsChoices($whSlots);

        $builder
            ->add(WarehouseSlotsManager::DEFAULT, ChoiceType::class, array(
                'label' => "var.defaultSlot.label",
                'help' => "var.defaultSlot.desc",
                'required' => false,
                'choices' => $choices,
                'translation_domain' => "ShippingBoBundle",
            ))
        ;

        return $this;
    }

    /**
     * Add Write Warehouse Slots Field to FormBuilder
     *
     * @param FormBuilderInterface $builder
     *
     * @return $this
     */
    protected function addReadWriteWarehouseSlotsField(FormBuilderInterface $builder): self
    {
        /** @var array $config */
        $config = $builder->getData();
        $whSlots = $config[WarehouseSlotsManager::STORAGE] ?? array();
        if (!is_array($whSlots) || empty($whSlots)) {
            return $this;
        }

        $choices = self::getWarehouseSlotsChoices($whSlots);

        $builder
            ->add(WarehouseSlotsManager::READ, ChoiceType::class, array(
                'label' => "var.readSlots.label",
                'help' => "var.readSlots.desc",
                'required' => false,
                'multiple' => true,
                'choices' => $choices,
                'translation_domain' => "ShippingBoBundle",
            ))
            ->add(WarehouseSlotsManager::WRITE, ChoiceType::class, array(
                'label' => "var.writeSlots.label",
                'help' => "var.writeSlots.desc",
                'required' => false,
                'multiple' => true,
                'choices' => $choices,
                'translation_domain' => "ShippingBoBundle",
            ))
        ;

        return $this;
    }

    /**
     * Add Product Additional Fields Names to FormBuilder
     *
     * @param FormBuilderInterface $builder
     *
     * @return $this
     */
    protected function addProductAdditionalField(FormBuilderInterface $builder): self
    {
        $builder
            ->add(ProductAdditionalFields::KEY, KeyValueType::class, array(
                'label' => ProductAdditionalFields::toTransKey("label"),
                'help' => ProductAdditionalFields::toTransKey("desc"),
                'required' => false,
                'key_type' => TextType::class,
                'key_options' => array(
                    'label' => "Field Name",
                ),
                'value_type' => ChoiceType::class,
                'value_options' => array(
                    'label' => "Format",
                    'choices' => ProductAdditionalFields::getChoices(),
                ),
                'translation_domain' => "ShippingBoBundle",
            ))
        ;

        return $this;
    }

    /**
     * Add Product Supplier Filters Field to FormBuilder
     *
     * @param FormBuilderInterface $builder
     *
     * @return $this
     */
    protected function addProductSupplierFilterField(FormBuilderInterface $builder): self
    {
        $builder
            ->add(SupplierFilterModes::KEY, KeyValueType::class, array(
                'label' => SupplierFilterModes::toTransKey("label"),
                'help' => SupplierFilterModes::toTransKey("desc"),
                'required' => false,
                'key_type' => TextType::class,
                'key_options' => array(
                    'label' => "Supplier Name",
                ),
                'value_type' => ChoiceType::class,
                'value_options' => array(
                    'label' => "Action",
                    'choices' => SupplierFilterModes::getChoices(),
                ),
                'translation_domain' => "ShippingBoBundle",
            ))
        ;

        return $this;
    }

    /**
     * Build Warehouse Slots Choices from Stored Slots
     *
     * @return array<string, int|string>
     */
    private static function getWarehouseSlotsChoices(array $whSlots): array
    {
        $choices = array();
        foreach ($whSlots as $slotId => $whSlot) {
            if (is_array($whSlot) && is_scalar($whSlot["id"] ?? null) && is_scalar($whSlot["name"] ?? null)) {
                $choices[sprintf("[%s] %s", $whSlot["id"], $whSlot["name"])] = $slotId;
            }
        }

        return $choices;
    }
}
