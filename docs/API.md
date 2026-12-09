# NEXTRA Payments API v1

Official documentation: https://www.nextrapayments.com/docs

This repository provides learning-oriented client wrappers. Verify every endpoint, field name, signature format, and authentication requirement against the official documentation before production use.

## Authentication

Use credentials supplied for your NEXTRA Payments account. Do not place live credentials in source files, issue payloads, screenshots, or commit history.

## Request

The clients in this repository send JSON `POST` requests and read the API base URL from `NEXTRA_API_BASE_URL`.

Example environment:

```text
NEXTRA_API_BASE_URL=https://api.example.invalid
NEXTRA_API_KEY=replace-me
NEXTRA_API_SECRET=replace-me
```

## Webhooks

Webhook verification must use the exact signing method and header names published in the official documentation. Rejected requests should never be retried blindly; replay protection should be implemented on top of signature verification.

## Security

- Store secrets in environment variables or a secret manager.
- Use HTTPS only.
- Verify webhook signatures using constant-time comparison.
- Validate all payload fields server-side.
- Log request identifiers, not secrets.

## Official resources

- Documentation: https://www.nextrapayments.com/docs
- Website: https://nextrapayments.com
