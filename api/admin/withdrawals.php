<?php
// api/admin/withdrawals.php
require_once __DIR__ . '/../../admin/includes/admin-auth.php';
require_once __DIR__ . '/../../config/database.php';

$stmt = $pdo->query("SELECT t.*, u.name as user_name FROM transactions t JOIN users u ON t.user_id = u.id WHERE t.type = 'withdrawal' ORDER BY t.created_at DESC");
$withdrawals = $stmt->fetchAll();

json_response(true, "Withdrawals retrieved", ['withdrawals' => $withdrawals]);
