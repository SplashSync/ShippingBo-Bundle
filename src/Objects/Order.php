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

namespace Splash\Connectors\ShippingBo\Objects;

use Exception;
use Splash\Connectors\ShippingBo\Connector\ShippingBoConnector;
use Splash\Connectors\ShippingBo\Dictionary\ConfigKeys;
use Splash\Connectors\ShippingBo\Models\Metadata;
use Splash\Core\Client\Splash;
use Splash\OpenApi\Action\Json;
use Splash\OpenApi\Models\Objects\AbstractRestAndMetadataObject;

/**
 * ShippingBo Implementation of Customers Orders
 */
class Order extends AbstractRestAndMetadataObject
{
    //====================================================================//
    // ShippingBo Core Traits
    use Core\VisitorAwareTrait;
    use Core\DatesFilterTrait;

    //====================================================================//
    // ShippingBo Order Traits
    use Order\CRUDTrait;
    use Order\CoreTrait;
    use Order\RejectedTrait;
    use Order\DeliveryServiceTrait;
    use Order\OriginFilterTrait;
    use Order\StatusTrait;
    use Order\StatusForcedTrait;
    use Order\TrackingTrait;

    //====================================================================//
    // General Class Variables
    //====================================================================//

    /**
     * @var Metadata\Order
     */
    protected object $object;

    /**
     * Class Constructor
     *
     * @throws Exception
     */
    public function __construct(
        protected ShippingBoConnector $connector
    ) {
        parent::__construct(
            $connector->getVisitor(Metadata\Order::class),
            $connector->getMetadataAdapter(),
            Metadata\Order::class
        );
        //====================================================================//
        //  Load Translation File
        Splash::translator()->load('local');
        //====================================================================//
        // Setup Api Visitor
        $isSandbox = $connector->isSandbox();
        $this->getVisitor()->setListAction(
            Json\ListAction::class,
            array(
                "filterKey" => "search[origin_ref__contains][]",
                "pageKey" => $isSandbox ? "offset" : null,
                "offsetKey" => $isSandbox ? null : "offset",
            )
        );
        //====================================================================//
        // Force Dates Timezone
        $timezone = $connector->getParameter(ConfigKeys::TIMEZONE, "Europe/Paris");
        $this->getVisitor()->setTimezone(is_string($timezone) ? $timezone : "Europe/Paris");
    }

    /**
     * {@inheritdoc}
     */
    public function description(): array
    {
        //====================================================================//
        // Default Configuration
        self::$enablePullCreated = false;
        self::$enablePullDeleted = false;
        self::$enablePushDeleted = false;
        //====================================================================//
        // Production Configuration
        if (!$this->connector->isSandbox()) {
            self::$allowPushDeleted = false;
        }

        return parent::description();
    }

    /**
     * {@inheritdoc}
     */
    public function objectsList(?string $filter = null, array $params = array()): array
    {
        //====================================================================//
        // Latest Orders First
        $params = array_merge_recursive(
            array("extraArgs" => array('sort[id]' => 'desc')),
            $params,
        );

        return $this->coreObjectsList($filter, $params);
    }
}
