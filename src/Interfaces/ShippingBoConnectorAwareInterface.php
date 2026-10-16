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

namespace Splash\Connectors\ShippingBo\Interfaces;

use Splash\Connectors\ShippingBo\Connector\ShippingBoConnector;

/**
 * Any service that can be configured with the current ShippingBo connector.
 *
 * Implemented by services using ShippingBoConnectorAwareTrait, so that the
 * Locator configures them on the fly when they are fetched.
 */
interface ShippingBoConnectorAwareInterface
{
    /**
     * Configure with Current Connector
     */
    public function configure(ShippingBoConnector $connector): static;
}
