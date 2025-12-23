<?php

namespace Rigolt91\MercuryLaravel\Resources;

use Rigolt91\MercuryLaravel\MercuryClient;

class Transactions
{
    private MercuryClient $client;

    public function __construct(MercuryClient $client)
    {
        $this->client = $client;
    }

    public function all(array $params = []): array
    {
        return $this->client->get('/transactions', $params)->json();
    }

    public function find(string $transactionId): array
    {
        return $this->client->get("/transaction/{$transactionId}")->json();
    }

    public function updateMetadata(string $transactionId, array $metadata): array
    {
        return $this->client->patch("/transaction/{$transactionId}", [
            'metadata' => $metadata
        ])->json();
    }
}