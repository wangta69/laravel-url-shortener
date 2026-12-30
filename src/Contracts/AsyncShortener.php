<?php

namespace Pondol\UrlShortener\Contracts;

interface AsyncShortener extends Shortener
{
    /**
     * Shorten the given URL asynchronously.
     *
     * @param  \Psr\Http\Message\UriInterface|string  $url
     * @return \GuzzleHttp\Promise\PromiseInterface
     */
    public function shortenAsync($url, array $options = []);
}
