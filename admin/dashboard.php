<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_admin();

$count_users = $conn->query('SELECT COUNT(*) AS total FROM users')->fetch_assoc()['total'];
$count_products = $conn->query('SELECT COUNT(*) AS total FROM products')->fetch_assoc()['total'];
$count_orders = $conn->query('SELECT COUNT(*) AS total FROM orders')->fetch_assoc()['total'];
$count_pending = $conn->query("SELECT COUNT(*) AS total FROM orders WHERE order_status = 'pending'")->fetch_assoc()['total'];
$recent_orders = $conn->query('SELECT o.order_number, o.total_amount, o.order_status, u.first_name, u.last_name, o.created_at FROM orders o JOIN users u ON o.user_id = u.id ORDER BY o.created_at DESC LIMIT 5');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - <?php echo SITE_NAME; ?></title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <main class="container" style="padding: 2rem 1rem;">
        <div class="section-title">
            <h1>Admin Dashboard</h1>
            <p>Manage shop activity, users, products, and orders.</p>
        </div>

        <div class="grid grid-4" style="margin-bottom: 2rem;">
            <div class="card">
                <div class="card-body">
                    <h3>Total Users</h3>
                    <p><?php echo $count_users; ?></p>
                </div>
            </div>
            <div class="card">
                <div class="card-body">
                    <h3>Total Products</h3>
                    <p><?php echo $count_products; ?></p>
                </div>
            </div>
            <div class="card">
                <div class="card-body">
                    <h3>Total Orders</h3>
                    <p><?php echo $count_orders; ?></p>
                </div>
            </div>
            <div class="card">
                <div class="card-body">
                    <h3>Pending Orders</h3>
                    <p><?php echo $count_pending; ?></p>
                </div>
            </div>
        </div>

        <section style="background: var(--white); padding: 1.5rem; border-radius: var(--radius-lg); box-shadow: var(--shadow-lg);">
            <h2>Recent Orders</h2>
            <?php if ($recent_orders->num_rows > 0): ?>
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Order #</th>
                                <th>Customer</th>
                                <th>Total</th>
                                <th>Status</th>
                                <th>Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($order = $recent_orders->fetch_assoc()): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($order['order_number']); ?></td>
                                    <td><?php echo htmlspecialchars($order['first_name'] . ' ' . $order['last_name']); ?></td>
                                    <td><?php echo format_currency($order['total_amount']); ?></td>
                                    <td><?php echo htmlspecialchars(ucfirst($order['order_status'])); ?></td>
                                    <td><?php echo htmlspecialchars($order['created_at']); ?></td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <p>No recent orders yet.</p>
            <?php endif; ?>
        </section>
    </main>
</body>
</html>
