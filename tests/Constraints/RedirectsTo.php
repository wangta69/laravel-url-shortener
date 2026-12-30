<?php

namespace Pondol\UrlShortener\Tests\Constraints;

use GuzzleHttp\Client;
use GuzzleHttp\TransferStats;
use PHPUnit\Framework\Constraint\Constraint;

class RedirectsTo extends Constraint
{
    protected Client $client;

    protected string $destination;

    protected int $redirects;

    /**
     * Create a new RedirectsTo constraint.
     *
     * @param  \Psr\Http\Message\UriInterface|string  $destination
     */
    public function __construct($destination, int $redirects = 1)
    {
        $this->client = new Client;
        $this->destination = rtrim((string) $destination, '/');
        $this->redirects = $redirects;
    }

    /**
     * {@inheritDoc}
     */
    public function evaluate(mixed $other, string $description = '', bool $returnResult = false): ?bool
    {
        $stack = [];

        $this->client->get((string) $other, [
            'allow_redirects' => [
                'max' => max($this->redirects, 5),
            ],
            'on_stats' => function (TransferStats $stats) use (&$stack) {
                $stack[] = (string) $stats->getEffectiveUri();
            },
        ]);

        if (($actualRedirects = count($stack) - 1) < $this->redirects) {
            if ($returnResult) {
                return false;
            }

            $this->fail($other, $description ?: "Expected $this->redirects redirects, received $actualRedirects");
        }

        $actual = $stack[$this->redirects];
        $success = $this->matches($actual);

        if ($returnResult) {
            return $success;
        }

        if (! $success) {
            $this->fail($actual, $description ?: "Expected $this->destination, received $actual");
        }

        return null;
    }

    /**
     * {@inheritDoc}
     */
    public function matches($other): bool
    {
        return rtrim((string) $other, '/') === $this->destination;
    }

    /**
     * {@inheritDoc}
     */
    public function toString(): string
    {
        return 'redirects to '.$this->exporter()->export($this->destination);
    }
}
