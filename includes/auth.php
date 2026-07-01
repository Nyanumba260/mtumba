<?php
/**
 * Authentication System
 * MTUMBA SHOP - Children's Second-Hand Clothes E-Commerce
 */

require_once __DIR__ . '/db.php';

/**
 * Register new user
 */
function register_user($first_name, $last_name, $email, $phone, $password, $confirm_password) {
    global $conn;
    
    // Validate inputs
    if (empty($first_name) || empty($last_name) || empty($email) || empty($password)) {
        return ['success' => false, 'message' => 'All fields are required'];
    }
    
    if (!validate_email($email)) {
        return ['success' => false, 'message' => 'Invalid email format'];
    }
    
    if (strlen($password) < 6) {
        return ['success' => false, 'message' => 'Password must be at least 6 characters'];
    }
    
    if ($password !== $confirm_password) {
        return ['success' => false, 'message' => 'Passwords do not match'];
    }
    
    // Check if email already exists
    $check_query = "SELECT id FROM users WHERE email = ?";
    $stmt = $conn->prepare($check_query);
    $stmt->bind_param('s', $email);
    $stmt->execute();
    if ($stmt->get_result()->num_rows > 0) {
        return ['success' => false, 'message' => 'Email already registered'];
    }
    $stmt->close();
    
    // Hash password
    $password_hash = hash_password($password);
    
    // Insert user
    $insert_query = "INSERT INTO users (first_name, last_name, email, phone, password_hash, role) VALUES (?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($insert_query);
    $role = ROLE_BUYER;
    $stmt->bind_param('ssssss', $first_name, $last_name, $email, $phone, $password_hash, $role);
    
    if ($stmt->execute()) {
        $user_id = $stmt->insert_id;
        log_activity("New user registered: $email", 'registration');
        return ['success' => true, 'message' => 'Registration successful', 'user_id' => $user_id];
    } else {
        return ['success' => false, 'message' => 'Registration failed: ' . $conn->error];
    }
    $stmt->close();
}

/**
 * Login user
 */
function login_user($email, $password, $remember_me = false) {
    global $conn;
    
    // Validate inputs
    if (empty($email) || empty($password)) {
        return ['success' => false, 'message' => 'Email and password are required'];
    }
    
    // Get user
    $query = "SELECT id, first_name, email, password_hash, role, is_active FROM users WHERE email = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param('s', $email);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows === 0) {
        return ['success' => false, 'message' => 'Invalid email or password'];
    }
    
    $user = $result->fetch_assoc();
    $stmt->close();
    
    // Check if user is active
    if (!$user['is_active']) {
        return ['success' => false, 'message' => 'Your account has been deactivated'];
    }
    
    // Verify password
    if (!verify_password($password, $user['password_hash'])) {
        return ['success' => false, 'message' => 'Invalid email or password'];
    }
    
    // Set session
    $_SESSION['user_id'] = $user['id'];
    $_SESSION['user_name'] = $user['first_name'];
    $_SESSION['user_email'] = $user['email'];
    $_SESSION['user_role'] = $user['role'];
    
    // Remember me
    if ($remember_me) {
        $token = bin2hex(random_bytes(32));
        setcookie('remember_token', $token, time() + (30 * 24 * 60 * 60), '/');
        // Store token in database for verification
    }
    
    log_activity("User logged in: $email", 'login');
    return ['success' => true, 'message' => 'Login successful', 'user_id' => $user['id'], 'role' => $user['role']];
}

/**
 * Logout user
 */
function logout_user() {
    if (is_logged_in()) {
        log_activity("User logged out", 'logout');
    }
    session_destroy();
    setcookie('remember_token', '', time() - 3600, '/');
    redirect(SITE_URL . '/');
}

/**
 * Google OAuth Login
 */
function google_oauth_login($google_id, $email, $first_name, $last_name, $picture) {
    global $conn;
    
    // Check if user exists
    $query = "SELECT id, role FROM users WHERE google_id = ? OR email = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param('ss', $google_id, $email);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        // User exists, login
        $user = $result->fetch_assoc();
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_role'] = $user['role'];
        log_activity("Google OAuth login: $email", 'oauth_login');
        return ['success' => true, 'message' => 'Login successful', 'user_id' => $user['id']];
    }
    
    $stmt->close();
    
    // Create new user
    $insert_query = "INSERT INTO users (first_name, last_name, email, google_id, profile_image, role) VALUES (?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($insert_query);
    $role = ROLE_BUYER;
    $stmt->bind_param('ssssss', $first_name, $last_name, $email, $google_id, $picture, $role);
    
    if ($stmt->execute()) {
        $user_id = $stmt->insert_id;
        $_SESSION['user_id'] = $user_id;
        $_SESSION['user_role'] = ROLE_BUYER;
        log_activity("New Google OAuth user: $email", 'oauth_registration');
        return ['success' => true, 'message' => 'Registration successful', 'user_id' => $user_id];
    } else {
        return ['success' => false, 'message' => 'Registration failed'];
    }
    $stmt->close();
}

/**
 * Request password reset
 */
function request_password_reset($email) {
    global $conn;
    
    // Check if email exists
    $query = "SELECT id FROM users WHERE email = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param('s', $email);
    $stmt->execute();
    
    if ($stmt->get_result()->num_rows === 0) {
        return ['success' => false, 'message' => 'Email not found'];
    }
    $stmt->close();
    
    // Generate reset token
    $token = bin2hex(random_bytes(32));
    $expiry = date('Y-m-d H:i:s', time() + 3600); // 1 hour
    
    // Store token (in real implementation, create a password_resets table)
    // For now, we'll just return the token
    
    log_activity("Password reset requested for: $email", 'password_reset');
    return ['success' => true, 'message' => 'Password reset link sent to email', 'token' => $token];
}

/**
 * Update user profile
 */
function update_profile($user_id, $first_name, $last_name, $phone, $address, $county, $town) {
    global $conn;
    
    $query = "UPDATE users SET first_name = ?, last_name = ?, phone = ?, address = ?, county = ?, town = ? WHERE id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param('ssssssi', $first_name, $last_name, $phone, $address, $county, $town, $user_id);
    
    if ($stmt->execute()) {
        log_activity("Profile updated for user: $user_id", 'profile_update');
        return ['success' => true, 'message' => 'Profile updated successfully'];
    } else {
        return ['success' => false, 'message' => 'Failed to update profile'];
    }
    $stmt->close();
}

/**
 * Change password
 */
function change_password($user_id, $current_password, $new_password, $confirm_password) {
    global $conn;
    
    if (empty($current_password) || empty($new_password)) {
        return ['success' => false, 'message' => 'All fields are required'];
    }
    
    if ($new_password !== $confirm_password) {
        return ['success' => false, 'message' => 'New passwords do not match'];
    }
    
    if (strlen($new_password) < 6) {
        return ['success' => false, 'message' => 'Password must be at least 6 characters'];
    }
    
    // Get current password hash
    $query = "SELECT password_hash FROM users WHERE id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param('i', $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();
    $stmt->close();
    
    if (!verify_password($current_password, $user['password_hash'])) {
        return ['success' => false, 'message' => 'Current password is incorrect'];
    }
    
    // Update password
    $new_hash = hash_password($new_password);
    $update_query = "UPDATE users SET password_hash = ? WHERE id = ?";
    $stmt = $conn->prepare($update_query);
    $stmt->bind_param('si', $new_hash, $user_id);
    
    if ($stmt->execute()) {
        log_activity("Password changed for user: $user_id", 'password_change');
        return ['success' => true, 'message' => 'Password changed successfully'];
    } else {
        return ['success' => false, 'message' => 'Failed to change password'];
    }
    $stmt->close();
}

?>
