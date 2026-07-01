<?php
/**
 * Database Connection Configuration
 * MTUMBA SHOP - Children's Second-Hand Clothes E-Commerce
 */

// Database Configuration
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'mtumba_shop');

// Create connection
$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Set charset to utf8
$conn->set_charset("utf8mb4");

// Error reporting
error_reporting(E_ALL);
ini_set('display_errors', 0);
ini_set('log_errors', 1);
ini_set('error_log', __DIR__ . '/../logs/error.log');

// Create logs directory if it doesn't exist
if (!is_dir(__DIR__ . '/../logs')) {
    mkdir(__DIR__ . '/../logs', 0755, true);
}

// Constants
define('SITE_URL', 'http://localhost/mtumba_shop');
define('SITE_NAME', 'MTUMBA SHOP');
define('SITE_DESCRIPTION', 'Children\'s Second-Hand Clothes E-Commerce Platform');

// User Roles
define('ROLE_BUYER', 'buyer');
define('ROLE_ADMIN', 'admin');

// Order Status
define('ORDER_STATUS_PENDING', 'pending');
define('ORDER_STATUS_PROCESSING', 'processing');
define('ORDER_STATUS_SHIPPED', 'shipped');
define('ORDER_STATUS_DELIVERED', 'delivered');
define('ORDER_STATUS_CANCELLED', 'cancelled');

// Payment Status
define('PAYMENT_STATUS_PENDING', 'pending');
define('PAYMENT_STATUS_COMPLETED', 'completed');
define('PAYMENT_STATUS_FAILED', 'failed');

// Payment Methods
define('PAYMENT_METHOD_MPESA', 'mpesa');
define('PAYMENT_METHOD_COD', 'cash_on_delivery');

// Google OAuth Configuration
define('GOOGLE_CLIENT_ID', 'YOUR_GOOGLE_CLIENT_ID_HERE');
define('GOOGLE_CLIENT_SECRET', 'YOUR_GOOGLE_CLIENT_SECRET_HERE');
define('GOOGLE_REDIRECT_URI', SITE_URL . '/auth/google-callback.php');

// M-Pesa Configuration
define('MPESA_CONSUMER_KEY', 'YOUR_MPESA_CONSUMER_KEY');
define('MPESA_CONSUMER_SECRET', 'YOUR_MPESA_CONSUMER_SECRET');
define('MPESA_SHORTCODE', 'YOUR_MPESA_SHORTCODE');
define('MPESA_PASSKEY', 'YOUR_MPESA_PASSKEY');
define('MPESA_ENVIRONMENT', 'sandbox'); // 'sandbox' or 'production'

// Session Configuration
session_start();
ini_set('session.gc_maxlifetime', 86400); // 24 hours
ini_set('session.cookie_lifetime', 86400);

// CSRF Token Generation
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// Helper Functions

/**
 * Sanitize input data
 */
function sanitize($data) {
    global $conn;
    return $conn->real_escape_string(htmlspecialchars(trim($data)));
}

/**
 * Validate email
 */
function validate_email($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL);
}

/**
 * Hash password
 */
function hash_password($password) {
    return password_hash($password, PASSWORD_BCRYPT);
}

/**
 * Verify password
 */
function verify_password($password, $hash) {
    return password_verify($password, $hash);
}

/**
 * Check if user is logged in
 */
function is_logged_in() {
    return isset($_SESSION['user_id']) && !empty($_SESSION['user_id']);
}

/**
 * Get current user
 */
function get_current_user() {
    global $conn;
    if (!is_logged_in()) {
        return null;
    }
    $user_id = $_SESSION['user_id'];
    $query = "SELECT * FROM users WHERE id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param('i', $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    return $result->fetch_assoc();
}

/**
 * Check user role
 */
function check_role($required_role) {
    if (!is_logged_in()) {
        return false;
    }
    return $_SESSION['user_role'] === $required_role;
}

/**
 * Require login
 */
function require_login() {
    if (!is_logged_in()) {
        header('Location: ' . SITE_URL . '/login.php');
        exit;
    }
}

/**
 * Require admin
 */
function require_admin() {
    if (!is_logged_in() || !check_role(ROLE_ADMIN)) {
        header('Location: ' . SITE_URL . '/');
        exit;
    }
}

/**
 * Redirect to URL
 */
function redirect($url) {
    header('Location: ' . $url);
    exit;
}

/**
 * Format currency
 */
function format_currency($amount) {
    return 'KES ' . number_format($amount, 2);
}

/**
 * Generate order number
 */
function generate_order_number() {
    return 'ORD-' . date('Ymd') . '-' . strtoupper(bin2hex(random_bytes(4)));
}

/**
 * Get cart count
 */
function get_cart_count() {
    global $conn;
    if (!is_logged_in()) {
        return 0;
    }
    $user_id = $_SESSION['user_id'];
    $query = "SELECT COUNT(*) as count FROM cart WHERE user_id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param('i', $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();
    return $row['count'];
}

/**
 * Get cart total
 */
function get_cart_total() {
    global $conn;
    if (!is_logged_in()) {
        return 0;
    }
    $user_id = $_SESSION['user_id'];
    $query = "SELECT SUM(p.price * c.quantity) as total FROM cart c JOIN products p ON c.product_id = p.id WHERE c.user_id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param('i', $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();
    return $row['total'] ?? 0;
}

/**
 * Log activity
 */
function log_activity($message, $type = 'info') {
    $log_file = __DIR__ . '/../logs/activity.log';
    $timestamp = date('Y-m-d H:i:s');
    $user_id = is_logged_in() ? $_SESSION['user_id'] : 'guest';
    $log_message = "[$timestamp] [$type] [User: $user_id] $message\n";
    file_put_contents($log_file, $log_message, FILE_APPEND);
}

?>
