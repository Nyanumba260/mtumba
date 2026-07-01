<?php
require_once 'includes/db.php';
require_once 'includes/auth.php';
require_login();

$product_id = filter_var($_POST['product_id'] ?? '', FILTER_VALIDATE_INT);
$user_id = $_SESSION['user_id'];

if ($product_id) {
    $delete = 'DELETE FROM cart WHERE user_id = ? AND product_id = ?';
    $stmt = $conn->prepare($delete);
    $stmt->bind_param('ii', $user_id, $product_id);
    $stmt->execute();
}
redirect('cart.php');
exit;
