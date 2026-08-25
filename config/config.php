<?php
// config/config.php
session_start();

define('APP_NAME', 'PowerEarn');
define('APP_URL', 'http://localhost/power-earn'); // Change this in production
define('CURRENCY', '₹');

// CSRF Protection
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

function verify_csrf_token($token) {
    return hash_equals($_SESSION['csrf_token'], $token);
}

function redirect($path) {
    header("Location: " . APP_URL . $path);
    exit();
}

function is_logged_in() {
    return isset($_SESSION['user_id']);
}
?>
