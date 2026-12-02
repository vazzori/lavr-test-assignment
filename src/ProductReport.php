<?php

class ProductReport
{
    public const WAREHOUSES = [
        'Москва',
        'Санкт-Петербург',
        'Челябинск',
    ];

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

                $productStocks = [];

                foreach (self::WAREHOUSES as $warehouse) {
                    $productStocks[$warehouse] = $warehouses[$warehouse] ?? 0;
                }

                $report[] = [
                    'sku' => $sku,
                    'name' => $card['result']['name'],
                    'stocks' => $productStocks,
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
