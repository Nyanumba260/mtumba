<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_admin();

$errors = [];
$success = null;
$categories = $conn->query('SELECT id, name FROM categories ORDER BY name')->fetch_all(MYSQLI_ASSOC);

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

    if (empty($name) || !$category_id || empty($gender) || empty($age_group) || $price === false || $stock_quantity === false) {
        $errors[] = 'Please fill in all required fields correctly.';
    }

    if (empty($errors)) {
        $insert = 'INSERT INTO products (category_id, name, description, gender, age_group, size, price, stock_quantity, condition, main_image, created_by, is_active) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, TRUE)';
        $stmt = $conn->prepare($insert);
        $created_by = $_SESSION['user_id'];
        $stmt->bind_param('isssssidssi', $category_id, $name, $description, $gender, $age_group, $size, $price, $stock_quantity, $condition, $main_image, $created_by);
        if ($stmt->execute()) {
            $success = 'Product created successfully.';
        } else {
            $errors[] = 'Failed to save product.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Product - <?php echo SITE_NAME; ?></title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <main class="container" style="padding: 2rem 1rem;">
        <div class="section-title">
            <h1>Add Product</h1>
            <p>Create a new product listing to display in the store.</p>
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
                <input type="text" id="name" name="name" value="<?php echo htmlspecialchars($_POST['name'] ?? ''); ?>" required>
            </div>
            <div class="form-group">
                <label for="description">Description</label>
                <textarea id="description" name="description"><?php echo htmlspecialchars($_POST['description'] ?? ''); ?></textarea>
            </div>
            <div class="form-group">
                <label for="category_id">Category</label>
                <select name="category_id" id="category_id" required>
                    <option value="">Select category</option>
                    <?php foreach ($categories as $category): ?>
                        <option value="<?php echo $category['id']; ?>" <?php if (($_POST['category_id'] ?? '') == $category['id']) echo 'selected'; ?>><?php echo htmlspecialchars($category['name']); ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label for="gender">Gender</label>
                <select id="gender" name="gender" required>
                    <option value="">Select gender</option>
                    <option value="boys" <?php if (($_POST['gender'] ?? '') === 'boys') echo 'selected'; ?>>Boys</option>
                    <option value="girls" <?php if (($_POST['gender'] ?? '') === 'girls') echo 'selected'; ?>>Girls</option>
                    <option value="unisex" <?php if (($_POST['gender'] ?? '') === 'unisex') echo 'selected'; ?>>Unisex</option>
                </select>
            </div>
            <div class="form-group">
                <label for="age_group">Age Group</label>
                <select id="age_group" name="age_group" required>
                    <option value="">Select age group</option>
                    <option value="newborn" <?php if (($_POST['age_group'] ?? '') === 'newborn') echo 'selected'; ?>>Newborn</option>
                    <option value="toddlers" <?php if (($_POST['age_group'] ?? '') === 'toddlers') echo 'selected'; ?>>Toddlers</option>
                    <option value="kids" <?php if (($_POST['age_group'] ?? '') === 'kids') echo 'selected'; ?>>Kids</option>
                    <option value="children" <?php if (($_POST['age_group'] ?? '') === 'children') echo 'selected'; ?>>Children</option>
                    <option value="teens" <?php if (($_POST['age_group'] ?? '') === 'teens') echo 'selected'; ?>>Teens</option>
                </select>
            </div>
            <div class="form-group">
                <label for="size">Size</label>
                <input type="text" id="size" name="size" value="<?php echo htmlspecialchars($_POST['size'] ?? ''); ?>">
            </div>
            <div class="form-group">
                <label for="price">Price</label>
                <input type="number" step="0.01" id="price" name="price" value="<?php echo htmlspecialchars($_POST['price'] ?? ''); ?>" required>
            </div>
            <div class="form-group">
                <label for="stock_quantity">Stock Quantity</label>
                <input type="number" id="stock_quantity" name="stock_quantity" value="<?php echo htmlspecialchars($_POST['stock_quantity'] ?? ''); ?>" required>
            </div>
            <div class="form-group">
                <label for="condition">Condition</label>
                <select id="condition" name="condition">
                    <option value="excellent" <?php if (($_POST['condition'] ?? '') === 'excellent') echo 'selected'; ?>>Excellent</option>
                    <option value="good" <?php if (($_POST['condition'] ?? '') === 'good') echo 'selected'; ?>>Good</option>
                    <option value="fair" <?php if (($_POST['condition'] ?? '') === 'fair') echo 'selected'; ?>>Fair</option>
                    <option value="acceptable" <?php if (($_POST['condition'] ?? '') === 'acceptable') echo 'selected'; ?>>Acceptable</option>
                </select>
            </div>
            <div class="form-group">
                <label for="main_image">Image filename</label>
                <input type="text" id="main_image" name="main_image" value="<?php echo htmlspecialchars($_POST['main_image'] ?? ''); ?>">
            </div>
            <button type="submit" class="btn btn-primary">Create Product</button>
        </form>
    </main>
</body>
</html>
