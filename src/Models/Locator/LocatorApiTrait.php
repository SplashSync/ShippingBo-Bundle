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

namespace Splash\Connectors\ShippingBo\Models\Locator;

use Splash\Connectors\ShippingBo\Services\WebhooksManager;
use Symfony\Contracts\Service\Attribute\SubscribedService;

/**
 * ShippingBo Locator Access for Api Wide Services
 */
trait LocatorApiTrait
{
    /**
     * Get ShippingBo Webhooks Manager — setup of the account update hooks.
     */
    #[SubscribedService(WebhooksManager::class)]
    public function getWebhooksManager(): WebhooksManager
    {
        return $this->get(WebhooksManager::class);
    }
}
