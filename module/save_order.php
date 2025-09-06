<?php
require_once __DIR__ . '/../function/function.php';
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'error' => 'Method Not Allowed']);
    exit;
}

$raw = file_get_contents('php://input');
$payload = json_decode($raw, true);
if (!is_array($payload)) { echo json_encode(['success' => false, 'error' => 'Invalid JSON']); exit; }
$items = $payload['items'] ?? [];
$paid_amount = isset($payload['paid_amount']) ? (float)$payload['paid_amount'] : 0;
$note = $payload['note'] ?? '';

$res = createOrderPos($items, $paid_amount, $note);
echo json_encode($res);
exit;


