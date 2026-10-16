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
 * ShippingBo Update Hooks, only Visible in Debug Mode
 */
class Webhook extends AbstractRestAndMetadataObject
{
    //====================================================================//
    // ShippingBo Core Traits
    use Core\VisitorAwareTrait;

    //====================================================================//
    // General Class Variables
    //====================================================================//

    /**
     * @var Metadata\Webhook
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
            $connector->getVisitor(Metadata\Webhook::class),
            $connector->getMetadataAdapter(),
            Metadata\Webhook::class
        );
        //====================================================================//
        // Setup Api Visitor
        $isSandbox = $connector->isSandbox();
        $this->getVisitor()->setTimezone("UTC");
        $this->getVisitor()->setListAction(
            Json\ListAction::class,
            array(
                "filterKey" => null,
                "pageKey" => $isSandbox ? "offset" : null,
                "offsetKey" => $isSandbox ? null : "offset",
            )
        );
    }

    /**
     * {@inheritdoc}
     */
    public static function isDisabled(): bool
    {
        return !Splash::isDebugMode();
    }
}
