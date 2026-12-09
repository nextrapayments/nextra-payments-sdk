export class NextraPaymentsClient {
  constructor({ baseUrl, apiKey, apiSecret }) {
    if (!baseUrl || !apiKey) throw new Error('baseUrl and apiKey are required');
    this.baseUrl = baseUrl.replace(/\/$/, '');
    this.apiKey = apiKey;
    this.apiSecret = apiSecret;
  }

  async post(path, body = {}) {
    const response = await fetch(`${this.baseUrl}${path}`, {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        'Authorization': `Bearer ${this.apiKey}`,
        ...(this.apiSecret ? { 'X-NEXTRA-SECRET': this.apiSecret } : {})
      },
      body: JSON.stringify(body)
    });

    const text = await response.text();
    let data;
    try { data = JSON.parse(text); } catch { data = text; }
    if (!response.ok) throw new Error(`NEXTRA API ${response.status}: ${text}`);
    return data;
  }
}
