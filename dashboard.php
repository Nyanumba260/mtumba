<?php
require_once 'includes/db.php';
require_once 'includes/auth.php';
require_login();
$user = get_current_user();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - <?php echo SITE_NAME; ?></title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <main class="container" style="padding: 4rem 1rem;">
        <h1>Dashboard</h1>
        <p>Welcome back, <?php echo htmlspecialchars($user['first_name'] ?? 'User'); ?>.</p>
        <p>Your dashboard is still being built.</p>
    </main>
</body>
</html>
