<?php

namespace Pondol\UrlShortener\Tests\Unit\Http;

use GuzzleHttp\Exception\ClientException;
use PHPUnit\Framework\Attributes\Depends;
use Pondol\UrlShortener\Http\PolrShortener;

class PolrShortenerTest extends HttpTestCase
{
    /**
     * @var \Pondol\UrlShortener\Http\PolrShortener
     */
    protected $shortener;

    protected function setUp(): void
    {
        parent::setUp();

        $this->shortener = new PolrShortener($this->client, 'API_KEY', 'http://example.com');
    }

    public function test_shorten(): void
    {
        $this->client->queue(require __DIR__.'/../../Fixtures/polr/shorten.http-200.php');

        $shortenedUrl = $this->shortener->shorten('https://google.com');
        $request = $this->client->getRequest(0);

        $this->assertNotNull($request);
        $this->assertEquals('GET', $request->getMethod());
        $this->assertEquals('example.com', $request->getUri()->getHost());

        $this->assertEquals(
            '/api/v2/action/shorten?key=API_KEY&response_type=json&url=https%3A%2F%2Fgoogle.com',
            $request->getRequestTarget()
        );

        $this->assertEquals('http://demo.polr.me/0', $shortenedUrl);
    }

    #[Depends('testShorten')]
    public function test_failure(): void
    {
        $this->client->queue(require __DIR__.'/../../Fixtures/polr/shorten.http-400.php');

        $this->expectException(ClientException::class);
        $this->shortener->shorten('https://google.com');
    }
}
