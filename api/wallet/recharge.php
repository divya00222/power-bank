<?php
// api/wallet/recharge.php
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../config/database.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    json_response(false, "Method not allowed");
}

$amount = floatval($_POST['amount'] ?? 0);
$method = sanitize($_POST['method'] ?? '');

if ($amount < 100) {
    json_response(false, "Minimum recharge is 100");
}

// Logic for creating a pending deposit
$pdo->beginTransaction();
try {
    $stmt = $pdo->prepare("INSERT INTO transactions (user_id, type, amount, status, description) VALUES (?, 'deposit', ?, 'pending', ?)");
    $stmt->execute([$_SESSION['user_id'], $amount, "Recharge via " . $method]);

    // Add notification
    add_notification($pdo, $_SESSION['user_id'], "Recharge Initiated", "Your recharge request for " . CURRENCY . number_format($amount, 2) . " via " . $method . " is pending verification.", "info");

    $pdo->commit();
    json_response(true, "Recharge request submitted", ['amount' => $amount]);
} catch (Exception $e) {
    $pdo->rollBack();
    json_response(false, "Failed to submit recharge request: " . $e->getMessage());
}
