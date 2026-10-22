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

namespace Splash\Connectors\ShippingBo\Connector;

use Psr\Log\LoggerInterface;
use Splash\Bundle\Interfaces\ConnectorInterface;
use Splash\Bundle\Interfaces\Connectors\PrimaryKeysInterface;
use Splash\Bundle\Interfaces\Connectors\TrackingInterface;
use Splash\Bundle\Models\AbstractConnector;
use Splash\Bundle\Models\Connectors\GenericObjectMapperTrait;
use Splash\Bundle\Models\Connectors\GenericObjectPrimaryMapperTrait;
use Splash\Bundle\Models\Connectors\GenericWidgetMapperTrait;
use Splash\Connectors\ShippingBo\Dictionary\ConfigKeys;
use Splash\Connectors\ShippingBo\Hydrator\Hydrator;
use Splash\Connectors\ShippingBo\Models\Connector;
use Splash\Connectors\ShippingBo\Objects;
use Splash\Connectors\ShippingBo\Services\ShippingBoLocator;
use Splash\Connectors\ShippingBo\Widgets;
use Splash\Metadata\Services\MetadataAdapter;
use Splash\OpenApi\Models\Connector\RestAdapterAwareTrait;
use Splash\Security\Oauth2\Interfaces\Oauth2AwareInterface;
use Symfony\Component\DependencyInjection\Attribute\AutoconfigureTag;
use Symfony\Component\EventDispatcher\EventDispatcherInterface;

/**
 * ShippingBo REST API Connector for Splash
 *
 * Each part of the connector lives in its own trait:
 * - Connector\ProfileTrait:        profile, templates, forms & actions
 * - Connector\Oauth2Trait:         Oauth2 authentication, when selected
 * - Connector\AdminTrait:          ping, connect, self-test & information
 * - Connector\ConnexionTrait:      Api connexion, hydrator, visitors & services
 * - Connector\ApiCatalogTrait:     remote lists fetched on connect
 * - Connector\FilesTrait:          raw files delivery
 *
 * @SuppressWarnings(CouplingBetweenObjects)
 */
#[AutoconfigureTag(ConnectorInterface::TAG)]
class ShippingBoConnector extends AbstractConnector implements
    TrackingInterface,
    PrimaryKeysInterface,
    Oauth2AwareInterface
{
    use GenericObjectMapperTrait;
    use GenericObjectPrimaryMapperTrait;
    use GenericWidgetMapperTrait;
    use RestAdapterAwareTrait;
    use Connector\ProfileTrait;
    use Connector\AdminTrait;
    use Connector\ConnexionTrait;
    use Connector\ApiCatalogTrait;
    use Connector\FilesTrait;

    /**
     * Objects Type Class Map
     *
     * @var array<string, class-string>
     */
    protected static array $objectsMap = array(
        "Order" => Objects\Order::class,
        "Product" => Objects\Product::class,
        "Address" => Objects\Address::class,
        "SupplierOrder" => Objects\SupplierOrder::class,
        "Webhook" => Objects\Webhook::class,
    );

    /**
     * Widgets Type Class Map
     *
     * @var array<string, class-string>
     */
    protected static array $widgetsMap = array(
        "SelfTest" => Widgets\SelfTest::class,
    );

    /**
     * Connector Constructor
     */
    public function __construct(
        protected readonly MetadataAdapter $metadataAdapter,
        protected readonly ShippingBoLocator $locator,
        private readonly Hydrator $hydrator,
        EventDispatcherInterface $eventDispatcher,
        LoggerInterface $logger
    ) {
        parent::__construct($eventDispatcher, $logger);
    }

    /**
     * Check if Connector use Sandbox Mode
     */
    public function isSandbox(): bool
    {
        return (bool) $this->getParameter(ConfigKeys::IS_SANDBOX, false);
    }
}
