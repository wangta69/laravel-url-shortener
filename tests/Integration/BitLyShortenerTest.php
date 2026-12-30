<?php

namespace Pondol\UrlShortener\Tests\Integration;

use GuzzleHttp\Client;
use GuzzleHttp\Promise\PromiseInterface;
use PHPUnit\Framework\TestCase;
use Pondol\UrlShortener\Http\BitLyShortener;
use Pondol\UrlShortener\Tests\Concerns\HasUrlAssertions;

class BitLyShortenerTest extends TestCase
{
    use HasUrlAssertions;

    /**
     * @var \Pondol\UrlShortener\Http\BitLyShortener
     */
    protected $shortener;

    protected function setUp(): void
    {
        parent::setUp();

        if (! $token = getenv('BIT_LY_API_TOKEN')) {
            $this->markTestSkipped('No Bit.ly API token set');
        }

        $this->shortener = new BitLyShortener(new Client, $token, 'bit.ly');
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
