// NEXTRA Payments API v1 Node.js Example — SPDX-License-Identifier: MIT
const NextraClient = require('./NextraClient');

// Replace with your credentials from /merchant/api-keys
const client = new NextraClient({
  apiKey: 'nx_live_your_api_key',
  apiSecret: 'nx_sec_your_api_secret',
  baseUrl: 'http://localhost/projects/pay', // or 'https://nextrapayments.com'
  useHmac: true,
});

(async () => {
  try {
    // 1. Fetch active networks & tokens
    const networks = await client.getNetworks();
    console.log('Networks:', JSON.stringify(networks, null, 2));

    // 2. Create a 15-minute QR deposit
    const deposit = await client.createDeposit({
      network: 'TRC20',
      token: 'USDT',
      amount: '50.00',
      orderRef: 'NODE-ORD-1001',
    });
    console.log('Checkout URL:', deposit.data.checkout_url);
    console.log('Payable Amount:', deposit.data.payable_amount);

    // 3. Queue a bulk payout batch (BSC or TRC20) with idempotency key
    const batch = await client.createBulkPayout({
      network: 'BSC',
      token: 'USDT',
      items: [
        { reference_id: 'NODE-PAY-01', to_address: '0x77733b70d403b07df4331796a1855ffd0f21394e', amount: '12.50' },
        { reference_id: 'NODE-PAY-02', to_address: '0x1111111111111111111111111111111111111111', amount: '25.00' },
      ],
      idempotencyKey: `node-batch-${Date.now()}`,
    });
    console.log('Bulk Payout Batch UUID:', batch.data.batch_uuid);
    console.log('Bulk Payout Status:', batch.data.status);

    // 4. Fetch batch execution details
    const batchStatus = await client.getPayoutBatch(batch.data.batch_uuid);
    console.log('Batch Details:', JSON.stringify(batchStatus.data, null, 2));
  } catch (err) {
    console.error('SDK Error:', err.status || '', err.message);
  }
})();
