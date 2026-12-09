<?php

require_once __DIR__ . '/NextraPaymentsClient.php';

$client = new NextraPaymentsClient(
    getenv('NEXTRA_API_BASE_URL') ?: '',
    getenv('NEXTRA_API_KEY') ?: '',
    getenv('NEXTRA_API_SECRET') ?: null
);

$result = $client->post('/v1/example', [
    'order_id' => 'learn-001',
    'amount' => '1.00',
]);

echo json_encode($result, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES), PHP_EOL;
