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

namespace Splash\Connectors\ShippingBo\Objects\Core;

use Splash\OpenApi\Models\Visitor\AbstractRestVisitor;
use Webmozart\Assert\Assert;

/**
 * Typed Access to ShippingBo Objects Api Visitor
 */
trait VisitorAwareTrait
{
    /**
     * Get Object Api Visitor
     */
    public function getVisitor(): AbstractRestVisitor
    {
        Assert::isInstanceOf($this->visitor, AbstractRestVisitor::class);

        return $this->visitor;
    }

    /**
     * Get Api Uri of an Object of this Type
     */
    protected function getItemUri(string $objectId): string
    {
        return $this->getVisitor()
            ->getRestAdapter()
            ->getResourceNameResolver()
            ->resolveItemUri($this->getVisitor()->getModel(), $objectId)
        ;
    }
}
