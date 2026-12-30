<?php

namespace Pondol\UrlShortener\Contracts;

interface Factory
{
    /**
     * Get a shortener instance.
     *
     * @return \Pondol\UrlShortener\Contracts\Shortener
     */
    public function shortener(?string $name = null);
}
