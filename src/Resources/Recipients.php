<?php

namespace Rigolt91\MercuryLaravel\Resources;

use Rigolt91\MercuryLaravel\MercuryClient;

class Recipients
{
    private MercuryClient $client;

    public function __construct(MercuryClient $client)
    {
        $this->client = $client;
    }

    public function all(): array
    {
        return $this->client->get('/recipients')->json();
    }

    public function find(string $recipientId): array
    {
        return $this->client->get("/recipient/{$recipientId}")->json();
    }

    public function create(array $data): array
    {
        return $this->client->post('/recipient', $data)->json();
    }

    public function update(string $recipientId, array $data): array
    {
        return $this->client->post("/recipient/{$recipientId}", $data)->json();
    }
}