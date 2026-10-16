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

namespace Splash\Connectors\ShippingBo\Hydrator;

use Splash\OpenApi\Hydrators\SymfonyHydrator;

/**
 * ShippingBo Api Objects Hydrator
 *
 * On top of the Symfony Hydrator:
 * - extra data can be merged into the next extracted object (initial order totals);
 * - null values & empty arrays are never sent to the Api.
 */
class Hydrator extends SymfonyHydrator
{
    /**
     * Additional Data merged into the Next Extract
     *
     * @var array<string, mixed>
     */
    private array $extractExtras = array();

    /**
     * @inheritDoc
     */
    public function extract(object $object): array
    {
        return $this->withExtras(parent::extract($object));
    }

    /**
     * @inheritDoc
     */
    public function extractRequired(object $object): array
    {
        return $this->withExtras(parent::extractRequired($object));
    }

    /**
     * Add Data to the Next Extracted Object
     *
     * @param array<string, mixed> $extraData
     */
    public function setExtractExtra(array $extraData): void
    {
        $this->extractExtras = $extraData;
    }

    /**
     * Merge & Consume Extra Data, then Remove Empty Values
     */
    private function withExtras(array $data): array
    {
        $data = array_merge($data, $this->extractExtras);
        $this->extractExtras = array();

        return array_filter($data, static function (mixed $value): bool {
            return !is_null($value) && !(is_array($value) && empty($value));
        });
    }
}
