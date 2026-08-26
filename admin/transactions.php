<?php
require_once __DIR__ . '/includes/header.php';

$query = "SELECT t.*, u.name as user_name, u.email as user_email 
          FROM transactions t 
          JOIN users u ON t.user_id = u.id 
          ORDER BY t.created_at DESC LIMIT 100";
$transactions = $pdo->query($query)->fetchAll();
?>

<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px;">
    <h1 style="margin: 0;">Global Transactions</h1>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="data-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>User</th>
                    <th>Type</th>
                    <th>Amount</th>
                    <th>Status</th>
                    <th>Date</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($transactions as $t): ?>
                <tr>
                    <td>#<?= $t['id'] ?></td>
                    <td>
                        <div style="font-weight: 600;"><?= htmlspecialchars($t['user_name']) ?></div>
                        <div style="font-size: 12px; color: var(--text-secondary);"><?= htmlspecialchars($t['user_email']) ?></div>
                    </td>
                    <td style="text-transform: capitalize;"><?= $t['type'] ?></td>
                    <td style="font-weight: 600; <?= in_array($t['type'], ['withdrawal', 'investment']) ? 'color: var(--danger);' : 'color: var(--success);' ?>">
                        <?= in_array($t['type'], ['withdrawal', 'investment']) ? '-' : '+' ?><?= CURRENCY ?><?= number_format($t['amount'], 2) ?>
                    </td>
                    <td>
                        <?php if($t['status'] === 'completed'): ?>
                            <span class="badge bg-success-light">Completed</span>
                        <?php elseif($t['status'] === 'failed'): ?>
                            <span class="badge bg-danger-light">Failed</span>
                        <?php else: ?>
                            <span class="badge bg-warning-light"><?= ucfirst($t['status']) ?></span>
                        <?php endif; ?>
                    </td>
                    <td><?= $t['created_at'] ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
