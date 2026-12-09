import { NextraPaymentsClient } from './client.js';

const client = new NextraPaymentsClient({
  baseUrl: process.env.NEXTRA_API_BASE_URL,
  apiKey: process.env.NEXTRA_API_KEY,
  apiSecret: process.env.NEXTRA_API_SECRET
});

try {
  const result = await client.post('/v1/example', {
    order_id: 'learn-001',
    amount: '1.00'
  });
  console.log(JSON.stringify(result, null, 2));
} catch (error) {
  console.error(error.message);
  process.exitCode = 1;
}
