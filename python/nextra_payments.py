from __future__ import annotations

import json
import os
from typing import Any
from urllib import request


class NextraPaymentsClient:
    def __init__(self, base_url: str, api_key: str, api_secret: str | None = None):
        if not base_url or not api_key:
            raise ValueError("base_url and api_key are required")
        self.base_url = base_url.rstrip("/")
        self.api_key = api_key
        self.api_secret = api_secret

    def post(self, path: str, body: dict[str, Any]) -> Any:
        headers = {
            "Content-Type": "application/json",
            "Authorization": f"Bearer {self.api_key}",
        }
        if self.api_secret:
            headers["X-NEXTRA-SECRET"] = self.api_secret

        req = request.Request(
            f"{self.base_url}{path}",
            data=json.dumps(body).encode("utf-8"),
            headers=headers,
            method="POST",
        )
        with request.urlopen(req) as response:
            return json.loads(response.read().decode("utf-8"))
