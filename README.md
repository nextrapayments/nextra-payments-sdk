# NEXTRA Payments SDK and API Development Project

Original API development examples and SDK-style clients for the NEXTRA Payments public API.

- Official documentation: https://www.nextrapayments.com/docs
- Official website: https://nextrapayments.com
- License: MIT

> Never commit API keys or webhook secrets. Use environment variables.

## Structure

- `docs/` — integration notes and documentation links
- `node/` — Node.js SDK-style client and example
- `python/` — Python SDK-style client and example
- `php/` — PHP SDK-style client and example
- `examples/webhook/` — webhook verification examples

## Configuration

Set these environment variables according to credentials issued by NEXTRA Payments:

```text
NEXTRA_API_KEY
NEXTRA_API_SECRET
NEXTRA_API_BASE_URL
NEXTRA_WEBHOOK_SECRET
```

`NEXTRA_API_BASE_URL` should be obtained from the official documentation; do not guess or hard-code production endpoints.

## Quick start

### Node.js

```bash
cd node
npm install
node example.js
```

### Python

```bash
cd python
python example.py
```

### PHP

```bash
cd php
php example.php
```

## API v1 and SDK availability

The official documentation provides API v1 and language resources. This repository does not claim that an unverified package name or installation command is official. Review the live documentation before production use.
