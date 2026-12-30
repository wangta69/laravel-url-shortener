<?php

namespace Pondol\UrlShortener;

use GuzzleHttp\Client;
use GuzzleHttp\ClientInterface;
use Illuminate\Routing\UrlGenerator;
use Illuminate\Support\ServiceProvider;
use Pondol\UrlShortener\Contracts\Factory as FactoryContract;

class UrlShortenerServiceProvider extends ServiceProvider
{
    /**
     * Register package services.
     */
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__.'/../config/url-shortener.php', 'url-shortener');

        $this->app->singleton('url.shortener', function ($app) {
            return new UrlShortenerManager($app);
        });

        $this->app->alias('url.shortener', UrlShortenerManager::class);
        $this->app->alias('url.shortener', FactoryContract::class);
        $this->app->bindIf(ClientInterface::class, Client::class);
    }

    /**
     * Boot package services.
     */
    public function boot(): void
    {
        $this->publishAssets();
        $this->registerMacros();
    }

    /**
     * Publish package assets.
     */
    protected function publishAssets(): void
    {
        if (! $this->app->runningInConsole()) {
            return;
        }

        $this->publishes([
            __DIR__.'/../config/url-shortener.php' => config_path('url-shortener.php'),
        ], 'url-shortener-config');
    }

    /**
     * Register UrlGenerator macros.
     */
    protected function registerMacros(): void
    {
        if (! class_exists(UrlGenerator::class) || ! method_exists(UrlGenerator::class, 'macro')) {
            return;
        }

        UrlGenerator::macro('shorten', function (...$parameters) {
            return app('url.shortener')->shorten(...$parameters);
        });

        UrlGenerator::macro('shortenAsync', function (...$parameters) {
            return app('url.shortener')->shortenAsync(...$parameters);
        });

        UrlGenerator::macro('shortener', function () {
            return app('url.shortener');
        });
    }
}
