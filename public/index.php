<?php

require_once __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/../src/ApiClient.php';
require_once __DIR__ . '/../src/ProductReport.php';

$configPath = __DIR__ . '/../.env';

if (!is_readable($configPath)) {
    exit('Отсутствует файл конфигурации');
}

$config = parse_ini_file($configPath, false, INI_SCANNER_RAW);
$apiKey = trim($config['API_KEY'] ?? '');

if (empty($apiKey)) {
    exit('Отсутствует API-ключ');
}

$skus = [
    'SKU-001',
    'SKU-002',
    'SKU-003',
    'SKU-004',
    'SKU-005',
    'SKU-006',
];

$apiClient = new ApiClient($apiKey);
$productReport = new ProductReport($apiClient);

$report = $productReport->generate($skus);

require __DIR__ . '/../templates/report.php';