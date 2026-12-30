<?php

namespace Pondol\UrlShortener\Contracts;

interface Shortener
{
    /**
     * Shorten the given URL.
     *
     * @param  \Psr\Http\Message\UriInterface|string  $url
     * @return string
     */
    public function shorten($url, array $options = []);
}
