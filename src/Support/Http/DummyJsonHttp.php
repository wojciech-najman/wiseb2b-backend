<?php

declare(strict_types=1);

namespace App\Support\Http;

use App\Support\Exceptions\DummyJsonException;
use Symfony\Contracts\HttpClient\HttpClientInterface;
use Throwable;

readonly class DummyJsonHttp
{
    public function __construct(
        private HttpClientInterface $client,
    ) {
    }

    /**
     * @throws DummyJsonException
     */
    public function getProducts(): array
    {
        try {
            $response = $this->client->request('GET', 'https://dummyjson.com/products');

            return $response->toArray()['products'];
        } catch (Throwable $e) {
            throw new DummyJsonException($e->getMessage());
        }
    }
}
