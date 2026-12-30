<?php

namespace Pondol\UrlShortener\Http;

use GuzzleHttp\ClientInterface;
use GuzzleHttp\Psr7\Request;
use Illuminate\Support\Arr;
use Psr\Http\Message\ResponseInterface;

class OuoIoShortener extends RemoteShortener
{
    protected ClientInterface $client;

    protected array $defaults;

    protected string $token;

    /**
     * Create a new Ouo.io shortener.
     */
    public function __construct(ClientInterface $client, string $token)
    {
        $this->client = $client;
        $this->defaults = [
            'allow_redirects' => false,
            'base_uri' => 'https://ouo.io',
        ];
        $this->token = $token;
    }

    /**
     * {@inheritDoc}
     */
    public function shortenAsync($url, array $options = [])
    {
        $options = array_merge(Arr::add($this->defaults, 'query.s', (string) $url), $options);
        $request = new Request('GET', "/api/$this->token");

        return $this->client->sendAsync($request, $options)->then(function (ResponseInterface $response) {
            return $response->getBody()->getContents();
        });
    }
}
