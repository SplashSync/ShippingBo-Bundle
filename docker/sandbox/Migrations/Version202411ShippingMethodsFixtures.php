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

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Populate Default Shipping Methods
 *
 * Written as plain SQL: ContainerAwareInterface, which the previous version
 * used to reach the entity manager, was removed in Symfony 7.
 */
final class Version202411ShippingMethodsFixtures extends AbstractMigration
{
    /**
     * Default Shipping Methods, by Carrier ID
     *
     * @var array<int, string>
     */
    private const SHIPPING_METHODS = array(
        1 => "Collissimo",
        2 => "GLS",
        3 => "Chronopost",
    );

    /**
     * {@inheritDoc}
     */
    public function getDescription(): string
    {
        return 'ShippingBo Sandbox: Populate Shipping Methods';
    }

    /**
     * {@inheritDoc}
     *
     * @SuppressWarnings(UnusedFormalParameter)
     * @SuppressWarnings(ShortMethodName)
     */
    public function up(Schema $schema): void
    {
        foreach (self::SHIPPING_METHODS as $carrierId => $name) {
            $this->addSql(
                "INSERT INTO shipping_methods (name, carrier_id, created_at, updated_at)"
                ." VALUES (:name, :carrierId, CURRENT_TIMESTAMP, CURRENT_TIMESTAMP)",
                array("name" => $name, "carrierId" => $carrierId)
            );
        }
    }

    /**
     * {@inheritDoc}
     *
     * @SuppressWarnings(UnusedFormalParameter)
     */
    public function down(Schema $schema): void
    {
        $this->addSql("DELETE FROM shipping_methods");
    }
}
