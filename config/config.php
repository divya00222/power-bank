<?php
// config/config.php
session_start();

define('APP_NAME', 'PowerEarn');
define('APP_URL', ''); // Change this in production
define('CURRENCY', '₹');

require_once __DIR__ . '/../includes/functions.php';

// CSRF Protection
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
?>
