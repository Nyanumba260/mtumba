<?php
require_once 'includes/db.php';
require_once 'includes/auth.php';
require_login();

$user_id = $_SESSION['user_id'];
$message = null;

$cart_query = 'SELECT c.quantity, p.id AS product_id, p.name, p.price, p.stock_quantity FROM cart c JOIN products p ON c.product_id = p.id WHERE c.user_id = ?';
$stmt = $conn->prepare($cart_query);
$stmt->bind_param('i', $user_id);
$stmt->execute();
$result = $stmt->get_result();
$cart_items = $result->fetch_all(MYSQLI_ASSOC);

if (empty($cart_items)) {
    $message = ['type' => 'info', 'text' => 'Your cart is empty. Add products before checking out.'];
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && empty($message)) {
    $delivery_address = sanitize($_POST['delivery_address'] ?? '');
    $county = sanitize($_POST['county'] ?? '');
    $town = sanitize($_POST['town'] ?? '');
    $phone_number = sanitize($_POST['phone_number'] ?? '');
    $payment_method = sanitize($_POST['payment_method'] ?? 'cash_on_delivery');

    if (empty($delivery_address) || empty($county) || empty($town) || empty($phone_number)) {
        $message = ['type' => 'danger', 'text' => 'All shipping fields are required.'];
    } else {
        $total_amount = 0;
        foreach ($cart_items as $item) {
            if ($item['quantity'] > $item['stock_quantity']) {
                $message = ['type' => 'danger', 'text' => 'One or more items in your cart exceed available stock.'];
                break;
            }
            $total_amount += $item['price'] * $item['quantity'];
        }
    }

    if (empty($message)) {
        $conn->begin_transaction();
        try {
            $order_number = generate_order_number();
            $insert_order = 'INSERT INTO orders (user_id, order_number, total_amount, delivery_address, county, town, phone_number, payment_method, payment_status, order_status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)';
            $stmt = $conn->prepare($insert_order);
            $status = PAYMENT_STATUS_PENDING;
            $order_status = ORDER_STATUS_PENDING;
            $stmt->bind_param('isdsssssss', $user_id, $order_number, $total_amount, $delivery_address, $county, $town, $phone_number, $payment_method, $status, $order_status);
            $stmt->execute();
            $order_id = $stmt->insert_id;

            $item_stmt = $conn->prepare('INSERT INTO order_items (order_id, product_id, quantity, price) VALUES (?, ?, ?, ?)');
            $stock_stmt = $conn->prepare('UPDATE products SET stock_quantity = stock_quantity - ? WHERE id = ? AND stock_quantity >= ?');

            foreach ($cart_items as $item) {
                $item_stmt->bind_param('iiid', $order_id, $item['product_id'], $item['quantity'], $item['price']);
                $item_stmt->execute();
                $stock_stmt->bind_param('iii', $item['quantity'], $item['product_id'], $item['quantity']);
                $stock_stmt->execute();
                if ($stock_stmt->affected_rows === 0) {
                    throw new Exception('Insufficient stock for product ID ' . $item['product_id']);
                }
            }

            $delete_cart = 'DELETE FROM cart WHERE user_id = ?';
            $stmt = $conn->prepare($delete_cart);
            $stmt->bind_param('i', $user_id);
            $stmt->execute();
            $conn->commit();
            $message = ['type' => 'success', 'text' => 'Order placed successfully. Your order number is ' . htmlspecialchars($order_number) . '.'];
            $cart_items = [];
        } catch (Exception $e) {
            $conn->rollback();
            $message = ['type' => 'danger', 'text' => 'Failed to place order. Please try again.'];
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout - <?php echo SITE_NAME; ?></title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <main class="container" style="padding: 2rem 1rem;">
        <div class="section-title">
            <h1>Checkout</h1>
            <p>Complete your order details and place your order.</p>
        </div>

        <?php if ($message): ?>
            <div class="alert alert-<?php echo $message['type']; ?>">
                <?php echo htmlspecialchars($message['text']); ?>
            </div>
        <?php endif; ?>

        <?php if (empty($cart_items)): ?>
            <p>Your cart is empty. <a href="products.php">Browse products</a></p>
        <?php else: ?>
            <div class="grid grid-2" style="gap: 2rem;">
                <section style="background: var(--white); padding: 1.5rem; border-radius: var(--radius-lg); box-shadow: var(--shadow-lg);">
                    <h2>Order Summary</h2>
                    <ul style="list-style: none; padding: 0; margin: 0;">
                        <?php $order_total = 0; foreach ($cart_items as $item): $subtotal = $item['price'] * $item['quantity']; $order_total += $subtotal; ?>
                            <li style="display:flex;justify-content:space-between; padding:.75rem 0; border-bottom:1px solid var(--light-gray);">
                                <span><?php echo htmlspecialchars($item['name']); ?> x <?php echo $item['quantity']; ?></span>
                                <span><?php echo format_currency($subtotal); ?></span>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                    <div style="margin-top: 1rem; display:flex;justify-content:space-between;font-weight:700;">
                        <span>Total</span>
                        <span><?php echo format_currency($order_total); ?></span>
                    </div>
                </section>

                <section style="background: var(--white); padding: 1.5rem; border-radius: var(--radius-lg); box-shadow: var(--shadow-lg);">
                    <h2>Shipping & Payment</h2>
                    <form method="POST" style="display:grid;gap:1rem;">
                        <div class="form-group">
                            <label for="delivery_address">Delivery Address</label>
                            <input type="text" id="delivery_address" name="delivery_address" required value="<?php echo htmlspecialchars($_POST['delivery_address'] ?? ''); ?>">
                        </div>
                        <div class="form-group">
                            <label for="county">County</label>
                            <input type="text" id="county" name="county" required value="<?php echo htmlspecialchars($_POST['county'] ?? ''); ?>">
                        </div>
                        <div class="form-group">
                            <label for="town">Town</label>
                            <input type="text" id="town" name="town" required value="<?php echo htmlspecialchars($_POST['town'] ?? ''); ?>">
                        </div>
                        <div class="form-group">
                            <label for="phone_number">Phone Number</label>
                            <input type="text" id="phone_number" name="phone_number" required value="<?php echo htmlspecialchars($_POST['phone_number'] ?? ''); ?>">
                        </div>
                        <div class="form-group">
                            <label for="payment_method">Payment Method</label>
                            <select id="payment_method" name="payment_method">
                                <option value="cash_on_delivery" <?php if (($_POST['payment_method'] ?? '') === 'cash_on_delivery') echo 'selected'; ?>>Cash on Delivery</option>
                                <option value="mpesa" <?php if (($_POST['payment_method'] ?? '') === 'mpesa') echo 'selected'; ?>>M-Pesa</option>
                            </select>
                        </div>
                        <button type="submit" class="btn btn-primary">Place Order</button>
                    </form>
                </section>
            </div>
        <?php endif; ?>
    </main>
</body>
</html>
