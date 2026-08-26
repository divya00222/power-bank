<?php
// api/wallet/balance.php
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../config/database.php';

$stmt = $pdo->prepare("SELECT balance FROM users WHERE id = ?");
$stmt->execute([$_SESSION['user_id']]);
$user = $stmt->fetch();

if ($user) {
    json_response(true, "Balance retrieved", ['balance' => $user['balance']]);
} else {
    json_response(false, "User not found");
}
