<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_admin();

$product_id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);
if (!$product_id) {
    header('Location: manage-products.php');
    exit;
}

$errors = [];
$success = null;
$categories = $conn->query('SELECT id, name FROM categories ORDER BY name')->fetch_all(MYSQLI_ASSOC);
$product_stmt = $conn->prepare('SELECT * FROM products WHERE id = ?');
$product_stmt->bind_param('i', $product_id);
$product_stmt->execute();
$product = $product_stmt->get_result()->fetch_assoc();

if (!$product) {
    header('Location: manage-products.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = sanitize($_POST['name'] ?? '');
    $description = sanitize($_POST['description'] ?? '');
    $category_id = filter_var($_POST['category_id'] ?? '', FILTER_VALIDATE_INT);
    $gender = sanitize($_POST['gender'] ?? '');
    $age_group = sanitize($_POST['age_group'] ?? '');
    $size = sanitize($_POST['size'] ?? '');
    $price = filter_var($_POST['price'] ?? '', FILTER_VALIDATE_FLOAT);
    $stock_quantity = filter_var($_POST['stock_quantity'] ?? '', FILTER_VALIDATE_INT);
    $condition = sanitize($_POST['condition'] ?? 'excellent');
    $main_image = sanitize($_POST['main_image'] ?? '');
    $is_active = isset($_POST['is_active']) ? 1 : 0;

    if (empty($name) || !$category_id || empty($gender) || empty($age_group) || $price === false || $stock_quantity === false) {
        $errors[] = 'Please fill in all required fields correctly.';
    }

    if (empty($errors)) {
        $update = 'UPDATE products SET category_id = ?, name = ?, description = ?, gender = ?, age_group = ?, size = ?, price = ?, stock_quantity = ?, condition = ?, main_image = ?, is_active = ? WHERE id = ?';
        $stmt = $conn->prepare($update);
        $stmt->bind_param('isssssdissii', $category_id, $name, $description, $gender, $age_group, $size, $price, $stock_quantity, $condition, $main_image, $is_active, $product_id);
        if ($stmt->execute()) {
            $success = 'Product updated successfully.';
            $product = array_merge($product, [
                'category_id' => $category_id,
                'name' => $name,
                'description' => $description,
                'gender' => $gender,
                'age_group' => $age_group,
                'size' => $size,
                'price' => $price,
                'stock_quantity' => $stock_quantity,
                'condition' => $condition,
                'main_image' => $main_image,
                'is_active' => $is_active,
            ]);
        } else {
            $errors[] = 'Failed to update product.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Product - <?php echo SITE_NAME; ?></title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <main class="container" style="padding: 2rem 1rem;">
        <div class="section-title">
            <h1>Edit Product</h1>
            <p>Update the details for this product.</p>
        </div>

        <?php if ($success): ?>
            <div class="alert alert-success"><?php echo htmlspecialchars($success); ?></div>
        <?php endif; ?>
        <?php if ($errors): ?>
            <?php foreach ($errors as $error): ?>
                <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
            <?php endforeach; ?>
        <?php endif; ?>

        <form method="POST" style="display:grid;gap:1rem;max-width:700px;">
            <div class="form-group">
                <label for="name">Product Name</label>
                <input type="text" id="name" name="name" required value="<?php echo htmlspecialchars($_POST['name'] ?? $product['name']); ?>">
            </div>
            <div class="form-group">
                <label for="description">Description</label>
                <textarea id="description" name="description"><?php echo htmlspecialchars($_POST['description'] ?? $product['description']); ?></textarea>
            </div>
            <div class="form-group">
                <label for="category_id">Category</label>
                <select name="category_id" id="category_id" required>
                    <option value="">Select category</option>
                    <?php foreach ($categories as $category): $selected = (($_POST['category_id'] ?? $product['category_id']) == $category['id']); ?>
                        <option value="<?php echo $category['id']; ?>" <?php if ($selected) echo 'selected'; ?>><?php echo htmlspecialchars($category['name']); ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label for="gender">Gender</label>
                <select id="gender" name="gender" required>
                    <option value="">Select gender</option>
                    <?php $current = $_POST['gender'] ?? $product['gender']; ?>
                    <option value="boys" <?php if ($current === 'boys') echo 'selected'; ?>>Boys</option>
                    <option value="girls" <?php if ($current === 'girls') echo 'selected'; ?>>Girls</option>
                    <option value="unisex" <?php if ($current === 'unisex') echo 'selected'; ?>>Unisex</option>
                </select>
            </div>
            <div class="form-group">
                <label for="age_group">Age Group</label>
                <select id="age_group" name="age_group" required>
                    <?php $current_age = $_POST['age_group'] ?? $product['age_group']; ?>
                    <option value="">Select age group</option>
                    <option value="newborn" <?php if ($current_age === 'newborn') echo 'selected'; ?>>Newborn</option>
                    <option value="toddlers" <?php if ($current_age === 'toddlers') echo 'selected'; ?>>Toddlers</option>
                    <option value="kids" <?php if ($current_age === 'kids') echo 'selected'; ?>>Kids</option>
                    <option value="children" <?php if ($current_age === 'children') echo 'selected'; ?>>Children</option>
                    <option value="teens" <?php if ($current_age === 'teens') echo 'selected'; ?>>Teens</option>
                </select>
            </div>
            <div class="form-group">
                <label for="size">Size</label>
                <input type="text" id="size" name="size" value="<?php echo htmlspecialchars($_POST['size'] ?? $product['size']); ?>">
            </div>
            <div class="form-group">
                <label for="price">Price</label>
                <input type="number" step="0.01" id="price" name="price" required value="<?php echo htmlspecialchars($_POST['price'] ?? $product['price']); ?>">
            </div>
            <div class="form-group">
                <label for="stock_quantity">Stock Quantity</label>
                <input type="number" id="stock_quantity" name="stock_quantity" required value="<?php echo htmlspecialchars($_POST['stock_quantity'] ?? $product['stock_quantity']); ?>">
            </div>
            <div class="form-group">
                <label for="condition">Condition</label>
                <?php $current_condition = $_POST['condition'] ?? $product['condition']; ?>
                <select id="condition" name="condition">
                    <option value="excellent" <?php if ($current_condition === 'excellent') echo 'selected'; ?>>Excellent</option>
                    <option value="good" <?php if ($current_condition === 'good') echo 'selected'; ?>>Good</option>
                    <option value="fair" <?php if ($current_condition === 'fair') echo 'selected'; ?>>Fair</option>
                    <option value="acceptable" <?php if ($current_condition === 'acceptable') echo 'selected'; ?>>Acceptable</option>
                </select>
            </div>
            <div class="form-group">
                <label for="main_image">Image filename</label>
                <input type="text" id="main_image" name="main_image" value="<?php echo htmlspecialchars($_POST['main_image'] ?? $product['main_image']); ?>">
            </div>
            <div class="form-group" style="display:flex;align-items:center;gap:.75rem;">
                <input type="checkbox" id="is_active" name="is_active" value="1" <?php $active = $_POST['is_active'] ?? $product['is_active']; if ($active) echo 'checked'; ?>>
                <label for="is_active">Active</label>
            </div>
            <button type="submit" class="btn btn-primary">Update Product</button>
        </form>
    </main>
</body>
</html>
