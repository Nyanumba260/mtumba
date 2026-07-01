<?php
require_once 'includes/db.php';
require_once 'includes/auth.php';
require_login();

$user_id = $_SESSION['user_id'];
$query = 'SELECT c.quantity, p.id AS product_id, p.name, p.price, p.stock_quantity, p.main_image FROM cart c JOIN products p ON c.product_id = p.id WHERE c.user_id = ?';
$stmt = $conn->prepare($query);
$stmt->bind_param('i', $user_id);
$stmt->execute();
$result = $stmt->get_result();
$cart_items = $result->fetch_all(MYSQLI_ASSOC);
$total_amount = 0;
foreach ($cart_items as $item) {
    $total_amount += $item['price'] * $item['quantity'];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shopping Cart - <?php echo SITE_NAME; ?></title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <main class="container" style="padding: 2rem 1rem;">
        <div class="section-title">
            <h1>Your Cart</h1>
            <p>Review your items before checkout.</p>
        </div>

        <?php if (count($cart_items) === 0): ?>
            <div class="alert alert-info">
                Your cart is empty. <a href="products.php">Browse products</a>
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Product</th>
                            <th>Price</th>
                            <th>Quantity</th>
                            <th>Total</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($cart_items as $item): ?>
                            <tr>
                                <td>
                                    <a href="product-details.php?id=<?php echo $item['product_id']; ?>"><?php echo htmlspecialchars($item['name']); ?></a>
                                </td>
                                <td><?php echo format_currency($item['price']); ?></td>
                                <td>
                                    <form method="POST" action="update-cart.php" style="display:flex;gap:.5rem; align-items:center;">
                                        <input type="hidden" name="product_id" value="<?php echo $item['product_id']; ?>">
                                        <input type="number" name="quantity" value="<?php echo $item['quantity']; ?>" min="1" max="<?php echo max(1, $item['stock_quantity']); ?>" style="width: 80px;">
                                        <button type="submit" class="btn btn-outline">Update</button>
                                    </form>
                                </td>
                                <td><?php echo format_currency($item['price'] * $item['quantity']); ?></td>
                                <td>
                                    <form method="POST" action="remove-from-cart.php">
                                        <input type="hidden" name="product_id" value="<?php echo $item['product_id']; ?>">
                                        <button type="submit" class="btn btn-danger">Remove</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap; gap:1rem; margin-top:2rem;">
                <div>
                    <h3>Order Summary</h3>
                    <p>Total: <strong><?php echo format_currency($total_amount); ?></strong></p>
                </div>
                <a href="checkout.php" class="btn btn-primary">Proceed to Checkout</a>
            </div>
        <?php endif; ?>
    </main>
</body>
</html>
