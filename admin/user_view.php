<?php
require_once __DIR__ . '/includes/header.php';

$id = (int)($_GET['id'] ?? 0);
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ? AND role = 'user'");
$stmt->execute([$id]);
$u = $stmt->fetch();

if (!$u) {
    echo "User not found.";
    exit;
}

// Stats
$inv_count = $pdo->prepare("SELECT COUNT(*) FROM investments WHERE user_id = ?");
$inv_count->execute([$id]);
$inv_count = $inv_count->fetchColumn();

$ref_count = $pdo->prepare("SELECT COUNT(*) FROM users WHERE referred_by = ?");
$ref_count->execute([$id]);
$ref_count = $ref_count->fetchColumn();
?>

<div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 24px;">
    <h1 style="margin: 0;">User Profile: <?= htmlspecialchars($u['name']) ?></h1>
    <a href="users.php" class="btn btn-outline">&larr; Back</a>
</div>

<div style="display: grid; grid-template-columns: 1fr 2fr; gap: 24px;">
    <!-- Profile Info -->
    <div class="card">
        <h3 style="margin-top: 0;">Account Details</h3>
        <div style="margin-bottom: 12px;"><strong>Name:</strong> <?= htmlspecialchars($u['name']) ?></div>
        <div style="margin-bottom: 12px;"><strong>Email:</strong> <?= htmlspecialchars($u['email']) ?></div>
        <div style="margin-bottom: 12px;"><strong>Mobile:</strong> <?= htmlspecialchars($u['mobile']) ?></div>
        <div style="margin-bottom: 12px;"><strong>Referral Code:</strong> <?= htmlspecialchars($u['referral_code']) ?></div>
        <div style="margin-bottom: 12px;"><strong>Status:</strong> <?= $u['status'] ?></div>
        <div style="margin-bottom: 12px;"><strong>Joined:</strong> <?= $u['created_at'] ?></div>
        <hr style="border: 0; border-top: 1px solid var(--border-color); margin: 24px 0;">
        <h3 style="margin-top: 0;">Wallet Balance</h3>
        <div style="font-size: 32px; font-weight: 700; color: var(--success);"><?= CURRENCY ?><?= number_format($u['balance'], 2) ?></div>
        
        <div style="margin-top: 24px;">
            <a href="?toggle_status=1&id=<?= $u['id'] ?>" class="btn <?= $u['status'] === 'active' ? 'btn-danger' : 'btn-success' ?>" style="width: 100%; text-align: center;">
                <?= $u['status'] === 'active' ? 'Suspend Account' : 'Reactivate Account' ?>
            </a>
        </div>
    </div>
    
    <!-- Logs -->
    <div class="card">
        <h3 style="margin-top: 0;">Overview</h3>
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px; margin-bottom: 24px;">
            <div style="background: var(--background); padding: 16px; border-radius: 8px;">
                <div style="color: var(--text-secondary); font-size: 13px;">Total Investments</div>
                <div style="font-size: 24px; font-weight: 600;"><?= $inv_count ?></div>
            </div>
            <div style="background: var(--background); padding: 16px; border-radius: 8px;">
                <div style="color: var(--text-secondary); font-size: 13px;">Total Referrals</div>
                <div style="font-size: 24px; font-weight: 600;"><?= $ref_count ?></div>
            </div>
        </div>
        
        <h3 style="margin-top: 0;">Recent Transactions</h3>
        <?php
        $stmt = $pdo->prepare("SELECT * FROM transactions WHERE user_id = ? ORDER BY created_at DESC LIMIT 5");
        $stmt->execute([$id]);
        $txs = $stmt->fetchAll();
        ?>
        <table class="data-table">
            <thead>
                <tr>
                    <th>Type</th>
                    <th>Amount</th>
                    <th>Status</th>
                    <th>Date</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($txs as $tx): ?>
                <tr>
                    <td style="text-transform: capitalize;"><?= $tx['type'] ?></td>
                    <td style="font-weight: 600;"><?= CURRENCY ?><?= number_format($tx['amount'], 2) ?></td>
                    <td><?= $tx['status'] ?></td>
                    <td style="font-size: 12px;"><?= $tx['created_at'] ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
