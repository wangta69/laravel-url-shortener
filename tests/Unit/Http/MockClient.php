<?php

namespace Pondol\UrlShortener\Tests\Unit\Http;

use GuzzleHttp\Client;
use GuzzleHttp\Handler\MockHandler;
use GuzzleHttp\HandlerStack;
use GuzzleHttp\Middleware;
use GuzzleHttp\Utils;
use Psr\Http\Message\ResponseInterface;

class MockClient extends Client
{
    protected MockHandler $handler;

    protected array $history = [];

    /**
     * Create a new test client.
     */
    public function __construct(array $config = [])
    {
        $this->handler = new MockHandler;

        parent::__construct($config + ['handler' => $this->newHandlerStack($this->handler)]);
    }

    /**
     * Get the client history.
     *
     * @return mixed
     */
    public function getHistory(?int $at = null)
    {
        if (is_null($at)) {
            return $this->history;
        }

        return $this->history[$at] ?? null;
    }

    /**
     * Get a previously made request.
     */
    public function getRequest(int $at): ?\Psr\Http\Message\RequestInterface
    {
        return $this->getHistory($at)['request'] ?? null;
    }

    /**
     * Get the amount of messages waiting in the queue.
     */
    public function getQueueSize(): int
    {
        return $this->handler->count();
    }

    /**
     * Determine if there are queued messages.
     */
    public function hasQueuedMessages(): bool
    {
        return $this->getQueueSize() > 0;
    }

    /**
     * Get a fresh handler stack.
     */
    protected function newHandlerStack(?callable $handler = null): HandlerStack
    {
        $stack = new HandlerStack($handler ?: Utils::chooseHandler());
        $stack->push(Middleware::history($this->history));
        $stack->push(Middleware::httpErrors());

        return $stack;
    }

    /**
     * Queue the given response.
     *
     * @return $this
     */
    public function queue(ResponseInterface ...$responses): static
    {
        $this->handler->append(...$responses);

        return $this;
    }
}
