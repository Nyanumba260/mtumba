<?php
require_once 'includes/db.php';
require_once 'includes/auth.php';

$product_id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);
if (!$product_id) {
    header('Location: products.php');
    exit;
}

$query = 'SELECT p.*, c.name AS category_name FROM products p JOIN categories c ON p.category_id = c.id WHERE p.id = ? AND p.is_active = TRUE';
$stmt = $conn->prepare($query);
$stmt->bind_param('i', $product_id);
$stmt->execute();
$result = $stmt->get_result();
$product = $result->fetch_assoc();

if (!$product) {
    header('Location: products.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($product['name']); ?> - <?php echo SITE_NAME; ?></title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <main class="container" style="padding: 2rem 1rem;">
        <div class="section-title">
            <h1><?php echo htmlspecialchars($product['name']); ?></h1>
            <p><?php echo htmlspecialchars($product['category_name']); ?> · <?php echo htmlspecialchars(ucfirst($product['gender'])); ?> · <?php echo htmlspecialchars(ucfirst($product['age_group'])); ?></p>
        </div>

        <div class="grid grid-2" style="align-items: start; gap: 2rem;">
            <div style="background: var(--white); padding: 1.5rem; border-radius: var(--radius-lg); box-shadow: var(--shadow-lg);">
                <?php if (!empty($product['main_image'])): ?>
                    <img src="assets/images/<?php echo htmlspecialchars($product['main_image']); ?>" alt="<?php echo htmlspecialchars($product['name']); ?>" style="width: 100%; height: auto; object-fit: contain;">
                <?php else: ?>
                    <div style="display:flex;align-items:center;justify-content:center;height:280px;background:var(--light-gray);color:var(--medium-gray);font-size:4rem;">
                        <i class="fas fa-image"></i>
                    </div>
                <?php endif; ?>
            </div>
            <div style="background: var(--white); padding: 1.5rem; border-radius: var(--radius-lg); box-shadow: var(--shadow-lg);">
                <div style="display:flex;justify-content:space-between;align-items:center; margin-bottom: 1rem;">
                    <div>
                        <div style="font-size: 1.5rem; font-weight: 700; margin-bottom: .5rem;"><?php echo format_currency($product['price']); ?></div>
                        <div style="color: var(--text-light);">Size: <?php echo htmlspecialchars($product['size'] ?: 'N/A'); ?> · Condition: <?php echo htmlspecialchars(ucfirst($product['condition'])); ?></div>
                    </div>
                    <span class="card-badge"><?php echo $product['stock_quantity'] > 0 ? 'In Stock' : 'Out of Stock'; ?></span>
                </div>

                <p style="margin-bottom: 1.5rem; line-height: 1.7;"><?php echo nl2br(htmlspecialchars($product['description'])); ?></p>
                <ul style="margin-bottom: 1.5rem; list-style: none; padding: 0; color: var(--text-light);">
                    <li><strong>Category:</strong> <?php echo htmlspecialchars($product['category_name']); ?></li>
                    <li><strong>Gender:</strong> <?php echo htmlspecialchars(ucfirst($product['gender'])); ?></li>
                    <li><strong>Age Group:</strong> <?php echo htmlspecialchars(ucfirst($product['age_group'])); ?></li>
                </ul>

                <?php if ($product['stock_quantity'] > 0): ?>
                    <?php if (is_logged_in()): ?>
                        <form method="POST" action="add-to-cart.php" style="display: grid; gap: 1rem;">
                            <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                            <div class="form-group">
                                <label for="quantity">Quantity</label>
                                <input id="quantity" name="quantity" type="number" min="1" max="<?php echo $product['stock_quantity']; ?>" value="1">
                            </div>
                            <button type="submit" class="btn btn-primary">Add to Cart</button>
                        </form>
                    <?php else: ?>
                        <a href="login.php" class="btn btn-primary">Login to add to cart</a>
                    <?php endif; ?>
                <?php else: ?>
                    <span class="btn btn-disabled">Out of stock</span>
                <?php endif; ?>
            </div>
        </div>
    </main>
</body>
</html>
