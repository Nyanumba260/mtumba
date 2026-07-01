<?php
require_once 'includes/db.php';
$result = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = sanitize($_POST['email'] ?? '');
    if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $result = ['success' => true, 'message' => 'If that email exists, a password reset link will be sent.'];
    } else {
        $result = ['success' => false, 'message' => 'Please enter a valid email address.'];
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forgot Password - <?php echo SITE_NAME; ?></title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <main class="container" style="padding: 4rem 1rem; text-align: center;">
        <h1>Forgot Password</h1>
        <?php if ($result !== null): ?>
            <div class="alert <?php echo $result['success'] ? 'alert-success' : 'alert-danger'; ?>">
                <?php echo htmlspecialchars($result['message']); ?>
            </div>
        <?php endif; ?>
        <form method="POST" style="max-width: 420px; margin: 0 auto;">
            <div class="form-group">
                <label for="email">Email address</label>
                <input type="email" id="email" name="email" required>
            </div>
            <button class="btn btn-primary btn-block" type="submit">Send Reset Link</button>
        </form>
        <p style="margin-top: 1.5rem;"><a href="login.php">Back to login</a></p>
    </main>
</body>
</html>
