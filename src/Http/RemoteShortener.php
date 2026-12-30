<?php

namespace Pondol\UrlShortener\Http;

use Pondol\UrlShortener\Contracts\AsyncShortener;

abstract class RemoteShortener implements AsyncShortener
{
    /**
     * {@inheritDoc}
     */
    public function shorten($url, array $options = [])
    {
        return $this->shortenAsync($url, $options)->wait();
    }
}
