<?php

namespace Pondol\UrlShortener\Tests\Unit\Http;

use PHPUnit\Framework\TestCase;
use Pondol\UrlShortener\Tests\Concerns\HasUrlAssertions;

abstract class HttpTestCase extends TestCase
{
    use HasUrlAssertions;

    /**
     * @var \Pondol\UrlShortener\Tests\Unit\Http\MockClient
     */
    protected $client;

    /**
     * {@inheritDoc}
     */
    protected function setUp(): void
    {
        $this->client = new MockClient;
    }

    /**
     * {@inheritDoc}
     */
    protected function tearDown(): void
    {
        if ($this->client->hasQueuedMessages()) {
            $this->fail(sprintf('HTTP client contains %d unused message(s)', $this->client->getQueueSize()));
        }
    }
}
