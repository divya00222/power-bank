<?php
// api/plans/invest.php
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../config/database.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    json_response(false, "Method not allowed");
}

$plan_id = intval($_POST['plan_id'] ?? 0);

$stmt = $pdo->prepare("SELECT * FROM plans WHERE id = ? AND status = 'active'");
$stmt->execute([$plan_id]);
$plan = $stmt->fetch();

if (!$plan) {
    json_response(false, "Invalid plan selected");
}

// Check balance
$stmt = $pdo->prepare("SELECT balance FROM users WHERE id = ?");
$stmt->execute([$_SESSION['user_id']]);
$user = $stmt->fetch();

if ($user['balance'] < $plan['price']) {
    json_response(false, "Insufficient balance to purchase this plan");
}

// Logic for investment
$pdo->beginTransaction();
try {
    $startDate = date('Y-m-d');
    $endDate = date('Y-m-d', strtotime('+' . $plan['validity_days'] . ' days'));

    $stmt = $pdo->prepare("UPDATE users SET balance = balance - ? WHERE id = ?");
    $stmt->execute([$plan['price'], $_SESSION['user_id']]);
    
    $stmt = $pdo->prepare("INSERT INTO investments (user_id, plan_id, amount, daily_profit, status, start_date, end_date) VALUES (?, ?, ?, ?, 'active', ?, ?)");
    $stmt->execute([$_SESSION['user_id'], $plan_id, $plan['price'], $plan['daily_profit'], $startDate, $endDate]);
    
    $stmt = $pdo->prepare("INSERT INTO transactions (user_id, type, amount, status, description) VALUES (?, 'investment', ?, 'completed', ?)");
    $stmt->execute([$_SESSION['user_id'], $plan['price'], "Invested in " . $plan['name']]);
    
    // Add notification
    add_notification($pdo, $_SESSION['user_id'], "Investment Activated", "Your investment in " . $plan['name'] . " has been successfully activated.", "success");
    
    $pdo->commit();
    json_response(true, "Investment successful! Your " . $plan['name'] . " is now active.");
} catch (Exception $e) {
    $pdo->rollBack();
    json_response(false, "Investment failed: " . $e->getMessage());
}
