<?php

namespace Pondol\UrlShortener\Http;

use GuzzleHttp\ClientInterface;
use GuzzleHttp\Psr7\Request;
use Illuminate\Support\Arr;
use Psr\Http\Message\ResponseInterface;

class FirebaseShortener extends RemoteShortener
{
    protected ClientInterface $client;

    protected array $defaults;

    /**
     * Create a new Firebase shortener.
     */
    public function __construct(ClientInterface $client, string $token, string $domain, string $suffix)
    {
        $this->client = $client;
        $this->defaults = [
            'allow_redirects' => false,
            'base_uri' => 'https://firebasedynamiclinks.googleapis.com',
            'headers' => [
                'Content-Type' => 'application/json',
                'Accept' => 'application/json',
            ],
            'query' => [
                'key' => $token,
            ],
            'json' => [
                'dynamicLinkInfo' => [
                    'domainUriPrefix' => $domain,
                ],
                'suffix' => [
                    'option' => $suffix,
                ],
            ],
        ];
    }

    /**
     * {@inheritDoc}
     */
    public function shortenAsync($url, array $options = [])
    {
        $options = array_merge_recursive(Arr::add($this->defaults, 'json.dynamicLinkInfo.link', (string) $url), $options);
        $request = new Request('POST', '/v1/shortLinks');

        return $this->client->sendAsync($request, $options)->then(function (ResponseInterface $response) {
            return json_decode($response->getBody()->getContents(), false, 512, JSON_THROW_ON_ERROR)->shortLink;
        });
    }
}
