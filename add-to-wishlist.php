<?php
require_once 'includes/db.php';
require_once 'includes/auth.php';
require_login();
header('Location: products.php');
exit;
