<?php

namespace Pondol\UrlShortener;

use Closure;
use GuzzleHttp\ClientInterface;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Support\Arr;
use Illuminate\Support\Str;
use InvalidArgumentException;
use Pondol\UrlShortener\Contracts\Factory as FactoryContract;
use Pondol\UrlShortener\Http\BitLyShortener;
use Pondol\UrlShortener\Http\FirebaseShortener;
use Pondol\UrlShortener\Http\IsGdShortener;
use Pondol\UrlShortener\Http\OuoIoShortener;
use Pondol\UrlShortener\Http\PolrShortener;
use Pondol\UrlShortener\Http\ShorteStShortener;
use Pondol\UrlShortener\Http\TinyUrlShortener;

/**
 * @method string shorten(\Psr\Http\Message\UriInterface|string $url, array $options = [])
 * @method \GuzzleHttp\Promise\PromiseInterface shortenAsync(\Psr\Http\Message\UriInterface|string $url, array $options = [])
 */
class UrlShortenerManager implements FactoryContract
{
    protected Application $app;

    protected array $customCreators = [];

    protected array $shorteners = [];

    /**
     * Create a new URL shortener manager instance.
     */
    public function __construct(Application $app)
    {
        $this->app = $app;
    }

    /**
     * Dynamically call the default driver instance.
     *
     * @param  string  $method
     * @param  array  $parameters
     * @return mixed
     */
    public function __call($method, $parameters)
    {
        return $this->driver()->$method(...$parameters);
    }

    /**
     * Call a custom driver creator.
     */
    protected function callCustomCreator(array $config)
    {
        return $this->customCreators[$config['driver']]($this->app, $config);
    }

    /**
     * Create an instance of the Bit.ly driver.
     *
     * @throws \Illuminate\Contracts\Container\BindingResolutionException
     */
    protected function createBitLyDriver(array $config): BitLyShortener
    {
        return new BitLyShortener(
            $this->app->make(ClientInterface::class),
            (string) (Arr::get($config, 'token') ?? ''),
            (string) (Arr::get($config, 'domain') ?? 'bit.ly')
        );
    }

    /**
     * Create an instance of the Firebase driver.
     *
     * @throws \Illuminate\Contracts\Container\BindingResolutionException
     */
    protected function createFirebaseDriver(array $config): FirebaseShortener
    {
        return new FirebaseShortener(
            $this->app->make(ClientInterface::class),
            (string) (Arr::get($config, 'token') ?? ''),
            (string) (Arr::get($config, 'prefix') ?? ''),
            (string) (Arr::get($config, 'suffix') ?? 'UNGUESSABLE')
        );
    }

    /**
     * Create an instance of the Is.gd driver.
     *
     * @throws \Illuminate\Contracts\Container\BindingResolutionException
     */
    protected function createIsGdDriver(array $config): IsGdShortener
    {
        return new IsGdShortener(
            $this->app->make(ClientInterface::class),
            Arr::get($config, 'base_uri') ?? 'https://is.gd',
            filter_var(Arr::get($config, 'statistics', false), FILTER_VALIDATE_BOOLEAN)
        );
    }

    /**
     * Create an instance of the Ouo.io driver.
     *
     * @throws \Illuminate\Contracts\Container\BindingResolutionException
     */
    protected function createOuoIoDriver(array $config): OuoIoShortener
    {
        return new OuoIoShortener(
            $this->app->make(ClientInterface::class),
            (string) (Arr::get($config, 'token') ?? '')
        );
    }

    /**
     * Create an instance of the Polr driver.
     *
     * @throws \Illuminate\Contracts\Container\BindingResolutionException
     */
    protected function createPolrDriver(array $config): PolrShortener
    {
        return new PolrShortener(
            $this->app->make(ClientInterface::class),
            (string) (Arr::get($config, 'token') ?? ''),
            (string) (Arr::get($config, 'prefix') ?? '')
        );
    }

    /**
     * Create an instance of the Shorte.st driver.
     *
     * @throws \Illuminate\Contracts\Container\BindingResolutionException
     */
    protected function createShorteStDriver(array $config): ShorteStShortener
    {
        return new ShorteStShortener(
            $this->app->make(ClientInterface::class),
            (string) (Arr::get($config, 'token') ?? '')
        );
    }

    /**
     * Create an instance of the TinyURL driver.
     *
     * @throws \Illuminate\Contracts\Container\BindingResolutionException
     */
    protected function createTinyUrlDriver(): TinyUrlShortener
    {
        return new TinyUrlShortener($this->app->make(ClientInterface::class));
    }

    /**
     * Get a URL shortener driver instance.
     *
     * @return \Pondol\UrlShortener\Contracts\Shortener
     */
    public function driver(?string $name = null)
    {
        return $this->shortener($name);
    }

    /**
     * Register a custom driver creator closure.
     *
     * @return $this
     */
    public function extend(string $name, Closure $callback): static
    {
        $this->customCreators[$name] = $callback->bindTo($this, $this);

        return $this;
    }

    /**
     * Get the default URL shortener driver name.
     *
     * @return string|null
     */
    public function getDefaultDriver()
    {
        return $this->app['config']['url-shortener.default'];
    }

    /**
     * Get the URL shortener configuration.
     */
    protected function getShortenerConfig(string $name): ?array
    {
        $config = $this->app['config']["url-shortener.shorteners.$name"];

        return is_array($config) ? $config : null;
    }

    /**
     * Resolve the given URL shortener.
     *
     * @return \Pondol\UrlShortener\Contracts\Shortener
     */
    protected function resolve(string $name)
    {
        $config = $this->getShortenerConfig($name);

        if (is_null($config) || ! array_key_exists('driver', $config)) {
            throw new InvalidArgumentException("URL shortener [{$name}] is not defined");
        }

        if (array_key_exists($config['driver'], $this->customCreators)) {
            return $this->callCustomCreator($config);
        }

        $driverMethod = 'create'.Str::studly($config['driver']).'Driver';

        if (method_exists($this, $driverMethod)) {
            return $this->$driverMethod($config);
        }

        throw new InvalidArgumentException("Driver [{$config['driver']}] is not supported");
    }

    /**
     * Set the default URL shortener driver name.
     *
     * @return $this
     */
    public function setDefaultDriver(string $name): static
    {
        $this->app['config']['url-shortener.default'] = $name;

        return $this;
    }

    /**
     * {@inheritDoc}
     */
    public function shortener(?string $name = null)
    {
        $name = $name ?: $this->getDefaultDriver();

        if (! is_string($name) || $name === '') {
            throw new InvalidArgumentException('No default URL shortener driver is configured.');
        }

        if (array_key_exists($name, $this->shorteners)) {
            return $this->shorteners[$name];
        }

        return $this->shorteners[$name] = $this->resolve($name);
    }
}
