<?php

namespace Pondol\UrlShortener\Tests\Integration;

use GuzzleHttp\Client;
use GuzzleHttp\Promise\PromiseInterface;
use PHPUnit\Framework\TestCase;
use Pondol\UrlShortener\Http\IsGdShortener;
use Pondol\UrlShortener\Tests\Concerns\HasUrlAssertions;

class IsGdShortenerTest extends TestCase
{
    use HasUrlAssertions;

    /**
     * @var \Pondol\UrlShortener\Http\IsGdShortener
     */
    protected $shortener;

    protected function setUp(): void
    {
        parent::setUp();
        $this->shortener = new IsGdShortener(new Client, 'https://is.gd', false);
    }

    public function test_shorten(): void
    {
        $shortUrl = $this->shortener->shorten('https://google.com');

        $this->assertValidUrl($shortUrl);
        $this->assertRedirectsTo('https://google.com', $shortUrl, 1);
    }

    public function test_shorten_async(): void
    {
        $promise = $this->shortener->shortenAsync('https://google.com');

        $this->assertInstanceOf(PromiseInterface::class, $promise);
        $this->assertValidUrl($shortUrl = $promise->wait());
        $this->assertRedirectsTo('https://google.com', $shortUrl, 1);
    }
}
