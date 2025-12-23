<?php

namespace Rigolt91\MercuryLaravel\Resources;

use Rigolt91\MercuryLaravel\MercuryClient;

class Organization
{
    private MercuryClient $client;

    public function __construct(MercuryClient $client)
    {
        $this->client = $client;
    }

    public function get(): array
    {
        return $this->client->get('/organization')->json();
    }
}