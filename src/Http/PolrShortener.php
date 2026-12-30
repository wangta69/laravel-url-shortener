<?php

namespace Pondol\UrlShortener\Http;

use GuzzleHttp\ClientInterface;
use GuzzleHttp\Psr7\Request;
use Illuminate\Support\Arr;
use Psr\Http\Message\ResponseInterface;

class PolrShortener extends RemoteShortener
{
    protected ClientInterface $client;

    protected array $defaults;

    /**
     * Create a new Polr shortener.
     */
    public function __construct(ClientInterface $client, string $token, string $domain)
    {
        $this->client = $client;
        $this->defaults = [
            'allow_redirects' => false,
            'base_uri' => $domain,
            'headers' => [
                'Accept' => 'application/json',
            ],
            'query' => [
                'key' => $token,
                'response_type' => 'json',
            ],
        ];
    }

    /**
     * {@inheritDoc}
     */
    public function shortenAsync($url, array $options = [])
    {
        $options = array_merge_recursive(Arr::add($this->defaults, 'query.url', (string) $url), $options);
        $request = new Request('GET', '/api/v2/action/shorten');

        return $this->client->sendAsync($request, $options)->then(function (ResponseInterface $response) {
            return json_decode($response->getBody()->getContents(), false, 512, JSON_THROW_ON_ERROR)->result;
        });
    }
}
