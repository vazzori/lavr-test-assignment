<?php

require_once __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/../src/ApiClient.php';

$config = parse_ini_file(__DIR__ . '/../.env', false, INI_SCANNER_RAW);

$apiClient = new ApiClient($config['API_KEY']);

var_dump($apiClient->getProductCard('SKU-001'));
var_dump($apiClient->getProductStocks('SKU-001'));