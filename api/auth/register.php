<?php
// api/auth/register.php
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../config/database.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    json_response(false, "Method not allowed");
}

if (!verify_csrf($_POST['csrf_token'] ?? '')) {
    json_response(false, "Invalid security token");
}

$name = sanitize($_POST['name'] ?? '');
$email = sanitize($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';
$referral_code = sanitize($_POST['referral_code'] ?? '');

if (empty($name) || empty($email) || empty($password)) {
    json_response(false, "All fields are required");
}

// Check if email exists
$stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
$stmt->execute([$email]);
if ($stmt->fetch()) {
    json_response(false, "Email already registered");
}

$hashed_password = password_hash($password, PASSWORD_DEFAULT);
$role = 'member';
$status = 'active';

$stmt = $pdo->prepare("INSERT INTO users (name, email, password, role, status, referred_by) VALUES (?, ?, ?, ?, ?, ?)");
$success = $stmt->execute([$name, $email, $hashed_password, $role, $status, $referral_code]);

if ($success) {
    $user_id = $pdo->lastInsertId();
    // Add notification
    add_notification($pdo, $user_id, "Welcome to PowerEarn!", "Thank you for joining our platform. Start your journey by exploring our investment plans.", "success");
    
    json_response(true, "Registration successful. Please login.");
} else {
    json_response(false, "Registration failed");
}
