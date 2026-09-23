<?php

declare(strict_types=1);

namespace Geocoder\Provider\FreeIPAPI\Tests;

use Geocoder\Location;
use Geocoder\Query\GeocodeQuery;
use Geocoder\Query\ReverseQuery;
use Geocoder\IntegrationTest\BaseTestCase;
use Geocoder\Provider\FreeIPAPI\FreeIPAPI;

class FreeIPAPITest extends BaseTestCase
{
    protected function getCacheDir(): string
    {
        return __DIR__.'/.cached_responses';
    }

    public function testGetName(): void
    {
        $provider = new FreeIPAPI($this->getMockedHttpClient());
        $this->assertEquals('freeipapi', $provider->getName());
    }

    public function testGeocodeWithRandomString(): void
    {
        $this->expectException(\Geocoder\Exception\UnsupportedOperation::class);
        $this->expectExceptionMessage('The FreeIPAPI provider does not support street addresses, only IP addresses.');

        $provider = new FreeIPAPI($this->getMockedHttpClient());
        $provider->geocodeQuery(GeocodeQuery::create('foobar'));
    }

    public function testGeocodeWithAddress(): void
    {
        $this->expectException(\Geocoder\Exception\UnsupportedOperation::class);
        $this->expectExceptionMessage('The FreeIPAPI provider does not support street addresses, only IP addresses.');

        $provider = new FreeIPAPI($this->getMockedHttpClient());
        $provider->geocodeQuery(GeocodeQuery::create('10 avenue Gambetta, Paris, France'));
    }

    /** @dataProvider provideLocalhostIps */
    public function testGeocodeWithLocalhost(string $localhostIp): void
    {
        $provider = new FreeIPAPI($this->getMockedHttpClient());
        $results = $provider->geocodeQuery(GeocodeQuery::create($localhostIp));

        $this->assertInstanceOf(\Geocoder\Model\AddressCollection::class, $results);
        $this->assertCount(1, $results);

        /** @var Location $result */
        $result = $results->first();
        $this->assertInstanceOf(\Geocoder\Model\Address::class, $result);
        $this->assertNull($result->getCoordinates());

        $this->assertNull($result->getPostalCode());
        $this->assertNull($result->getTimezone());
        $this->assertEmpty($result->getAdminLevels());

        $this->assertEquals('localhost', $result->getLocality());
        $this->assertEquals('localhost', $result->getCountry()->getName());
    }

    /**
     * @return iterable<string[]>
     */
    public function provideLocalhostIps(): iterable
    {
        yield ['127.0.0.1'];
        yield ['::1'];
    }

    public function testGeocodeWithRealIPv4GetsNullContent(): void
    {
        $this->expectException(\Geocoder\Exception\InvalidServerResponse::class);

        $provider = new FreeIPAPI($this->getMockedHttpClient());
        $provider->geocodeQuery(GeocodeQuery::create('74.125.45.100'));
    }

    public function testGeocodeWithRealIPv4(): void
    {
        $provider = new FreeIPAPI($this->getHttpClient());
        $results = $provider->geocodeQuery(GeocodeQuery::create('74.125.45.100'));

        $this->assertInstanceOf(\Geocoder\Model\AddressCollection::class, $results);
        $this->assertCount(1, $results);

        /** @var Location $result */
        $result = $results->first();
        $this->assertInstanceOf(\Geocoder\Model\Address::class, $result);
        $this->assertEqualsWithDelta(36.154, $result->getCoordinates()->getLatitude(), 0.001);
        $this->assertEqualsWithDelta(-95.9928, $result->getCoordinates()->getLongitude(), 0.001);
        //$this->assertEquals(94043, $result->getPostalCode());
        $this->assertEquals('Tulsa', $result->getLocality());
        $this->assertCount(1, $result->getAdminLevels());
        $this->assertEquals('Oklahoma', $result->getAdminLevels()->get(1)->getName());
        $this->assertEquals('United States', $result->getCountry()->getName());
        $this->assertEquals('US', $result->getCountry()->getCode());
        $this->assertEquals('America/Adak', $result->getTimezone());
    }

    public function testGeocodeWithRealIPv6(): void
    {
        $provider = new FreeIPAPI($this->getHttpClient());
        $results = $provider->geocodeQuery(GeocodeQuery::create('2601:9:7680:363:75df:f491:6f85:352f'));

        $this->assertInstanceOf(\Geocoder\Model\AddressCollection::class, $results);
        $this->assertCount(1, $results);

        /** @var Location $result */
        $result = $results->first();
        $this->assertInstanceOf(\Geocoder\Model\Address::class, $result);
        $this->assertEqualsWithDelta(41.9173, $result->getCoordinates()->getLatitude(), 0.001);
        $this->assertEqualsWithDelta(-87.8956, $result->getCoordinates()->getLongitude(), 0.001);
        // $this->assertEquals('94199', $result->getPostalCode());
        $this->assertEquals('Northlake', $result->getLocality());
        $this->assertEquals('United States', $result->getCountry()->getName());
        $this->assertEquals('US', $result->getCountry()->getCode());
        $this->assertEquals('America/Adak', $result->getTimezone());
    }

    public function testReverse(): void
    {
        $this->expectException(\Geocoder\Exception\UnsupportedOperation::class);
        $this->expectExceptionMessage('The FreeIPAPI provider is not able to do reverse geocoding.');

        $provider = new FreeIPAPI($this->getMockedHttpClient());
        $provider->reverseQuery(ReverseQuery::fromCoordinates(0, 0));
    }
}
