<?php
/**
 * MTUMBA SHOP - Login Page
 */

require_once 'includes/db.php';
require_once 'includes/auth.php';

// Handle login form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = sanitize($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $remember_me = isset($_POST['remember_me']);
    
    $result = login_user($email, $password, $remember_me);
    
    if ($result['success']) {
        header('Location: ' . SITE_URL . '/dashboard.php');
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - <?php echo SITE_NAME; ?></title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
</head>
<body>
    <!-- Header -->
    <header>
        <div class="header-container">
            <a href="index.php" class="logo">
                <div class="logo-icon">
                    <i class="fas fa-child"></i>
                </div>
                <span><?php echo SITE_NAME; ?></span>
            </a>
        </div>
    </header>

    <!-- Login Form -->
    <section class="container" style="padding: var(--spacing-2xl) var(--spacing-lg); display: flex; justify-content: center; align-items: center; min-height: 60vh;">
        <div style="width: 100%; max-width: 400px; background-color: var(--white); padding: var(--spacing-2xl); border-radius: var(--radius-lg); box-shadow: var(--shadow-lg);">
            <h2 style="text-align: center; margin-bottom: var(--spacing-lg);">Login to Your Account</h2>
            
            <?php if (isset($result) && !$result['success']): ?>
                <div class="alert alert-danger">
                    <i class="fas fa-exclamation-circle"></i>
                    <?php echo htmlspecialchars($result['message']); ?>
                </div>
            <?php endif; ?>
            
            <form method="POST">
                <div class="form-group">
                    <label for="email">Email Address</label>
                    <input type="email" id="email" name="email" required placeholder="your@email.com">
                </div>
                
                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" required placeholder="••••••••">
                </div>
                
                <div class="form-group">
                    <label>
                        <input type="checkbox" name="remember_me"> Remember me
                    </label>
                </div>
                
                <button type="submit" class="btn btn-primary btn-block btn-large" style="margin-bottom: var(--spacing-lg);">
                    <i class="fas fa-sign-in-alt"></i> Login
                </button>
            </form>
            
            <div style="text-align: center; margin-bottom: var(--spacing-lg);">
                <a href="forgot-password.php" style="color: var(--text-light);">Forgot Password?</a>
            </div>
            
            <div style="border-top: 1px solid var(--medium-gray); padding-top: var(--spacing-lg); margin-bottom: var(--spacing-lg);">
                <button class="btn btn-outline btn-block" style="margin-bottom: var(--spacing-md);">
                    <i class="fab fa-google"></i> Continue with Google
                </button>
            </div>
            
            <p style="text-align: center; color: var(--text-light);">
                Don't have an account? <a href="register.php">Register here</a>
            </p>
        </div>
    </section>

    <!-- Footer -->
    <footer>
        <div class="footer-bottom">
            <p>&copy; 2024 <?php echo SITE_NAME; ?>. All rights reserved.</p>
        </div>
    </footer>

    <script src="assets/js/script.js"></script>
</body>
</html>
