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

namespace Splash\Connectors\ShippingBo\Models\Actions;

use Splash\OpenApi\ApiResponse;
use Splash\OpenApi\Dictionary\ActionOptions;
use Splash\OpenApi\Interfaces\Visitor\VisitorInterface;
use Splash\OpenApi\Models\Action\AbstractListAction;
use Symfony\Component\OptionsResolver\OptionsResolver;

/**
 * ShippingBo Products List Action
 *
 * ShippingBo lists packs apart from simple products: both lists are merged.
 * A forced total may be returned when listing without filter.
 */
class ProductListAction extends AbstractListAction
{
    /**
     * Option: Sandbox Mode, packs are not listed apart
     */
    public const IS_SANDBOX = "isSandBox";

    /**
     * Option: Forced Products Total, 0 to disable
     */
    public const FORCE_COUNTER = "forceCounter";

    /**
     * {@inheritDoc}
     */
    public function execute(VisitorInterface $visitor, ?string $filter = null, array $params = array()): ApiResponse
    {
        //====================================================================//
        // Execute Get Request
        $rawResponse = $this->executeRequest($visitor, $filter, $params);
        if (null === $rawResponse) {
            return $this->getErrorResponse($visitor);
        }
        //====================================================================//
        // Execute Get Request for Packs
        $rawPackResponse = array();
        if (!$this->getOption(self::IS_SANDBOX, false)) {
            $params['extraArgs']["is_pack"] = "true";
            $rawPackResponse = $this->executeRequest($visitor, $filter, $params) ?? array();
        }
        //====================================================================//
        // Extract Results
        $results = array_merge(
            $this->extractData($visitor, $rawResponse),
            $this->extractData($visitor, $rawPackResponse),
        );
        //====================================================================//
        // Compute Meta
        $meta = array(
            'current' => count($results),
            'total' => $this->extractTotal($results, $params)
        );
        //====================================================================//
        // Force Total Value
        $forceCounter = $this->getOption(self::FORCE_COUNTER, 0);
        if (empty($filter) && is_int($forceCounter) && ($forceCounter > 0)) {
            $meta['total'] = $forceCounter;
        }
        if (!$this->getOption(ActionOptions::RAW, false)) {
            $results["meta"] = $meta;
        }

        return new ApiResponse($visitor, true, $results, $meta);
    }

    /**
     * {@inheritDoc}
     */
    public function configureOptions(OptionsResolver $resolver): void
    {
        parent::configureOptions($resolver);
        $resolver->setDefaults(array(
            ActionOptions::FILTER_KEY => "search[user_ref__contains][]",
            ActionOptions::PAGE_KEY => null,
            ActionOptions::OFFSET_KEY => "offset",
            ActionOptions::MAX_KEY => "limit",
            self::IS_SANDBOX => false,
            self::FORCE_COUNTER => 0,
        ));
        $resolver->setAllowedTypes(self::IS_SANDBOX, 'bool');
        $resolver->setAllowedTypes(self::FORCE_COUNTER, 'int');
    }
}
