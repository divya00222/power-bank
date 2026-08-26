<?php
// api/wallet/withdraw.php
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../config/database.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    json_response(false, "Method not allowed");
}

$amount = floatval($_POST['amount'] ?? 0);

if ($amount < 500) {
    json_response(false, "Minimum withdrawal is 500");
}

// Check balance
$stmt = $pdo->prepare("SELECT balance FROM users WHERE id = ?");
$stmt->execute([$_SESSION['user_id']]);
$user = $stmt->fetch();

if ($user['balance'] < $amount) {
    json_response(false, "Insufficient balance");
}

// Logic for withdrawal
$pdo->beginTransaction();
try {
    $stmt = $pdo->prepare("UPDATE users SET balance = balance - ? WHERE id = ?");
    $stmt->execute([$amount, $_SESSION['user_id']]);
    
    $stmt = $pdo->prepare("INSERT INTO transactions (user_id, type, amount, status, description) VALUES (?, 'withdrawal', ?, 'pending', ?)");
    $stmt->execute([$_SESSION['user_id'], $amount, "Withdrawal request"]);
    
    $pdo->commit();
    
    // Add notification
    add_notification($pdo, $_SESSION['user_id'], "Withdrawal Requested", "Your withdrawal request for " . CURRENCY . number_format($amount, 2) . " has been submitted and is pending approval.", "info");
    
    json_response(true, "Withdrawal request submitted successfully");
} catch (Exception $e) {
    $pdo->rollBack();
    json_response(false, "Processing failed: " . $e->getMessage());
}
