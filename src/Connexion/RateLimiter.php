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

namespace Splash\Connectors\ShippingBo\Connexion;

use Httpful\Response;
use Splash\Core\Client\Splash;
use Splash\OpenApi\Interfaces\RateLimiterInterface;
use Symfony\Component\HttpFoundation\Response as SfResponse;

/**
 * ShippingBo Api Rate Limiter
 *
 * ShippingBo answers 429 Too Many Requests when the account quota is reached.
 * The request is then retried after the delay given by the Retry-After header,
 * a bounded number of times: the connexion retry loop has no limit of its own.
 */
class RateLimiter implements RateLimiterInterface
{
    /**
     * Maximum number of retries for a single request
     */
    public const MAX_RETRIES = 3;

    /**
     * Maximum delay between two retries, in seconds
     */
    public const MAX_DELAY = 10;

    /**
     * Retries already done for the current request
     */
    private int $retries = 0;

    /**
     * {@inheritDoc}
     */
    public function waitIfNeeded(): void
    {
    }

    /**
     * {@inheritDoc}
     */
    public function updateFromResponse(Response $response): bool
    {
        //====================================================================//
        // Not Throttled => Reset Counter
        if (SfResponse::HTTP_TOO_MANY_REQUESTS != $response->code) {
            $this->retries = 0;

            return false;
        }
        //====================================================================//
        // Too Many Retries => Give Up, the Error Parser will report it
        if ($this->retries >= self::MAX_RETRIES) {
            $this->retries = 0;

            return false;
        }
        $this->retries++;
        //====================================================================//
        // Wait for the Delay Requested by ShippingBo
        $delay = $this->getRetryDelay($response);
        Splash::log()->war(sprintf("ShippingBo Api rate limit reached, retry in %d seconds", $delay));
        sleep($delay);

        return true;
    }

    /**
     * Get Delay before Next Retry, from Retry-After Header
     */
    private function getRetryDelay(Response $response): int
    {
        $retryAfter = $response->headers["Retry-After"] ?? null;
        $delay = is_numeric($retryAfter) ? (int) $retryAfter : 1;

        return max(1, min(self::MAX_DELAY, $delay));
    }
}
