<?php
// api/referrals/stats.php
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../config/database.php';

$stmt = $pdo->prepare("SELECT COUNT(*) as count FROM users WHERE referred_by = ?");
$stmt->execute([$_SESSION['user_id']]);
$referrals = $stmt->fetch();

json_response(true, "Referral stats retrieved", [
    'count' => $referrals['count']
]);
