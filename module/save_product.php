<?php
require_once __DIR__ . '/../function/function.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'] ?? '';
    $price = $_POST['price'] ?? '0';
    $category_id = isset($_POST['category_id']) && $_POST['category_id'] !== '' ? (int)$_POST['category_id'] : null;
    $res = addProductPos($name, $price, $category_id);
    if ($res['success']) {
        header('Location: ../index.php?page=products');
        exit;
    }
    echo 'Error: ' . htmlspecialchars($res['error_message'] ?? 'Unknown');
    exit;
}
http_response_code(405);
echo 'Method Not Allowed';


