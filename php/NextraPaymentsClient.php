<?php

declare(strict_types=1);

final class NextraPaymentsClient
{
    public function __construct(
        private string $baseUrl,
        private string $apiKey,
        private ?string $apiSecret = null
    ) {
        if ($baseUrl === '' || $apiKey === '') {
            throw new InvalidArgumentException('baseUrl and apiKey are required');
        }
    }

    public function post(string $path, array $body): array
    {
        $headers = [
            'Content-Type: application/json',
            'Authorization: Bearer ' . $this->apiKey,
        ];
        if ($this->apiSecret !== null) {
            $headers[] = 'X-NEXTRA-SECRET: ' . $this->apiSecret;
        }

        $ch = curl_init(rtrim($this->baseUrl, '/') . $path);
        curl_setopt_array($ch, [
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => json_encode($body, JSON_THROW_ON_ERROR),
            CURLOPT_HTTPHEADER => $headers,
            CURLOPT_RETURNTRANSFER => true,
        ]);
        $response = curl_exec($ch);
        $status = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($response === false) {
            throw new RuntimeException('NEXTRA API request failed');
        }
        $decoded = json_decode($response, true, 512, JSON_THROW_ON_ERROR);
        if ($status >= 400) {
            throw new RuntimeException("NEXTRA API {$status}: {$response}");
        }
        return $decoded;
    }
}
