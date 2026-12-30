<?php

namespace Pondol\UrlShortener\Tests\Integration;

use GuzzleHttp\Client;
use GuzzleHttp\Promise\PromiseInterface;
use Illuminate\Support\Str;
use PHPUnit\Framework\TestCase;
use Pondol\UrlShortener\Http\OuoIoShortener;
use Pondol\UrlShortener\Tests\Concerns\HasUrlAssertions;

class OuoIoShortenerTest extends TestCase
{
    use HasUrlAssertions;

    /**
     * @var \Pondol\UrlShortener\Http\OuoIoShortener
     */
    protected $shortener;

    protected function setUp(): void
    {
        parent::setUp();

        if (! $token = getenv('OUO_IO_API_TOKEN')) {
            $this->markTestSkipped('No Ouo.io API token set');
        }

        $this->shortener = new OuoIoShortener(new Client, $token);
    }

    public function test_shorten(): void
    {
        $shortUrl = $this->shortener->shorten('https://google.com');

        $this->assertValidUrl($shortUrl);
        $this->assertTrue(Str::startsWith($shortUrl, 'https://ouo.io/'));
    }

    public function test_shorten_async(): void
    {
        $promise = $this->shortener->shortenAsync('https://google.com');

        $this->assertInstanceOf(PromiseInterface::class, $promise);
        $this->assertValidUrl($shortUrl = $promise->wait());
        $this->assertTrue(Str::startsWith($shortUrl, 'https://ouo.io/'));
    }
}
