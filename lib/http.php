<?php
require_once __DIR__ . '/../config.php';

function post_json(string $url, array $payload, array $extraHeaders = [], int $timeout = 15): array {
    $ch = curl_init($url);
    $headers = array_merge([
        'Content-Type: application/json',
        'Accept: application/json',
        'token: ' . crm_token(),
    ], $extraHeaders);

    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POST           => true,
        CURLOPT_HTTPHEADER     => $headers,
        CURLOPT_POSTFIELDS     => json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
        CURLOPT_TIMEOUT        => $timeout,
    ]);

    $body = curl_exec($ch);
    $err  = curl_error($ch);
    $code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    if ($err) {return ['ok' => false, 'code' => 0, 'data' => null, 'error' => "cURL error: $err"];}
$json = json_decode($body, true);

    if ($json === null && json_last_error() !== JSON_ERROR_NONE) {
        return ['ok' => false, 'code' => $code, 'data' => $body, 'error' => 'Invalid JSON from CRM'];
    }

    return ['ok' => $code >= 200 && $code < 300, 'code' => $code, 'data' => $json, 'error' => null];
}