<?php

declare(strict_types=1);

namespace Geocoder\Provider\FreeIPAPI\Tests;

use Psr\Http\Client\ClientInterface;
use Geocoder\Provider\FreeIPAPI\FreeIPAPI;
use Geocoder\IntegrationTest\ProviderIntegrationTest;

class IntegrationTest extends ProviderIntegrationTest
{
    protected bool $testAddress = false;

    protected bool $testReverse = false;

    protected bool $testIpv6 = true;

    protected function createProvider(ClientInterface $httpClient)
    {
        return new FreeIPAPI($httpClient);
    }

    protected function getCacheDir(): string
    {
        return __DIR__.'/.cached_responses';
    }

    protected function getApiKey(): string
    {
        return '';
    }
}
