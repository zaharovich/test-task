<?php
function env_load($file = __DIR__ . '/.env'): void {
    if (!file_exists($file)) return;
    $lines = file($file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($lines as $line) {
        if (str_starts_with(trim($line), '#')) continue;
        [$k, $v] = array_pad(explode('=', $line, 2), 2, '');
        $k = trim($k);
        $v = trim($v);
        if ($k !== '' && !array_key_exists($k, $_ENV)) {
            $_ENV[$k] = $v;
            putenv("$k=$v");
        }
    }
}
env_load();

date_default_timezone_set(getenv('APP_TZ') ?: 'UTC');

function env_get(string $key, ?string $default = null): ?string {
    $v = getenv($key);
    return $v === false ? $default : $v;
}

function crm_base(): string {
    return rtrim(env_get('CRM_BASE_URL', 'https://crm.belmar.pro/api/v1'), '/');
}

function crm_token(): string {
    $token = env_get('CRM_TOKEN', '');
    if (empty($token)) {
        throw new Exception('CRM_TOKEN не настроен в .env файле');
    }
    return $token;
}

function client_ip(): string {
    $keys = [
        'HTTP_CF_CONNECTING_IP',
        'HTTP_X_FORWARDED_FOR',
        'HTTP_X_REAL_IP',
        'REMOTE_ADDR'
    ];
    foreach ($keys as $k) {
        if (!empty($_SERVER[$k])) {
            $ip = $_SERVER[$k];
            if ($k === 'HTTP_X_FORWARDED_FOR') {
                $ip = trim(explode(',', $ip)[0]);
            }
            return $ip;
        }
    }
    return '0.0.0.0';
}

function landing_url(): string {
    $scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
    $host   = $_SERVER['HTTP_HOST'] ?? 'localhost';
    $uri    = $_SERVER['REQUEST_URI'] ?? '/';
    return "$scheme://$host$uri";
}

function fmt_dt(?string $dt): ?string {
    if (!$dt) return null;
    $dt = str_replace('T', ' ', $dt);
    if (strlen($dt) === 16) $dt .= ':00';
    return $dt;
}

function json_out($data, int $code = 200): void {
    http_response_code($code);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}