<?php

namespace App\Service;

use Symfony\Contracts\HttpClient\HttpClientInterface;
use Symfony\Component\DependencyInjection\ParameterBag\ParameterBagInterface;

class ApiService
{
    private $client;
    private $params;

    public function __construct(
        HttpClientInterface $client,
        ParameterBagInterface $params
    ) {
        $this->client = $client;
        $this->params = $params;
    }

    public function fetchUsers(): array
    {
        $response = $this->client->request(
            'GET',
            $this->params->get('app.api_url')
        );

        return $response->toArray();
    }
}