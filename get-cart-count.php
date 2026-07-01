<?php
require_once 'includes/db.php';
require_once 'includes/auth.php';

header('Content-Type: application/json');
echo json_encode(['count' => get_cart_count()]);
exit;
