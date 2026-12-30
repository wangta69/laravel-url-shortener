<?php

namespace Pondol\UrlShortener\Tests\Integration;

use GuzzleHttp\Client;
use GuzzleHttp\Promise\PromiseInterface;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use Pondol\UrlShortener\Http\FirebaseShortener;
use Pondol\UrlShortener\Tests\Concerns\HasUrlAssertions;

class FirebaseShortenerTest extends TestCase
{
    use HasUrlAssertions;

    private string $token;

    private string $prefix;

    protected function setUp(): void
    {
        parent::setUp();

        if (! $token = getenv('FIREBASE_API_TOKEN')) {
            $this->markTestSkipped('No Firebase API token set');
        }

        if (! $prefix = getenv('FIREBASE_URI_PREFIX')) {
            $this->markTestSkipped('No Firebase URI prefix set');
        }

        $this->token = $token;
        $this->prefix = $prefix;
    }

    public static function suffixProvider(): array
    {
        return [
            'Short' => ['SHORT'],
            'Unguessable' => ['UNGUESSABLE'],
        ];
    }

    #[DataProvider('suffixProvider')]
    public function test_shorten(string $suffix): void
    {
        $shortener = new FirebaseShortener(new Client, $this->token, $this->prefix, $suffix);
        $shortUrl = $shortener->shorten('https://google.com');

        $this->assertValidUrl($shortUrl);
        $this->assertRedirectsTo('https://google.com', $shortUrl, 1);
    }

    #[DataProvider('suffixProvider')]
    public function test_shorten_async(string $suffix): void
    {
        $shortener = new FirebaseShortener(new Client, $this->token, $this->prefix, $suffix);
        $promise = $shortener->shortenAsync('https://google.com');

        $this->assertInstanceOf(PromiseInterface::class, $promise);
        $this->assertValidUrl($shortUrl = $promise->wait());
        $this->assertRedirectsTo('https://google.com', $shortUrl, 1);
    }
}
