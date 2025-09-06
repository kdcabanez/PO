<?php
// function/function.php

// Database connection
function dbConnect() {
    $host = "localhost";   // DB host
    $user = "root";        // DB username
    $pass = "";            // DB password
    $dbname = "pos_coffee"; // DB name

    $conn = mysqli_connect($host, $user, $pass, $dbname);

    if (!$conn) {
        die("Connection failed: " . mysqli_connect_error());
    }
    return $conn;
}

// POS: Categories
function getAllCategories() {
    $conn = dbConnect();
    $result = mysqli_query($conn, "SELECT id, name FROM categories ORDER BY name ASC");
    $rows = [];
    while ($row = mysqli_fetch_assoc($result)) { $rows[] = $row; }
    mysqli_close($conn);
    return $rows;
}

function addCategoryPos($name) {
    $conn = dbConnect();
    $name = trim($name);
    if ($name === '') { mysqli_close($conn); return [ 'success' => false, 'error_message' => 'Category name required' ]; }
    $stmt = mysqli_prepare($conn, "INSERT INTO categories (name) VALUES (?)");
    if (!$stmt) { $err = mysqli_error($conn); mysqli_close($conn); return [ 'success' => false, 'error_message' => $err ]; }
    mysqli_stmt_bind_param($stmt, "s", $name);
    $ok = mysqli_stmt_execute($stmt);
    if ($ok) { $id = mysqli_insert_id($conn); mysqli_stmt_close($stmt); mysqli_close($conn); return [ 'success' => true, 'id' => $id ]; }
    $err = mysqli_error($conn); mysqli_stmt_close($stmt); mysqli_close($conn); return [ 'success' => false, 'error_message' => $err ];
}

// POS: Products
function getAllProducts() {
    $conn = dbConnect();
    $sql = "SELECT p.id, p.name, p.price, p.category_id, c.name AS category_name FROM products p LEFT JOIN categories c ON c.id = p.category_id ORDER BY p.name ASC";
    $result = mysqli_query($conn, $sql);
    $rows = [];
    while ($row = mysqli_fetch_assoc($result)) { $rows[] = $row; }
    mysqli_close($conn);
    return $rows;
}

function addProductPos($name, $price, $category_id = null) {
    $conn = dbConnect();
    $name = trim($name);
    $price = (float)$price;
    $category_id = $category_id !== null ? (int)$category_id : null;
    if ($name === '' || $price < 0) { mysqli_close($conn); return [ 'success' => false, 'error_message' => 'Invalid name or price' ]; }
    if ($category_id === 0) { $category_id = null; }
    $stmt = mysqli_prepare($conn, "INSERT INTO products (name, price, category_id) VALUES (?, ?, ?)");
    if (!$stmt) { $err = mysqli_error($conn); mysqli_close($conn); return [ 'success' => false, 'error_message' => $err ]; }
    if ($category_id === null) { $null = null; mysqli_stmt_bind_param($stmt, "sdi", $name, $price, $null); }
    else { mysqli_stmt_bind_param($stmt, "sdi", $name, $price, $category_id); }
    $ok = mysqli_stmt_execute($stmt);
    if ($ok) { $id = mysqli_insert_id($conn); mysqli_stmt_close($stmt); mysqli_close($conn); return [ 'success' => true, 'id' => $id ]; }
    $err = mysqli_error($conn); mysqli_stmt_close($stmt); mysqli_close($conn); return [ 'success' => false, 'error_message' => $err ];
}

// POS: Orders
function createOrderPos($items, $paid_amount = 0, $note = '') {
    // $items: array of [product_id, quantity]
    $conn = dbConnect();
    mysqli_begin_transaction($conn);
    try {
        $total = 0.0;
        // Price lookup and total calc
        foreach ($items as $item) {
            $pid = (int)$item['product_id'];
            $qty = max(1, (int)$item['quantity']);
            $res = mysqli_query($conn, "SELECT price FROM products WHERE id = " . $pid . " LIMIT 1");
            $row = $res ? mysqli_fetch_assoc($res) : null;
            if (!$row) { throw new Exception('Product not found: ' . $pid); }
            $price = (float)$row['price'];
            $total += $price * $qty;
        }

        $stmt = mysqli_prepare($conn, "INSERT INTO orders (total_amount, paid_amount, note) VALUES (?, ?, ?)");
        if (!$stmt) { throw new Exception(mysqli_error($conn)); }
        mysqli_stmt_bind_param($stmt, "dds", $total, $paid_amount, $note);
        if (!mysqli_stmt_execute($stmt)) { throw new Exception(mysqli_error($conn)); }
        $order_id = mysqli_insert_id($conn);
        mysqli_stmt_close($stmt);

        $stmtItem = mysqli_prepare($conn, "INSERT INTO order_items (order_id, product_id, quantity, price) VALUES (?, ?, ?, ?)");
        if (!$stmtItem) { throw new Exception(mysqli_error($conn)); }
        foreach ($items as $item) {
            $pid = (int)$item['product_id'];
            $qty = max(1, (int)$item['quantity']);
            $res = mysqli_query($conn, "SELECT price FROM products WHERE id = " . $pid . " LIMIT 1");
            $row = $res ? mysqli_fetch_assoc($res) : null;
            $price = (float)($row ? $row['price'] : 0);
            mysqli_stmt_bind_param($stmtItem, "iiid", $order_id, $pid, $qty, $price);
            if (!mysqli_stmt_execute($stmtItem)) { throw new Exception(mysqli_error($conn)); }
        }
        mysqli_stmt_close($stmtItem);

        mysqli_commit($conn);
        mysqli_close($conn);
        return [ 'success' => true, 'order_id' => $order_id, 'total' => $total ];
    } catch (Exception $e) {
        mysqli_rollback($conn);
        $msg = $e->getMessage();
        mysqli_close($conn);
        return [ 'success' => false, 'error_message' => $msg ];
    }
}

// Fetch all rows
function fetchAll($query) {
    $conn = dbConnect();
    $result = mysqli_query($conn, $query);
    $data = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $data[] = $row;
    }
    mysqli_close($conn);
    return $data;
}
