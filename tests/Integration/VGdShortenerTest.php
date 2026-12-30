<?php

namespace Pondol\UrlShortener\Tests\Integration;

use GuzzleHttp\Client;
use GuzzleHttp\Promise\PromiseInterface;
use Illuminate\Support\Str;
use PHPUnit\Framework\TestCase;
use Pondol\UrlShortener\Http\IsGdShortener;
use Pondol\UrlShortener\Tests\Concerns\HasUrlAssertions;

class VGdShortenerTest extends TestCase
{
    use HasUrlAssertions;

    /**
     * @var \Pondol\UrlShortener\Http\IsGdShortener
     */
    protected $shortener;

    protected function setUp(): void
    {
        parent::setUp();
        $this->shortener = new IsGdShortener(new Client, 'https://v.gd', false);
    }

    public function test_shorten(): void
    {
        $shortUrl = $this->shortener->shorten('https://google.com');

        $this->assertValidUrl($shortUrl);
        $this->assertTrue(Str::startsWith($shortUrl, 'https://v.gd'));
    }

    public function test_shorten_async(): void
    {
        $promise = $this->shortener->shortenAsync('https://google.com');

        $this->assertInstanceOf(PromiseInterface::class, $promise);
        $this->assertValidUrl($shortUrl = $promise->wait());
        $this->assertTrue(Str::startsWith($shortUrl, 'https://v.gd'));
    }
}
