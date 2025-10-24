<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../lib/http.php';

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    json_out(['status' => false, 'error' => 'Method not allowed'], 405);
}

$input = json_decode(file_get_contents('php://input'), true) ?? [];
$dateFrom = fmt_dt($input['date_from'] ?? null);
$dateTo   = fmt_dt($input['date_to'] ?? null);

$payload = [
    'date_from' => $dateFrom ?: date('Y-m-d 00:00:00', strtotime('-7 days')),
    'date_to'   => $dateTo ?: date('Y-m-d 23:59:59'),
    'page'      => (int)($input['page'] ?? 0),
    'limit'     => (int)($input['limit'] ?? 100),
];

$res = post_json(crm_base() . '/getstatuses', $payload);

if (!$res['ok']) {
    json_out([
        'status' => false,
        'error'  => $res['error'] ?? ($res['data']['error'] ?? 'Request failed'),
        'code'   => $res['code'],
        'raw'    => $res['data'],
    ], 200);
}

json_out($res['data'], 200);