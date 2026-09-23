<?php

declare(strict_types=1);

/*
 * This file is part of the Geocoder package.
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 *
 * @license    MIT License
 */

namespace Geocoder\Provider\FreeIPAPI;

use Geocoder\Collection;
use Geocoder\Model\Address;
use Geocoder\Provider\Provider;
use Geocoder\Query\GeocodeQuery;
use Geocoder\Query\ReverseQuery;
use Geocoder\Model\AddressCollection;
use Geocoder\Exception\UnsupportedOperation;
use Geocoder\Http\Provider\AbstractHttpProvider;

final class FreeIPAPI extends AbstractHttpProvider implements Provider
{
    /**
     * @var string
     */
    public const ENDPOINT_URL = 'https://free.freeipapi.com/api/v1/json/%s';

    public function geocodeQuery(GeocodeQuery $query): Collection
    {
        $address = $query->getText();

        if (! filter_var($address, FILTER_VALIDATE_IP)) {
            throw new UnsupportedOperation('The FreeIPAPI provider does not support street addresses, only IP addresses.');
        }

        if (in_array($address, ['127.0.0.1', '::1'], true)) {
            return new AddressCollection([$this->getLocationForLocalhost()]);
        }

        return $this->executeQuery(sprintf(self::ENDPOINT_URL, $address));
    }

    public function reverseQuery(ReverseQuery $query): Collection
    {
        throw new UnsupportedOperation('The FreeIPAPI provider is not able to do reverse geocoding.');
    }

    public function getName(): string
    {
        return 'freeipapi';
    }

    private function executeQuery(string $url): AddressCollection
    {
        $content = $this->getUrlContents($url);
        $data = json_decode($content, true);

        if (empty($data) || ! isset($data['latitude']) || '' === $data['latitude']) {
            return new AddressCollection([]);
        }

        return new AddressCollection([
                                         Address::createFromArray([
                                                                      'providedBy'  => $this->getName(),
                                                                      'latitude'    => $data['latitude'] ?? null,
                                                                      'longitude'   => $data['longitude'] ?? null,
                                                                      'postalCode'  => $data['zipCode'] ?? null,
                                                                      'locality'    => $data['cityName'] ?? null,
                                                                      'adminLevels' => isset($data['regionName']) ? [
                                                                          [
                                                                              'name'  => $data['regionName'],
                                                                              'level' => 1,
                                                                          ],
                                                                      ] : [],
                                                                      'country'     => $data['countryName'] ?? null,
                                                                      'countryCode' => $data['countryCode'] ?? null,
                                                                      'timezone'    => $data['timeZones'][0] ?? null,
                                                                  ]),
                                     ]);
    }
}
