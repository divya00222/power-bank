<?php
// dashboard/investments.php
require_once __DIR__ . '/includes/header.php';

// Fetch user investments
$stmt = $pdo->prepare("
    SELECT i.*, p.name as plan_name 
    FROM investments i 
    JOIN plans p ON i.plan_id = p.id 
    WHERE i.user_id = ? 
    ORDER BY i.created_at DESC
");
$stmt->execute([$_SESSION['user_id']]);
$investments = $stmt->fetchAll();
?>

<style>
/* Responsive toggle classes */
.investment-table-wrapper {
    display: block;
}
.investment-cards-wrapper {
    display: none;
}
@media (max-width: 768px) {
    .investment-table-wrapper {
        display: none;
    }
    .investment-cards-wrapper {
        display: flex;
        flex-direction: column;
        gap: 16px;
    }
}
</style>

<div class="dashboard-page-header">
    <h1 style="color: var(--primary-navy); margin-bottom: 8px;">My Investments</h1>
    <p>Track your active power bank plans and daily earnings.</p>
</div>

<?php if (empty($investments)): ?>
    <div class="dashboard-section" style="text-align: center; padding: 60px 20px;">
        <div style="width: 80px; height: 80px; background: var(--very-light-blue); color: var(--primary-blue); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 24px;">
            <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="12" y1="1" x2="12" y2="23"></line><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"></path></svg>
        </div>
        <h3 style="color: var(--primary-navy); margin-bottom: 12px; font-size: 20px;">No Active Investments</h3>
        <p style="color: var(--text-secondary); margin-bottom: 24px; max-width: 400px; margin-left: auto; margin-right: auto;">You haven't purchased any power bank stations yet. Start investing today to earn daily profits.</p>
        <a href="<?= APP_URL ?>/plans.php" class="btn btn-primary">View Investment Plans</a>
    </div>
<?php else: ?>
    
    <!-- Desktop Table View -->
    <div class="dashboard-section investment-table-wrapper">
        <div class="table-responsive">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Plan</th>
                        <th>Invested Amount</th>
                        <th>Daily Profit</th>
                        <th>Start Date</th>
                        <th>End Date</th>
                        <th>Total Earned</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($investments as $inv): ?>
                    <?php
                        // Calculate a dynamic earned amount based on days active
                        $start_ts = strtotime($inv['start_date']);
                        $now_ts = time();
                        $days_active = max(0, floor(($now_ts - $start_ts) / 86400));
                        $earned = min($days_active * $inv['daily_profit'], $inv['amount'] * 1.5); // Simple mock cap
                    ?>
                    <tr>
                        <td style="font-weight: 600; color: var(--primary-navy);">
                            <?= htmlspecialchars($inv['plan_name']) ?>
                        </td>
                        <td><?= CURRENCY ?><?= number_format($inv['amount'], 2) ?></td>
                        <td style="color: var(--success-green); font-weight: 500;">
                            +<?= CURRENCY ?><?= number_format($inv['daily_profit'], 2) ?>
                        </td>
                        <td><?= date('M d, Y', strtotime($inv['start_date'])) ?></td>
                        <td><?= date('M d, Y', strtotime($inv['end_date'])) ?></td>
                        <td style="font-weight: 600;">
                            <?= CURRENCY ?><?= number_format($earned, 2) ?>
                        </td>
                        <td>
                            <?php if ($inv['status'] === 'active'): ?>
                                <span class="badge badge-active">Active</span>
                            <?php elseif ($inv['status'] === 'completed'): ?>
                                <span class="badge" style="background: rgba(100, 116, 139, 0.1); color: var(--text-secondary);">Completed</span>
                            <?php elseif ($inv['status'] === 'pending'): ?>
                                <span class="badge" style="background: rgba(234, 179, 8, 0.1); color: #ca8a04;">Pending</span>
                            <?php else: ?>
                                <span class="badge" style="background: rgba(239, 68, 68, 0.1); color: var(--danger-red);">Cancelled</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Mobile Cards View -->
    <div class="investment-cards-wrapper">
        <?php foreach ($investments as $inv): ?>
        <?php
            $start_ts = strtotime($inv['start_date']);
            $now_ts = time();
            $days_active = max(0, floor(($now_ts - $start_ts) / 86400));
            $earned = min($days_active * $inv['daily_profit'], $inv['amount'] * 1.5);
        ?>
        <div class="dashboard-section" style="padding: 20px; margin-bottom: 0;">
            <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 16px; border-bottom: 1px solid var(--border-color); padding-bottom: 16px;">
                <div>
                    <div style="font-weight: 600; color: var(--primary-navy); font-size: 16px; margin-bottom: 4px;">
                        <?= htmlspecialchars($inv['plan_name']) ?>
                    </div>
                    <div style="font-size: 12px; color: var(--text-secondary);">
                        Started: <?= date('M d, Y', strtotime($inv['start_date'])) ?>
                    </div>
                </div>
                <div>
                    <?php if ($inv['status'] === 'active'): ?>
                        <span class="badge badge-active">Active</span>
                    <?php elseif ($inv['status'] === 'completed'): ?>
                        <span class="badge" style="background: rgba(100, 116, 139, 0.1); color: var(--text-secondary);">Completed</span>
                    <?php elseif ($inv['status'] === 'pending'): ?>
                        <span class="badge" style="background: rgba(234, 179, 8, 0.1); color: #ca8a04;">Pending</span>
                    <?php else: ?>
                        <span class="badge" style="background: rgba(239, 68, 68, 0.1); color: var(--danger-red);">Cancelled</span>
                    <?php endif; ?>
                </div>
            </div>
            
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px;">
                <div>
                    <div style="font-size: 12px; color: var(--text-secondary); margin-bottom: 4px;">Invested</div>
                    <div style="font-weight: 600; color: var(--text-dark);"><?= CURRENCY ?><?= number_format($inv['amount'], 2) ?></div>
                </div>
                <div>
                    <div style="font-size: 12px; color: var(--text-secondary); margin-bottom: 4px;">Daily Profit</div>
                    <div style="font-weight: 600; color: var(--success-green);">+<?= CURRENCY ?><?= number_format($inv['daily_profit'], 2) ?></div>
                </div>
                <div>
                    <div style="font-size: 12px; color: var(--text-secondary); margin-bottom: 4px;">End Date</div>
                    <div style="font-weight: 500; color: var(--text-dark);"><?= date('M d, Y', strtotime($inv['end_date'])) ?></div>
                </div>
                <div>
                    <div style="font-size: 12px; color: var(--text-secondary); margin-bottom: 4px;">Total Earned</div>
                    <div style="font-weight: 600; color: var(--primary-blue);"><?= CURRENCY ?><?= number_format($earned, 2) ?></div>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>

<?php endif; ?>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
