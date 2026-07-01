<?php
require_once 'includes/db.php';
require_once 'includes/auth.php';

$search = sanitize($_GET['search'] ?? '');
$gender = sanitize($_GET['gender'] ?? '');
$age_group = sanitize($_GET['age'] ?? '');
$category = sanitize($_GET['category'] ?? '');

$filters = [];
$params = [];
$types = '';
$filters[] = 'p.is_active = TRUE';

if ($search !== '') {
    $filters[] = '(p.name LIKE ? OR p.description LIKE ? OR c.name LIKE ?)';
    $term = '%' . $search . '%';
    $params[] = $term;
    $params[] = $term;
    $params[] = $term;
    $types .= 'sss';
}
if ($gender !== '') {
    $filters[] = 'p.gender = ?';
    $params[] = $gender;
    $types .= 's';
}
if ($age_group !== '') {
    $filters[] = 'p.age_group = ?';
    $params[] = $age_group;
    $types .= 's';
}
if ($category !== '') {
    $filters[] = 'c.name = ?';
    $params[] = $category;
    $types .= 's';
}

$query = 'SELECT p.*, c.name AS category_name FROM products p JOIN categories c ON p.category_id = c.id WHERE ' . implode(' AND ', $filters) . ' ORDER BY p.created_at DESC';
$stmt = $conn->prepare($query);
if ($stmt === false) {
    die('Failed to prepare query: ' . $conn->error);
}
if (!empty($params)) {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$result = $stmt->get_result();

$category_stmt = $conn->prepare('SELECT name FROM categories ORDER BY name');
$category_stmt->execute();
$category_result = $category_stmt->get_result();
$categories = $category_result->fetch_all(MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shop - <?php echo SITE_NAME; ?></title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <main class="container" style="padding: 2rem 1rem;">
        <div class="section-title">
            <h1>Shop</h1>
            <p>Browse our available items and add them to your cart.</p>
        </div>

        <form method="GET" style="margin-bottom: 1.5rem; display: grid; gap: 1rem; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));">
            <input type="search" name="search" placeholder="Search products" value="<?php echo htmlspecialchars($search); ?>">
            <select name="gender">
                <option value="">All genders</option>
                <option value="boys" <?php if ($gender === 'boys') echo 'selected'; ?>>Boys</option>
                <option value="girls" <?php if ($gender === 'girls') echo 'selected'; ?>>Girls</option>
                <option value="unisex" <?php if ($gender === 'unisex') echo 'selected'; ?>>Unisex</option>
            </select>
            <select name="age">
                <option value="">All ages</option>
                <option value="newborn" <?php if ($age_group === 'newborn') echo 'selected'; ?>>Newborn</option>
                <option value="toddlers" <?php if ($age_group === 'toddlers') echo 'selected'; ?>>Toddlers</option>
                <option value="kids" <?php if ($age_group === 'kids') echo 'selected'; ?>>Kids</option>
                <option value="children" <?php if ($age_group === 'children') echo 'selected'; ?>>Children</option>
                <option value="teens" <?php if ($age_group === 'teens') echo 'selected'; ?>>Teens</option>
            </select>
            <select name="category">
                <option value="">All categories</option>
                <?php foreach ($categories as $cat): ?>
                    <option value="<?php echo htmlspecialchars($cat['name']); ?>" <?php if ($category === $cat['name']) echo 'selected'; ?>><?php echo htmlspecialchars($cat['name']); ?></option>
                <?php endforeach; ?>
            </select>
            <button type="submit" class="btn btn-primary">Filter</button>
        </form>

        <?php if ($result && $result->num_rows > 0): ?>
            <div class="grid grid-4">
                <?php while ($product = $result->fetch_assoc()): ?>
                    <div class="card fade-in">
                        <div class="card-header">
                            <div class="product-image" style="background-color: var(--light-gray); display: flex; align-items: center; justify-content: center; height: 170px;">
                                <?php if (!empty($product['main_image'])): ?>
                                    <img src="assets/images/<?php echo htmlspecialchars($product['main_image']); ?>" alt="<?php echo htmlspecialchars($product['name']); ?>" style="max-height: 100%; max-width: 100%; object-fit: contain;">
                                <?php else: ?>
                                    <i class="fas fa-image" style="font-size: 3rem; color: var(--medium-gray);"></i>
                                <?php endif; ?>
                            </div>
                        </div>
                        <div class="card-body">
                            <h3 class="card-title"><?php echo htmlspecialchars($product['name']); ?></h3>
                            <p class="card-text"><?php echo htmlspecialchars(substr($product['description'], 0, 80)); ?>...</p>
                            <div class="card-price"><?php echo format_currency($product['price']); ?></div>
                            <p style="margin-top: .5rem; color: var(--text-light); font-size: .95rem;">Category: <?php echo htmlspecialchars($product['category_name']); ?></p>
                            <div class="card-footer" style="gap: .5rem; display: flex; flex-wrap: wrap; margin-top: 1rem;">
                                <a href="product-details.php?id=<?php echo $product['id']; ?>" class="btn btn-primary">View</a>
                                <?php if (is_logged_in()): ?>
                                    <a href="add-to-cart.php?product_id=<?php echo $product['id']; ?>" class="btn btn-outline">Add to Cart</a>
                                <?php else: ?>
                                    <a href="login.php" class="btn btn-outline">Login to Buy</a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
            </div>
        <?php else: ?>
            <p>No products match your search. Try a different filter.</p>
        <?php endif; ?>
    </main>
</body>
</html>
