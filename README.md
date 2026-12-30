# laravel-url-shortener

Powerful URL shortening tools in Laravel

<p align="center">
    <a href="https://packagist.org/packages/wangta69/laravel-url-shortener"><img src="https://poser.pugx.org/wangta69/laravel-url-shortener/downloads"></a>
    <a href="https://packagist.org/packages/wangta69/laravel-url-shortener"><img src="https://poser.pugx.org/wangta69/laravel-url-shortener/version"></a>
    <a href="https://packagist.org/packages/wangta69/laravel-url-shortener"><img src="https://poser.pugx.org/wangta69/laravel-url-shortener/license"></a>
</p>

- [laravel-url-shortener](#laravel-url-shortener)
    - [Installation](#installation)
        - [Requirements](#requirements)
        - [Configuration](#configuration)
    - [Usage](#usage)
        - [Changing the driver](#changing-the-driver)
        - [Adding your own drivers](#adding-your-own-drivers)
    - [Available drivers](#available-drivers)
        - [Bit.ly](#bitly)
        - [Firebase Dynamic Links](#firebase-dynamic-links)
        - [Is.gd / V.gd](#isgd--vgd)
        - [Ouo.io](#ouoio)
        - [Polr](#polr)
        - [Shorte.st](#shortest)
        - [TinyURL](#tinyurl)
    - [Changelog](#changelog)
    - [Security](#security)
    - [Contributing](#contributing)
    - [Credits](#credits)
    - [License](#license)

## Installation

You can install this package via Composer:

```bash
composer require wangta69/laravel-url-shortener
```

### Requirements

This package has the following requirements:

- PHP 8.2 or higher (PHP 8.3+ for Laravel 13)
- Laravel 11.0, 12.0, or 13.0

### Configuration

Package discovery will automatically register `Pondol\UrlShortener\UrlShortenerServiceProvider`.

Optionally, publish the configuration file with:

```bash
php artisan vendor:publish --tag=url-shortener-config
```

## Usage

The shortener can be retrieved from the container in two ways:

```php
$shortener = app('url.shortener');
// or...
$shortener = url()->shortener();
```

Once you have an instance of the shortener, you can shorten your URLs:

```php
// This will return your shortened URL as a string
$shortener->shorten('https://example.com');

// This will return a promise which will resolve to your shortened URL
$shortener->shortenAsync('https://example.com');

// You can also call shortening from Laravel's url component directly
url()->shorten('https://example.com');

// or...
app('url')->shorten('https://example.com');

// or even...
app('url.shortener')->shorten('https://example.com');
```

This package relies on Guzzle's promise library for its asynchronous shortening, read their
[documentation](https://github.com/guzzle/promises) for more information.

You can also use dependency injection to inject the shortener into a method:

```php
use Pondol\UrlShortener\Contracts\Factory as UrlShortenerFactory;
// or use Pondol\UrlShortener\UrlShortenerManager;

class MyController extends Controller
{
    public function myFunction(UrlShortenerFactory $shortener)
    {
        return $shortener->shorten('https://example.com');
    }
}
```

The shortener exposes the following methods:

| Method         | Description                          |
| -------------- | ------------------------------------ |
| `shorten`      | Shorten the given URL                |
| `shortenAsync` | Shorten the given URL asynchronously |
| `driver`       | Retrieve a driver (e.g. `tiny_url`)  |
| `extend`       | Register your own driver             |

### Changing the driver

You can change the default driver by setting `URL_SHORTENER_DRIVER={driver}` in your `.env` file or publishing the
config file and changing it directly.

### Adding your own drivers

You can add your own drivers for this package in a service provider's `boot()` method:

```php
use Pondol\UrlShortener\UrlShortenerManager;

public function boot(UrlShortenerManager $shorteners): void
{
    $shorteners->extend('my_driver', function ($app, $config) {
        // Return your driver instance here
    });
}
```

Once you have registered your driver you can call it like any other driver.

## Available drivers

Below is a list of available drivers along with their individual specs:

| Service                                           | Driver name | Analytics | Monetization | Status                           |
| ------------------------------------------------- | ----------- | --------- | ------------ | -------------------------------- |
| [Bit.ly](#bitly)                                  | `bit_ly`    | yes       | no           | Active                           |
| [Firebase Dynamic Links](#firebase-dynamic-links) | `firebase`  | yes       | no           | Deprecated (Sunsetting Jan 2027) |
| [Is.gd](#isgd--vgd)                               | `is_gd`     | yes       | no           | Active                           |
| [Ouo.io](#ouoio)                                  | `ouo_io`    | yes       | yes          | Active                           |
| [Polr](#polr)                                     | `polr`      | yes       | no           | Active                           |
| [Shorte.st](#shortest)                            | `shorte_st` | yes       | yes          | Discontinued                     |
| [TinyURL](#tinyurl)                               | `tiny_url`  | no        | no           | Active                           |
| [V.gd](#isgd--vgd)                                | `is_gd`     | yes       | no           | Active                           |

### Bit.ly

[website](https://bit.ly)

This driver runs on Bit.ly's API v4 and requires an access token. If you have a paid Bit.ly account you can also set a custom domain.

| Variable                  | Description           |
| ------------------------- | --------------------- |
| `URL_SHORTENER_API_TOKEN` | Your Bit.ly API token |
| `URL_SHORTENER_PREFIX`    | Your short URL domain |

### Firebase Dynamic Links

[website](https://firebase.google.com/)

> **Notice:** Firebase Dynamic Links is deprecated by Google and scheduled to be completely shut down on January 11, 2027.

| Variable                  | Description                        | Default       |
| ------------------------- | ---------------------------------- | ------------- |
| `URL_SHORTENER_API_TOKEN` | Your Firebase API token            |
| `URL_SHORTENER_PREFIX`    | Your URL prefix                    |
| `URL_SHORTENER_STRATEGY`  | The path component creation method | `UNGUESSABLE` |

### Is.gd / V.gd

[website](https://is.gd)

This driver supports [is.gd](https://is.gd) and [v.gd](https://v.gd) through their respective APIs.

| Variable                  | Description                  |
| ------------------------- | ---------------------------- |
| `URL_SHORTENER_ANALYTICS` | Enable or disable statistics |

### Ouo.io

[website](https://ouo.io)

This driver uses the Ouo.io API and requires an access token.

| Variable                  | Description           |
| ------------------------- | --------------------- |
| `URL_SHORTENER_API_TOKEN` | Your Ouo.io API token |

### Polr

[website](https://github.com/cydrobolt/polr/)

This driver uses the Polr API. The API requires an access token and a URI prefix.

| Variable                  | Description         |
| ------------------------- | ------------------- |
| `URL_SHORTENER_API_TOKEN` | Your Polr API token |
| `URL_SHORTENER_PREFIX`    | Your URL prefix     |

### Shorte.st

> **Notice:** The Shorte.st service has been discontinued. This driver is kept only for backward compatibility.

| Variable                  | Description              |
| ------------------------- | ------------------------ |
| `URL_SHORTENER_API_TOKEN` | Your Shorte.st API token |

### TinyURL

[website](https://tinyurl.com)

This driver runs on the TinyURL legacy endpoint (`/api-create.php`), which requires no setup. This driver is the package default.

## Changelog

Please see [CHANGELOG](CHANGELOG.md) for more information on what has been changed in recent versions.

## Security

If you discover any security related issues, please email the maintainer instead of using the issue tracker. You can
find the author emails in [composer.json](composer.json).

## Contributing

Please see [CONTRIBUTING](CONTRIBUTING.md) for details.

## Credits

- [Pondol](https://www.onstory.fun) (Maintainer)
- [Choraimy Kroonstuiver](https://github.com/axlon) (Original Author)
- [László Görög](https://github.com/nerg4l) (Original Author)
- [All Contributors](../../contributors)

## License

The MIT License (MIT). Please see [License File](LICENSE) for more information.
