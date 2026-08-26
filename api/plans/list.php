<?php
// api/plans/list.php
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../config/database.php';

$stmt = $pdo->query("SELECT * FROM plans WHERE status = 'active' ORDER BY price ASC");
$plans = $stmt->fetchAll();

json_response(true, "Plans retrieved", ['plans' => $plans]);
