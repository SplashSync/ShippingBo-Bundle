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

namespace Splash\Connectors\ShippingBo\DependencyInjection;

use Splash\Connectors\ShippingBo\Oauth2\SandboxClient;
use Splash\Connectors\ShippingBo\Oauth2\ShippingBoClient;
use Symfony\Component\Config\FileLocator;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\DependencyInjection\Extension\PrependExtensionInterface;
use Symfony\Component\DependencyInjection\Loader;
use Symfony\Component\HttpKernel\DependencyInjection\Extension;

/**
 * Loads and manages bundle configuration
 */
class ShippingBoExtension extends Extension implements PrependExtensionInterface
{
    /**
     * {@inheritdoc}
     *
     * @SuppressWarnings(UnusedFormalParameter)
     */
    public function load(array $configs, ContainerBuilder $container): void
    {
        $loader = new Loader\YamlFileLoader($container, new FileLocator(__DIR__.'/../Resources/config'));
        $loader->load('services.yaml');
    }

    /**
     * {@inheritdoc}
     *
     * Declare ShippingBo Oauth2 Clients: credentials stay empty here, they
     * are injected at runtime from the connector Oauth2 application.
     */
    public function prepend(ContainerBuilder $container): void
    {
        $clients = array();
        $providers = array(
            ShippingBoClient::CODE => ShippingBoClient::class,
            SandboxClient::CODE => SandboxClient::class,
        );
        foreach ($providers as $code => $class) {
            $clients[$code] = array(
                "type" => "generic",
                "provider_class" => $class,
                "client_id" => '',
                "client_secret" => '',
                "redirect_route" => "splash_connector_action_master",
                "redirect_params" => array(
                    "connectorName" => "shippingbo",
                ),
            );
        }
        $container->prependExtensionConfig("knpu_oauth2_client", array("clients" => $clients));
    }
}
