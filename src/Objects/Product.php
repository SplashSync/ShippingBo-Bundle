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
use Splash\Connectors\ShippingBo\Models\Actions\ProductListAction;
use Splash\Connectors\ShippingBo\Models\Metadata;
use Splash\Core\Client\Splash;
use Splash\Core\Interfaces\Object\PrimaryKeysAwareInterface;
use Splash\OpenApi\Models\Objects\AbstractRestAndMetadataObject;

/**
 * ShippingBo Implementation of Products
 */
class Product extends AbstractRestAndMetadataObject implements PrimaryKeysAwareInterface
{
    //====================================================================//
    // ShippingBo Core Traits
    use Core\VisitorAwareTrait;

    //====================================================================//
    // Products Traits
    use Product\CRUDTrait;
    use Product\CoreTrait;
    use Product\PrimaryTrait;
    use Product\StockTrait;
    use Product\BarcodesTrait;
    use Product\AdditionalReferencesTrait;
    use Product\AdditionalFieldsTrait;
    use Product\WarehouseSlotsStockTrait;
    use Product\SupplierFilterTrait;

    //====================================================================//
    // Object Synchronization Recommended Configuration
    //====================================================================//

    /**
     * {@inheritdoc}
     */
    protected static bool $enablePullCreated = false;

    /**
     * {@inheritdoc}
     */
    protected static bool $enablePullDeleted = false;

    //====================================================================//
    // General Class Variables
    //====================================================================//

    /**
     * @var Metadata\Product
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
            $connector->getVisitor(Metadata\Product::class),
            $connector->getMetadataAdapter(),
            Metadata\Product::class
        );
        //====================================================================//
        //  Load Translation File
        Splash::translator()->load('local');
        //====================================================================//
        // Setup Api Visitor
        $isSandbox = $connector->isSandbox();
        $forceCounter = $connector->getParameter(ConfigKeys::FORCE_PRODUCT_COUNT, 0);
        $this->getVisitor()->setListAction(
            ProductListAction::class,
            array(
                "pageKey" => $isSandbox ? "offset" : null,
                "offsetKey" => $isSandbox ? null : "offset",
                ProductListAction::IS_SANDBOX => $isSandbox,
                ProductListAction::FORCE_COUNTER => is_numeric($forceCounter) ? (int) $forceCounter : 0,
            )
        );
    }
}
