<?php
/**
 * NEXTRA Payments API v1 PHP Example
 * SPDX-License-Identifier: MIT
 */

require_once __DIR__ . '/NextraClient.php';

// Replace with your credentials from /merchant/api-keys
$apiKey    = 'nx_live_your_api_key';
$apiSecret = 'nx_sec_your_api_secret';
$baseUrl   = 'http://localhost/projects/pay'; // or 'https://nextrapayments.com'

$client = new NextraClient($apiKey, $apiSecret, $baseUrl, true);

try {
    // 1. Fetch active networks & tokens
    $networks = $client->getNetworks();
    print_r($networks);

    // 2. Create a 15-minute QR deposit on BSC (USDT)
    $deposit = $client->createDeposit('BSC', 'USDT', '25.00', 'ORDER-1001', 'https://yoursite.com/webhook.php');
    echo "Checkout URL: " . $deposit['data']['checkout_url'] . PHP_EOL;
    echo "Deposit Addr: " . $deposit['data']['deposit_address'] . PHP_EOL;
    echo "Payable Amt : " . $deposit['data']['payable_amount'] . PHP_EOL;

    // 3. Check deposit status
    $status = $client->getDeposit($deposit['data']['uuid']);
    echo "Deposit Status: " . $status['data']['status'] . PHP_EOL;

    // 4. Queue a bulk payout batch (BSC or TRC20) with idempotency protection
    $batch = $client->createBulkPayout(
        'BSC',
        'USDT',
        [
            ['reference_id' => 'PAY-1001', 'to_address' => '0x77733b70d403b07df4331796a1855ffd0f21394e', 'amount' => '12.50'],
            ['reference_id' => 'PAY-1002', 'to_address' => '0x1111111111111111111111111111111111111111', 'amount' => '25.00'],
        ],
        'batch-idem-' . date('YmdHis')
    );
    echo "Bulk Payout Batch UUID: " . $batch['data']['batch_uuid'] . PHP_EOL;
    echo "Bulk Payout Status    : " . $batch['data']['status'] . PHP_EOL;

    // 5. Check bulk payout batch details & individual item tx hashes
    $batchDetails = $client->getPayoutBatch($batch['data']['batch_uuid']);
    print_r($batchDetails['data']);

    // 6. Verify a transaction hash on BSC (optional)
    /*
    $tx = $client->verifyTx('BSC', '0x...', '0xYourWatchWallet');
    print_r($tx);
    */
} catch (Throwable $e) {
    echo "Error ({$e->getCode()}): " . $e->getMessage() . PHP_EOL;
}
