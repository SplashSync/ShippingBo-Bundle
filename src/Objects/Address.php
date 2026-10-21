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
use Splash\Connectors\ShippingBo\Models\Metadata;
use Splash\Core\Client\Splash;
use Splash\OpenApi\Action\Json;
use Splash\OpenApi\Models\Objects\AbstractRestAndMetadataObject;

/**
 * ShippingBo Implementation of Customers Addresses
 */
class Address extends AbstractRestAndMetadataObject
{
    //====================================================================//
    // ShippingBo Core Traits
    use Core\VisitorAwareTrait;

    //====================================================================//
    // General Class Variables
    //====================================================================//

    /**
     * @var Metadata\Address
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
            $connector->getVisitor(Metadata\Address::class),
            $connector->getMetadataAdapter(),
            Metadata\Address::class
        );
        //====================================================================//
        //  Load Translation File
        Splash::translator()->load('local');
        //====================================================================//
        // Setup Api Visitor
        $this->getVisitor()->setListAction(
            Json\ListAction::class,
            array(
                "filterKey" => "search[id][]",
                "pageKey" => null,
                "offsetKey" => "offset"
            )
        );
    }

    /**
     * {@inheritdoc}
     */
    public function description(): array
    {
        //====================================================================//
        // Production Configuration
        if (!$this->connector->isSandbox()) {
            self::$allowPushDeleted = false;
        }
        //====================================================================//
        // Default Configuration
        self::$enablePullCreated = false;
        self::$enablePullDeleted = false;
        self::$enablePushDeleted = false;

        return parent::description();
    }
}
