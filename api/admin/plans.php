<?php
// api/admin/plans.php
require_once __DIR__ . '/../../admin/includes/admin-auth.php';
require_once __DIR__ . '/../../config/database.php';

$stmt = $pdo->query("SELECT * FROM plans ORDER BY id DESC");
$plans = $stmt->fetchAll();

json_response(true, "Plans retrieved", ['plans' => $plans]);
