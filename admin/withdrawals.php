<?php
require_once __DIR__ . '/includes/header.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf($_POST['csrf_token'] ?? '')) {
        die("Invalid security token.");
    }
    $action = $_POST['action'] ?? '';
    $id = (int)$_POST['id'];
    
    // Fetch transaction
    $stmt = $pdo->prepare("SELECT * FROM transactions WHERE id = ? AND type = 'withdrawal'");
    $stmt->execute([$id]);
    $tx = $stmt->fetch();
    
    if ($tx && $tx['status'] === 'pending') {
        if ($action === 'approve') {
            $pdo->prepare("UPDATE transactions SET status = 'completed' WHERE id = ?")->execute([$id]);
            add_notification($pdo, $tx['user_id'], "Withdrawal Approved", "Your withdrawal request for " . CURRENCY . number_format($tx['amount'], 2) . " has been approved and processed.", "success");
            log_admin_action($pdo, 'Approve Withdrawal', "Txn ID: $id, Amount: " . $tx['amount']);
        } elseif ($action === 'reject') {
            // Refund to user
            $pdo->prepare("UPDATE users SET balance = balance + ? WHERE id = ?")->execute([$tx['amount'], $tx['user_id']]);
            // Mark rejected
            $pdo->prepare("UPDATE transactions SET status = 'failed' WHERE id = ?")->execute([$id]);
            add_notification($pdo, $tx['user_id'], "Withdrawal Rejected", "Your withdrawal request for " . CURRENCY . number_format($tx['amount'], 2) . " was rejected. Funds have been returned to your balance.", "danger");
            log_admin_action($pdo, 'Reject Withdrawal', "Txn ID: $id, Refunded: " . $tx['amount']);
        }
    }
    header("Location: withdrawals.php");
    exit;
}

$query = "SELECT t.*, u.name as user_name, u.email as user_email 
          FROM transactions t 
          JOIN users u ON t.user_id = u.id 
          WHERE t.type = 'withdrawal' 
          ORDER BY t.created_at DESC";
$withdrawals = $pdo->query($query)->fetchAll();
?>

<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px;">
    <h1 style="margin: 0;">Manage Withdrawals</h1>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="data-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>User</th>
                    <th>Amount</th>
                    <th>Date</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($withdrawals as $w): ?>
                <tr>
                    <td>#<?= $w['id'] ?></td>
                    <td>
                        <div style="font-weight: 600;"><?= htmlspecialchars($w['user_name']) ?></div>
                        <div style="font-size: 12px; color: var(--text-secondary);"><?= htmlspecialchars($w['user_email']) ?></div>
                    </td>
                    <td style="font-weight: 600; color: var(--danger);">-<?= CURRENCY ?><?= number_format($w['amount'], 2) ?></td>
                    <td><?= $w['created_at'] ?></td>
                    <td>
                        <?php if($w['status'] === 'completed'): ?>
                            <span class="badge bg-success-light">Completed</span>
                        <?php elseif($w['status'] === 'failed'): ?>
                            <span class="badge bg-danger-light">Rejected</span>
                        <?php else: ?>
                            <span class="badge bg-warning-light">Pending</span>
                        <?php endif; ?>
                    </td>
                    <td style="display: flex; gap: 8px;">
                        <?php if($w['status'] === 'pending'): ?>
                        <form method="POST" style="margin: 0;" onsubmit="return confirm('Approve this withdrawal?')">
                            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>">
                            <input type="hidden" name="action" value="approve">
                            <input type="hidden" name="id" value="<?= $w['id'] ?>">
                            <button type="submit" class="btn btn-success" style="padding: 4px 8px; font-size: 12px;">Approve</button>
                        </form>
                        <form method="POST" style="margin: 0;" onsubmit="return confirm('Reject this withdrawal? Funds will be returned to user.')">
                            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>">
                            <input type="hidden" name="action" value="reject">
                            <input type="hidden" name="id" value="<?= $w['id'] ?>">
                            <button type="submit" class="btn btn-danger" style="padding: 4px 8px; font-size: 12px;">Reject</button>
                        </form>
                        <?php else: ?>
                            <span style="font-size: 12px; color: var(--text-secondary);">Processed</span>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
