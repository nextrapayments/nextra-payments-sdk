import json
import os
import urllib.request

from nextra_payments import NextraPaymentsClient

client = NextraPaymentsClient(
    base_url=os.environ.get("NEXTRA_API_BASE_URL", ""),
    api_key=os.environ.get("NEXTRA_API_KEY", ""),
    api_secret=os.environ.get("NEXTRA_API_SECRET"),
)

result = client.post("/v1/example", {
    "order_id": "learn-001",
    "amount": "1.00",
})
print(json.dumps(result, indent=2))
