<?php

namespace Pondol\UrlShortener\Tests\Unit\Http;

use GuzzleHttp\Exception\ClientException;
use PHPUnit\Framework\Attributes\Depends;
use Pondol\UrlShortener\Http\TinyUrlShortener;

class TinyUrlShortenerTest extends HttpTestCase
{
    /**
     * @var \Pondol\UrlShortener\Http\TinyUrlShortener
     */
    protected $shortener;

    protected function setUp(): void
    {
        parent::setUp();

        $this->shortener = new TinyUrlShortener($this->client);
    }

    public function test_shorten(): void
    {
        $this->client->queue(require __DIR__.'/../../Fixtures/tiny_url/shorten.http-200.php');

        $shortenedUrl = $this->shortener->shorten('https://google.com');
        $request = $this->client->getRequest(0);

        $this->assertNotNull($request);
        $this->assertEquals('GET', $request->getMethod());
        $this->assertEquals('tinyurl.com', $request->getUri()->getHost());
        $this->assertEquals('/api-create.php?url=https%3A%2F%2Fgoogle.com', $request->getRequestTarget());
        $this->assertEquals('https://tinyurl.com/mbq3m', $shortenedUrl);
    }

    #[Depends('testShorten')]
    public function test_failure(): void
    {
        $this->client->queue(require __DIR__.'/../../Fixtures/tiny_url/shorten.http-400.php');

        $this->expectException(ClientException::class);
        $this->shortener->shorten('https://google.com');
    }
}
