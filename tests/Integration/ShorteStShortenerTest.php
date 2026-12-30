<?php

namespace Pondol\UrlShortener\Tests\Integration;

use GuzzleHttp\Client;
use GuzzleHttp\Promise\PromiseInterface;
use PHPUnit\Framework\TestCase;
use Pondol\UrlShortener\Http\ShorteStShortener;
use Pondol\UrlShortener\Tests\Concerns\HasUrlAssertions;

class ShorteStShortenerTest extends TestCase
{
    use HasUrlAssertions;

    /**
     * @var \Pondol\UrlShortener\Http\ShorteStShortener
     */
    protected $shortener;

    protected function setUp(): void
    {
        parent::setUp();

        if (! $token = getenv('SHORTE_ST_API_TOKEN')) {
            $this->markTestSkipped('No Shorte.st API token set');
        }

        $this->shortener = new ShorteStShortener(new Client, $token);
    }

    public function test_shorten(): void
    {
        $shortUrl = $this->shortener->shorten('https://google.com');

        $this->assertValidUrl($shortUrl);
    }

    public function test_shorten_async(): void
    {
        $promise = $this->shortener->shortenAsync('https://google.com');

        $this->assertInstanceOf(PromiseInterface::class, $promise);
        $this->assertValidUrl($shortUrl = $promise->wait());
    }
}
