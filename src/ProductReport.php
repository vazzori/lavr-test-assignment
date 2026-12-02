<?php

class ProductReport
{
    private ApiClient $apiClient;

    public function __construct(ApiClient $apiClient)
    {
        $this->apiClient = $apiClient;
    }

    public function generate(array $skus): array
    {
        $report = [];

        foreach ($skus as $sku) {
            try {
                $card = $this->apiClient->getProductCard($sku);
                $stocks = $this->apiClient->getProductStocks($sku);

                if (!isset($card['result']['name']) || !is_array($stocks['result']['stocks'] ?? null)) {
                    throw new RuntimeException('Некорректный ответ API');
                }

                $warehouses = array_column($stocks['result']['stocks'], 'quantity', 'warehouse');

                $report[] = [
                    'sku' => $sku,
                    'name' => $card['result']['name'],
                    'stocks' => [
                        'Москва' => $warehouses['Москва'] ?? 0,
                        'Санкт-Петербург' => $warehouses['Санкт-Петербург'] ?? 0,
                        'Челябинск' => $warehouses['Челябинск'] ?? 0,
                    ],
                ];
            } catch (RuntimeException $e) {
                $report[] = [
                    'sku' => $sku,
                    'error' => $e->getMessage(),
                ];
            }
        }

        return $report;
    }
}
