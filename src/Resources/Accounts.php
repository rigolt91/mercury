<?php

namespace Rigolt91\MercuryLaravel\Resources;

use Rigolt91\MercuryLaravel\MercuryClient;

class Accounts
{
    private MercuryClient $client;

    public function __construct(MercuryClient $client)
    {
        $this->client = $client;
    }

    public function all(): array
    {
        return $this->client->get('/accounts')->json();
    }

    public function find(string $accountId): array
    {
        return $this->client->get("/account/{$accountId}")->json();
    }

    public function cards(string $accountId): array
    {
        return $this->client->get("/account/{$accountId}/cards")->json();
    }

    public function statements(string $accountId): array
    {
        return $this->client->get("/account/{$accountId}/statements")->json();
    }

    public function transactions(string $accountId, array $params = []): array
    {
        return $this->client->get("/account/{$accountId}/transactions", $params)->json();
    }

    public function createTransaction(string $accountId, array $data): array
    {
        return $this->client->post("/account/{$accountId}/transactions", $data)->json();
    }

    public function createInternalTransfer(array $data): array
    {
        return $this->client->post('/internalTransfer', $data)->json();
    }

    public function requestSendMoney(string $accountId, array $data): array
    {
        return $this->client->post("/account/{$accountId}/sendMoneyRequest", $data)->json();
    }
}