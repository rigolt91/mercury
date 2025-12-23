<?php

namespace RcmStudio\Mercury\Resources;

use RcmStudio\Mercury\MercuryClient;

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