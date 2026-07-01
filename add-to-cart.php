<?php
require_once 'includes/db.php';
require_once 'includes/auth.php';
require_login();

$product_id = filter_var($_REQUEST['product_id'] ?? '', FILTER_VALIDATE_INT);
$quantity = max(1, filter_var($_REQUEST['quantity'] ?? 1, FILTER_VALIDATE_INT));

if (!$product_id) {
    redirect('products.php');
}

$product_query = 'SELECT id, stock_quantity, is_active FROM products WHERE id = ?';
$stmt = $conn->prepare($product_query);
$stmt->bind_param('i', $product_id);
$stmt->execute();
$product_result = $stmt->get_result();
$product = $product_result->fetch_assoc();

if (!$product || !$product['is_active'] || $product['stock_quantity'] < 1) {
    redirect('product-details.php?id=' . $product_id);
}

$quantity = min($quantity, $product['stock_quantity']);
$user_id = $_SESSION['user_id'];
$cart_check = 'SELECT quantity FROM cart WHERE user_id = ? AND product_id = ?';
$stmt = $conn->prepare($cart_check);
$stmt->bind_param('ii', $user_id, $product_id);
$stmt->execute();
$existing = $stmt->get_result()->fetch_assoc();

if ($existing) {
    $new_quantity = min($existing['quantity'] + $quantity, $product['stock_quantity']);
    $update = 'UPDATE cart SET quantity = ? WHERE user_id = ? AND product_id = ?';
    $stmt = $conn->prepare($update);
    $stmt->bind_param('iii', $new_quantity, $user_id, $product_id);
    $stmt->execute();
} else {
    $insert = 'INSERT INTO cart (user_id, product_id, quantity) VALUES (?, ?, ?)';
    $stmt = $conn->prepare($insert);
    $stmt->bind_param('iii', $user_id, $product_id, $quantity);
    $stmt->execute();
}

if (!empty($_SERVER['HTTP_REFERER'])) {
    header('Location: ' . $_SERVER['HTTP_REFERER']);
} else {
    redirect('cart.php');
}
exit;
