<?php
require_once __DIR__ . '/includes/admin-auth.php';
require_once __DIR__ . '/../config/database.php';

$pageTitle = "Manage Devices";
require_once __DIR__ . '/includes/header.php';

$stmt = $pdo->query("SELECT d.*, u.name as user_name FROM investments d JOIN users u ON d.user_id = u.id ORDER BY d.created_at DESC");
$devices = $stmt->fetchAll();
?>

<div class="admin-card">
    <div class="card-header">
        <h2>User Devices (Active Investments)</h2>
    </div>
    <div class="table-responsive">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>User</th>
                    <th>Plan</th>
                    <th>Investment</th>
                    <th>Daily Profit</th>
                    <th>Expiry</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($devices as $device): ?>
                <tr>
                    <td><?= htmlspecialchars($device['user_name']) ?></td>
                    <td>Plan #<?= $device['plan_id'] ?></td>
                    <td><?= CURRENCY . number_format($device['amount'], 2) ?></td>
                    <td><?= CURRENCY . number_format($device['daily_profit'], 2) ?></td>
                    <td><?= $device['end_date'] ?></td>
                    <td><span class="badge badge-success"><?= $device['status'] ?></span></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
