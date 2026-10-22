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

namespace Splash\Connectors\ShippingBo\Test\Controller;

use PHPUnit\Framework\Assert;
use Splash\Bundle\Phpunit\ConnectorTestCase;
use Splash\Connectors\ShippingBo\Dictionary\AuthModes;
use Splash\Connectors\ShippingBo\Dictionary\ConfigKeys;
use Splash\Connectors\ShippingBo\Form\EditFormType;
use Splash\Security\Oauth2\Dictionary\Oauth2AppModes;
use Splash\Security\Oauth2\Dictionary\Oauth2Parameters;
use Symfony\Component\Form\FormFactoryInterface;
use Symfony\Component\Form\FormInterface;

/**
 * Test of ShippingBo Configuration Form, for each Authentication Mode
 */
class S04AuthModesFormTest extends ConnectorTestCase
{
    /**
     * Configuration Form shows the Fields of the Selected Authentication Mode
     */
    public function testConfigurationForms(): void
    {
        //====================================================================//
        // No Mode => Api User & Key
        $form = $this->createForm(array());
        Assert::assertTrue($form->has(AuthModes::KEY));
        Assert::assertSame(AuthModes::KEY, array_key_first($form->all()), "Mode is not the first field");
        Assert::assertTrue($form->has(ConfigKeys::API_USER));
        Assert::assertTrue($form->has(ConfigKeys::API_KEY));
        Assert::assertFalse($form->has(Oauth2Parameters::APP_MODE));
        //====================================================================//
        // Oauth2 Mode => Application Mode only, Shared by default
        $form = $this->createForm(array(AuthModes::KEY => AuthModes::OAUTH2));
        Assert::assertFalse($form->has(ConfigKeys::API_USER));
        Assert::assertFalse($form->has(ConfigKeys::API_KEY));
        Assert::assertTrue($form->has(Oauth2Parameters::APP_MODE));
        Assert::assertFalse($form->has(Oauth2Parameters::CLIENT_ID));
        //====================================================================//
        // Oauth2 Private Mode => Private Application Credentials & ID
        $form = $this->createForm(array(
            AuthModes::KEY => AuthModes::OAUTH2,
            Oauth2Parameters::APP_MODE => Oauth2AppModes::PRIVATE,
        ));
        Assert::assertTrue($form->has(Oauth2Parameters::CLIENT_ID));
        Assert::assertTrue($form->has(Oauth2Parameters::CLIENT_SECRET));
        Assert::assertTrue($form->has(ConfigKeys::APP_ID));
    }

    //====================================================================//
    // PRIVATE METHODS
    //====================================================================//

    /**
     * Build the Connector Edit Form, from a Connector Configuration
     */
    private function createForm(array $data): FormInterface
    {
        $factory = self::getContainer()->get("form.factory");
        Assert::assertInstanceOf(FormFactoryInterface::class, $factory);

        return $factory->create(EditFormType::class, $data);
    }
}
