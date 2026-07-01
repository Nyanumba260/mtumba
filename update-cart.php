<?php
require_once 'includes/db.php';
require_once 'includes/auth.php';
require_login();

$product_id = filter_var($_POST['product_id'] ?? '', FILTER_VALIDATE_INT);
$quantity = max(0, filter_var($_POST['quantity'] ?? 1, FILTER_VALIDATE_INT));
$user_id = $_SESSION['user_id'];

if (!$product_id) {
    redirect('cart.php');
}

if ($quantity <= 0) {
    $delete = 'DELETE FROM cart WHERE user_id = ? AND product_id = ?';
    $stmt = $conn->prepare($delete);
    $stmt->bind_param('ii', $user_id, $product_id);
    $stmt->execute();
    redirect('cart.php');
}

$stock_query = 'SELECT stock_quantity FROM products WHERE id = ?';
$stmt = $conn->prepare($stock_query);
$stmt->bind_param('i', $product_id);
$stmt->execute();
$product = $stmt->get_result()->fetch_assoc();

if (!$product) {
    redirect('cart.php');
}

$quantity = min($quantity, max(1, $product['stock_quantity']));
$update = 'UPDATE cart SET quantity = ? WHERE user_id = ? AND product_id = ?';
$stmt = $conn->prepare($update);
$stmt->bind_param('iii', $quantity, $user_id, $product_id);
$stmt->execute();
redirect('cart.php');
exit;
