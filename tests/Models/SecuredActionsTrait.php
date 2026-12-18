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

namespace Splash\Connectors\ShippingBo\Test\Models;

use PHPUnit\Framework\Assert;
use Sonata\UserBundle\Model\UserManagerInterface;
use Splash\Toolkit\Entity\User;
use Symfony\Bundle\FrameworkBundle\KernelBrowser;

/**
 * Play Connector Secured Actions as the Toolkit User
 */
trait SecuredActionsTrait
{
    /**
     * Host the Toolkit is reached on
     */
    public const HOST = "http://toolkit.shipping-bo.local";

    /**
     * Toolkit User playing the Secured Actions
     */
    public const USERNAME = "Toolkit";

    /**
     * Sonata User Manager Service, not aliased on its interface
     */
    public const USER_MANAGER = "sonata.user.manager.user";

    /**
     * Security Context of the Toolkit Firewall, where the logged-in user lives
     */
    public const FIREWALL_CONTEXT = "user";

    /**
     * Get a Kernel Browser logged in as the Toolkit User: Secured Actions need one
     */
    private function getAuthenticatedClient(): KernelBrowser
    {
        $client = self::getTestClient();
        $client->loginUser($this->getUser(), self::FIREWALL_CONTEXT);

        return $client;
    }

    /**
     * Get, or create, the Toolkit User
     */
    private function getUser(): User
    {
        $manager = self::getContainer()->get(self::USER_MANAGER);
        Assert::assertInstanceOf(UserManagerInterface::class, $manager);
        $user = $manager->findUserByUsername(self::USERNAME);
        if (!$user) {
            $user = $manager->create();
            Assert::assertInstanceOf(User::class, $user);
            $user->setUsername(self::USERNAME);
            $user->setEmail("toolkit@splashsync.com");
            $user->setPlainPassword("toolkit");
            $user->setEnabled(true);
            $user->setSuperAdmin(true);
            $manager->save($user);
        }
        Assert::assertInstanceOf(User::class, $user);

        return $user;
    }

    /**
     * Secured Action Url of a Connection
     */
    private static function getSecuredActionUrl(string $connectorName, string $webserviceId, string $action): string
    {
        return sprintf("%s/ws/%s/%s/secured/%s", self::HOST, $connectorName, $webserviceId, $action);
    }
}
