<?php
require_once __DIR__ . '/../function/function.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'] ?? '';
    $res = addCategoryPos($name);
    if ($res['success']) {
        header('Location: ../index.php?page=categories');
        exit;
    }
    echo 'Error: ' . htmlspecialchars($res['error_message'] ?? 'Unknown');
    exit;
}
http_response_code(405);
echo 'Method Not Allowed';


