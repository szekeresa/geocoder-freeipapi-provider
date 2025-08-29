# FreeIPAPI Geocoder provider

This is the FreeIPAPI provider from the PHP Geocoder.

### Install

```bash
composer require szekeresa/geocoder-freeipapi-provider
```

### Usage

```php
$httpClient = new \Http\Discovery\Psr18Client();

$provider = new Geocoder\Provider\FreeIPAPI\FreeIPAPI($httpClient);
```

### Contribute

Contributions are very welcome! Send a pull request to the [main repository](https://github.com/geocoder-php/Geocoder) or
report any issues you find on the [issue tracker](https://github.com/geocoder-php/Geocoder/issues).
