<?php
// api/auth/login.php
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../config/database.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    json_response(false, "Method not allowed");
}

if (!verify_csrf($_POST['csrf_token'] ?? '')) {
    json_response(false, "Invalid security token");
}

$email = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';

if (empty($email) || empty($password)) {
    json_response(false, "Email and Password are required");
}

$stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
$stmt->execute([$email]);
$user = $stmt->fetch();

if ($user && password_verify($password, $user['password'])) {
    if ($user['status'] === 'suspended') {
        json_response(false, "Your account has been suspended");
    } else {
        session_regenerate_id(true);
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_role'] = $user['role'];
        $_SESSION['user_name'] = $user['name'];

        $redirect = ($user['role'] === 'admin') ? '/admin/index.php' : '/dashboard/index.php';
        json_response(true, "Login successful", ['redirect' => $redirect]);
    }
} else {
    json_response(false, "Invalid email or password");
}
