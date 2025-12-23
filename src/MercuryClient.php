<?php

namespace Rigolt91\MercuryLaravel;

use Illuminate\Http\Client\Factory;
use Illuminate\Http\Client\Response;
use Rigolt91\MercuryLaravel\Exceptions\MercuryException;

class MercuryClient
{
    private Factory $httpClient;
    private string $apiKey;
    private string $baseUrl;
    private int $timeout;

    public function __construct(string $apiKey, string $baseUrl = 'https://api.mercury.com', int $timeout = 30)
    {
        $this->apiKey = $apiKey;
        $this->baseUrl = $baseUrl;
        $this->timeout = $timeout;
        $this->httpClient = new Factory();
    }

    public function accounts(): Resources\Accounts
    {
        return new Resources\Accounts($this);
    }

    public function transactions(): Resources\Transactions
    {
        return new Resources\Transactions($this);
    }

    public function recipients(): Resources\Recipients
    {
        return new Resources\Recipients($this);
    }

    public function organization(): Resources\Organization
    {
        return new Resources\Organization($this);
    }

    public function get(string $endpoint, array $params = []): Response
    {
        return $this->request('get', $endpoint, $params);
    }

    public function post(string $endpoint, array $data = []): Response
    {
        return $this->request('post', $endpoint, $data);
    }

    public function patch(string $endpoint, array $data = []): Response
    {
        return $this->request('patch', $endpoint, $data);
    }

    public function delete(string $endpoint): Response
    {
        return $this->request('delete', $endpoint);
    }

    private function request(string $method, string $endpoint, array $data = []): Response
    {
        $url = $this->baseUrl . '/api/v1' . $endpoint;

        $response = $this->httpClient
            ->timeout($this->timeout)
            ->withHeaders([
                'Authorization' => 'Bearer ' . $this->apiKey,
                'Content-Type' => 'application/json',
                'Accept' => 'application/json',
            ])
            ->{$method}($url, $data);

        if ($response->failed()) {
            throw new MercuryException(
                $response->json('message') ?? 'Mercury API request failed',
                $response->status(),
                $response->json()
            );
        }

        return $response;
    }
}