<?php
// api/subscribe.php
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['error' => 'Method not allowed']);
    exit;
}

$raw = file_get_contents('php://input');
$json = json_decode($raw, true);
$data = is_array($json) ? $json : $_POST;

$email = filter_var(trim($data['email'] ?? ''), FILTER_VALIDATE_EMAIL);
$firstName = trim($data['first_name'] ?? '');
$phone = preg_replace('/[^0-9+]/', '', $data['phone'] ?? '');
$store = trim($data['store'] ?? 'Unknown');
$smsOptIn = !empty($data['sms_opt_in']) && $data['sms_opt_in'] !== 'false' ? 'yes' : 'no';

if (!$email) {
    http_response_code(400);
    echo json_encode(['error' => 'Please enter a valid email address.']);
    exit;
}

$apiKey = trim('eFffa-74ba86f0d3c26418ec1deb4acc4b7ae8-46a601536b9999ba126477c66d3c8a12');
$listId = trim('HZSHKZ');

// 1. Upsert contact with native fields + custom Property IDs
$payload = [
    'email' => $email,
    'list_id' => $listId,
];

if ($firstName !== '') {
    $payload['name'] = $firstName;
}

if ($phone !== '') {
    $payload['phone'] = $phone;
}

$payload['custom_fields'] = [
    'KawSw' => $store,
    'KawSy' => $smsOptIn,
    'KawSH' => 'Discountdown to Christmas 2026',
];

$ch = curl_init('https://cloudapi.mailercloud.com/v1/contacts/upsert');
curl_setopt_array($ch, [
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_POST => true,
    CURLOPT_POSTFIELDS => json_encode($payload),
    CURLOPT_HTTPHEADER => [
        'Content-Type: application/json',
        'Accept: application/json',
        'Authorization: ' . $apiKey,
    ],
    CURLOPT_TIMEOUT => 15,
]);

$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

if ($httpCode < 200 || $httpCode >= 300) {
    http_response_code(502);
    echo json_encode([
        'error' => 'Mailercloud upsert failed',
        'status' => $httpCode,
        'debug' => json_decode($response, true) ?? $response,
    ]);
    exit;
}

// 2. Attach contact to the specific list ID
$listCh = curl_init('https://cloudapi.mailercloud.com/v1/lists/' . urlencode($listId) . '/contacts');
curl_setopt_array($listCh, [
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_POST => true,
    CURLOPT_POSTFIELDS => json_encode(['emails' => [$email]]),
    CURLOPT_HTTPHEADER => [
        'Content-Type: application/json',
        'Accept: application/json',
        'Authorization: ' . $apiKey,
    ],
    CURLOPT_TIMEOUT => 15,
]);

$listResponse = curl_exec($listCh);
$listHttpCode = curl_getinfo($listCh, CURLINFO_HTTP_CODE);
curl_close($listCh);

echo json_encode([
    'success' => true,
    'upsert_status' => $httpCode,
    'list_attach_status' => $listHttpCode,
    'list_attach_debug' => json_decode($listResponse, true) ?? $listResponse,
]);

