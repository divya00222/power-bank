<?php
require_once __DIR__ . '/includes/header.php';

$query = "SELECT i.*, p.name as plan_name, u.name as user_name, u.email as user_email 
          FROM investments i 
          JOIN plans p ON i.plan_id = p.id 
          JOIN users u ON i.user_id = u.id 
          ORDER BY i.created_at DESC";
$investments = $pdo->query($query)->fetchAll();
?>

<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px;">
    <h1 style="margin: 0;">User Investments</h1>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="data-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>User</th>
                    <th>Plan</th>
                    <th>Amount</th>
                    <th>Daily Profit</th>
                    <th>Status</th>
                    <th>Date</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($investments as $i): ?>
                <tr>
                    <td>#<?= $i['id'] ?></td>
                    <td>
                        <div style="font-weight: 600;"><?= htmlspecialchars($i['user_name']) ?></div>
                        <div style="font-size: 12px; color: var(--text-secondary);"><?= htmlspecialchars($i['user_email']) ?></div>
                    </td>
                    <td><?= htmlspecialchars($i['plan_name']) ?></td>
                    <td style="font-weight: 600;"><?= CURRENCY ?><?= number_format($i['amount'], 2) ?></td>
                    <td style="color: var(--success);"><?= CURRENCY ?><?= number_format($i['daily_profit'], 2) ?></td>
                    <td>
                        <?php if($i['status'] === 'active'): ?>
                            <span class="badge bg-success-light">Active</span>
                        <?php else: ?>
                            <span class="badge bg-warning-light"><?= ucfirst($i['status']) ?></span>
                        <?php endif; ?>
                    </td>
                    <td><?= $i['created_at'] ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
