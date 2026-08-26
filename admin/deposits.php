<?php
require_once __DIR__ . '/includes/header.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf($_POST['csrf_token'] ?? '')) {
        die("Invalid security token.");
    }
    $action = $_POST['action'] ?? '';
    $id = (int)$_POST['id'];
    
    // Fetch transaction
    $stmt = $pdo->prepare("SELECT * FROM transactions WHERE id = ? AND type = 'deposit'");
    $stmt->execute([$id]);
    $tx = $stmt->fetch();
    
    if ($tx && $tx['status'] === 'pending') {
        if ($action === 'verify') {
            // Add to user balance
            $pdo->prepare("UPDATE users SET balance = balance + ? WHERE id = ?")->execute([$tx['amount'], $tx['user_id']]);
            $pdo->prepare("UPDATE transactions SET status = 'completed' WHERE id = ?")->execute([$id]);
            add_notification($pdo, $tx['user_id'], "Deposit Verified", "Your deposit of " . CURRENCY . number_format($tx['amount'], 2) . " has been verified and added to your balance.", "success");
            log_admin_action($pdo, 'Verify Deposit', "Txn ID: $id, Amount: " . $tx['amount']);
        } elseif ($action === 'reject') {
            $pdo->prepare("UPDATE transactions SET status = 'failed' WHERE id = ?")->execute([$id]);
            add_notification($pdo, $tx['user_id'], "Deposit Rejected", "Your deposit request for " . CURRENCY . number_format($tx['amount'], 2) . " was rejected.", "danger");
            log_admin_action($pdo, 'Reject Deposit', "Txn ID: $id, Amount: " . $tx['amount']);
        }
    }
    header("Location: deposits.php");
    exit;
}

$query = "SELECT t.*, u.name as user_name, u.email as user_email 
          FROM transactions t 
          JOIN users u ON t.user_id = u.id 
          WHERE t.type = 'deposit' 
          ORDER BY t.created_at DESC";
$deposits = $pdo->query($query)->fetchAll();
?>

<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px;">
    <h1 style="margin: 0;">Manage Deposits</h1>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="data-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>User</th>
                    <th>Amount</th>
                    <th>Reference</th>
                    <th>Date</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($deposits as $d): ?>
                <tr>
                    <td>#<?= $d['id'] ?></td>
                    <td>
                        <div style="font-weight: 600;"><?= htmlspecialchars($d['user_name']) ?></div>
                        <div style="font-size: 12px; color: var(--text-secondary);"><?= htmlspecialchars($d['user_email']) ?></div>
                    </td>
                    <td style="font-weight: 600; color: var(--success);">+<?= CURRENCY ?><?= number_format($d['amount'], 2) ?></td>
                    <td style="font-size: 12px; color: var(--text-secondary);"><?= htmlspecialchars($d['description']) ?></td>
                    <td><?= $d['created_at'] ?></td>
                    <td>
                        <?php if($d['status'] === 'completed'): ?>
                            <span class="badge bg-success-light">Completed</span>
                        <?php elseif($d['status'] === 'failed'): ?>
                            <span class="badge bg-danger-light">Rejected</span>
                        <?php else: ?>
                            <span class="badge bg-warning-light">Pending</span>
                        <?php endif; ?>
                    </td>
                    <td style="display: flex; gap: 8px;">
                        <?php if($d['status'] === 'pending'): ?>
                        <form method="POST" style="margin: 0;" onsubmit="return confirm('Verify and add funds to user balance?')">
                            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>">
                            <input type="hidden" name="action" value="verify">
                            <input type="hidden" name="id" value="<?= $d['id'] ?>">
                            <button type="submit" class="btn btn-success" style="padding: 4px 8px; font-size: 12px;">Verify</button>
                        </form>
                        <form method="POST" style="margin: 0;" onsubmit="return confirm('Reject this deposit?')">
                            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>">
                            <input type="hidden" name="action" value="reject">
                            <input type="hidden" name="id" value="<?= $d['id'] ?>">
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
