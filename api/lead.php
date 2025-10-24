<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../lib/http.php';

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200); exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    json_out(['status' => false, 'error' => 'Method not allowed'], 405);
}

$input = json_decode(file_get_contents('php://input'), true) ?? [];

// validation
$required = ['firstName','lastName','phone','email'];
$miss = [];
foreach ($required as $f) if (empty($input[$f])) $miss[] = $f;
if ($miss) json_out(['status' => false, 'error' => 'Отсутствуют обязательные поля: '.implode(', ', $miss)], 422);


if (!filter_var($input['email'], FILTER_VALIDATE_EMAIL)) {
    json_out(['status' => false, 'error' => 'Некорректный email адрес'], 422);
}


if (strlen($input['firstName']) < 2 || strlen($input['firstName']) > 50) {
    json_out(['status' => false, 'error' => 'Имя должно быть от 2 до 50 символов'], 422);
}

if (strlen($input['lastName']) < 2 || strlen($input['lastName']) > 50) {
    json_out(['status' => false, 'error' => 'Фамилия должна быть от 2 до 50 символов'], 422);
}

$input['firstName'] = htmlspecialchars(trim($input['firstName']), ENT_QUOTES, 'UTF-8');
$input['lastName'] = htmlspecialchars(trim($input['lastName']), ENT_QUOTES, 'UTF-8');
$input['phone'] = htmlspecialchars(trim($input['phone']), ENT_QUOTES, 'UTF-8');
$input['email'] = htmlspecialchars(trim($input['email']), ENT_QUOTES, 'UTF-8');

$payload = [
    'firstName'   => trim($input['firstName']),
    'lastName'    => trim($input['lastName']),
    'phone'       => str_replace(['(', ')', '-'], '', trim($input['phone'])),
    'email'       => trim($input['email']),
    'countryCode' => 'GB',
    'box_id'      => 28,
    'offer_id'    => 5,
    'landingUrl'  => $input['landingUrl'] ?? landing_url(),
    'ip'          => $input['ip'] ?? client_ip(),
    'password'    => 'qwerty12',
    'language'    => 'en',
];


$res = post_json(crm_base().'/addlead', $payload);

if (!$res['ok']) {
		json_out([
			'status' => false,
			'error'  => $res['error'] ?? ($res['data']['error'] ?? 'Request failed'),
			'code'   => $res['code'],
        'raw'    => $res['data'],
    ], 200);
}

json_out($res['data'], 200);