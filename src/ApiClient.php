<?php

use GuzzleHttp\Client;

class ApiClient
{
    private $client;

    public function __construct(string $apiKey)
    {
        $this->client = new Client([
            'base_uri' => 'https://candidate.lavr.ru/api/v1/',
            'headers' => ['Api-Key' => $apiKey],
            'timeout' => 10,
            'allow_redirects' => false,
            'http_errors' => false,
        ]);
    }

    public function getProductCard(string $sku): array
    {
        return $this->request('product/card', $sku);
    }

    public function getProductStocks(string $sku): array
    {
        return $this->request('product/stocks', $sku);
    }

    private function request(string $endpoint, string $sku): array
    {
        $response = $this->client->post($endpoint, [
            'json' => ['sku' => $sku],
        ]);

        $data = json_decode((string) $response->getBody(), true);
        $status = $response->getStatusCode();

        if ($status !== 200) {
            throw new RuntimeException(
                'HTTP ' . $status . ': ' . ($data['message'] ?? 'Ошибка API')
            );
        }

        if (!is_array($data['result'] ?? null)) {
            throw new RuntimeException('Некорректный ответ API');
        }

        return $data;
    }
}