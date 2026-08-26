<?php
require_once __DIR__ . '/includes/header.php';

$user_id = $_SESSION['user_id'];

// Fetch user data for stats
$stmt = $pdo->prepare("SELECT balance, (SELECT SUM(amount) FROM transactions WHERE user_id = ? AND type = 'profit' AND DATE(created_at) = DATE('now')) as today_profit, (SELECT SUM(amount) FROM transactions WHERE user_id = ? AND type IN ('profit', 'referral')) as total_income, (SELECT COUNT(*) FROM investments WHERE user_id = ? AND status = 'active') as active_investments FROM users WHERE id = ?");
$stmt->execute([$user_id, $user_id, $user_id, $user_id]);
$stats = $stmt->fetch();

$balance = floatval($stats['balance'] ?? 0);
$today_profit = floatval($stats['today_profit'] ?? 0);
$total_income = floatval($stats['total_income'] ?? 0);
$active_count = intval($stats['active_investments'] ?? 0);

// Fetch recent investments
$stmt_inv = $pdo->prepare("SELECT i.*, p.name as plan_name FROM investments i JOIN plans p ON i.plan_id = p.id WHERE i.user_id = ? ORDER BY i.created_at DESC LIMIT 3");
$stmt_inv->execute([$user_id]);
$recent_investments = $stmt_inv->fetchAll();

// Fetch recent transactions
$stmt_tx = $pdo->prepare("SELECT * FROM transactions WHERE user_id = ? ORDER BY created_at DESC LIMIT 3");
$stmt_tx->execute([$user_id]);
$recent_transactions = $stmt_tx->fetchAll();
?>

<div class="dashboard-page-header">
    <h1 style="color: var(--primary-navy); margin-bottom: 8px;">Welcome back, <?= htmlspecialchars($_SESSION['user_name'] ?? 'User') ?>!</h1>
    <p>Here is an overview of your account today.</p>
</div>

<!-- Quick Actions -->
<div class="quick-actions">
    <a href="recharge.php" class="action-card">
        <div class="action-icon">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="20 12 20 22 4 22 4 12"></polyline><rect x="2" y="7" width="20" height="5"></rect><line x1="12" y1="22" x2="12" y2="7"></line></svg>
        </div>
        Recharge
    </a>
    <a href="withdraw.php" class="action-card">
        <div class="action-icon">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 12V7H5a2 2 0 0 1 0-4h14v4"></path><path d="M3 5v14a2 2 0 0 0 2 2h16v-5"></path></svg>
        </div>
        Withdraw
    </a>
    <a href="investments.php" class="action-card">
        <div class="action-icon">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="12" y1="1" x2="12" y2="23"></line><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"></path></svg>
        </div>
        Invest
    </a>
    <a href="invite.php" class="action-card">
        <div class="action-icon">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="8.5" cy="7" r="4"></circle><line x1="20" y1="8" x2="20" y2="14"></line><line x1="23" y1="11" x2="17" y2="11"></line></svg>
        </div>
        Invite
    </a>
</div>

<!-- Stats -->
<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-label">Wallet Balance</div>
        <div class="stat-value"><?= CURRENCY ?><?= number_format($balance, 2) ?></div>
    </div>
    <div class="stat-card">
        <div class="stat-label">Today's Profit</div>
        <div class="stat-value success">+<?= CURRENCY ?><?= number_format($today_profit, 2) ?></div>
    </div>
    <div class="stat-card">
        <div class="stat-label">Total Income</div>
        <div class="stat-value"><?= CURRENCY ?><?= number_format($total_income, 2) ?></div>
    </div>
    <div class="stat-card">
        <div class="stat-label">Active Investments</div>
        <div class="stat-value text-secondary"><?= $active_count ?></div>
    </div>
</div>

<div style="display: grid; grid-template-columns: 2fr 1fr; gap: 32px; margin-bottom: 32px;">
    <!-- Chart Section -->
    <div class="dashboard-section" style="margin-bottom: 0;">
        <div class="section-header">
            <h2>Earnings Overview</h2>
        </div>
        <div style="padding: 24px;">
            <canvas id="earningsChart" width="100%" height="250"></canvas>
        </div>
    </div>

    <!-- Recent Investments Side -->
    <div class="dashboard-section" style="margin-bottom: 0;">
        <div class="section-header">
            <h2>Recent Investments</h2>
        </div>
        <div class="table-responsive">
            <table class="data-table">
                <tbody>
                    <?php if (empty($recent_investments)): ?>
                        <tr><td colspan="2" style="text-align: center; color: var(--text-secondary); padding: 20px;">No investments found.</td></tr>
                    <?php else: ?>
                        <?php foreach($recent_investments as $inv): ?>
                        <tr>
                            <td data-label="Investment">
                                <div style="font-weight: 600; color: var(--primary-navy);"><?= htmlspecialchars($inv['plan_name']) ?></div>
                                <div style="font-size: 12px; color: var(--text-secondary);"><?= CURRENCY ?><?= number_format($inv['amount'], 2) ?></div>
                            </td>
                            <td data-label="Status" style="text-align: right;">
                                <?php if ($inv['status'] === 'active'): ?>
                                    <span class="badge badge-active">Active</span>
                                <?php else: ?>
                                    <span style="padding: 4px 10px; border-radius: 20px; font-size: 12px; font-weight: 600; background: rgba(100, 116, 139, 0.1); color: var(--text-secondary); text-transform: capitalize;"><?= $inv['status'] ?></span>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Recent Transactions -->
<div class="dashboard-section">
    <div class="section-header" style="display: flex; justify-content: space-between;">
        <h2>Recent Transactions</h2>
        <a href="transactions.php" style="color: var(--primary-blue); font-size: 14px; text-decoration: none; font-weight: 500;">View All</a>
    </div>
    <div class="table-responsive">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Type</th>
                    <th>Amount</th>
                    <th>Date</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($recent_transactions)): ?>
                    <tr><td colspan="4" style="text-align: center; color: var(--text-secondary); padding: 40px;">No transactions found.</td></tr>
                <?php else: ?>
                    <?php foreach($recent_transactions as $tx): ?>
                    <tr>
                        <td data-label="Type">
                            <div style="font-weight: 500; text-transform: capitalize;"><?= htmlspecialchars($tx['type']) ?></div>
                            <div style="font-size: 12px; color: var(--text-secondary);"><?= htmlspecialchars($tx['description']) ?></div>
                        </td>
                        <td data-label="Amount" style="color: <?= in_array($tx['type'], ['profit', 'referral', 'deposit', 'refund']) ? 'var(--success-green)' : 'var(--danger-red)' ?>; font-weight: 600;">
                            <?= in_array($tx['type'], ['profit', 'referral', 'deposit', 'refund']) ? '+' : '-' ?><?= CURRENCY ?><?= number_format($tx['amount'], 2) ?>
                        </td>
                        <td data-label="Date" style="color: var(--text-secondary);"><?= date('M d, h:i A', strtotime($tx['created_at'])) ?></td>
                        <td data-label="Status">
                            <?php if ($tx['status'] === 'completed'): ?>
                                <span class="badge badge-active">Completed</span>
                            <?php elseif ($tx['status'] === 'pending'): ?>
                                <span class="badge" style="background: rgba(234, 179, 8, 0.1); color: #ca8a04;">Pending</span>
                            <?php else: ?>
                                <span class="badge" style="background: rgba(239, 68, 68, 0.1); color: var(--danger-red);">Failed</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<script>
// Simple Vanilla JS Canvas Chart
document.addEventListener('DOMContentLoaded', function() {
    const canvas = document.getElementById('earningsChart');
    if (!canvas) return;
    
    // Setup high-DPI canvas
    const ctx = canvas.getContext('2d');
    const parent = canvas.parentElement;
    
    function resizeCanvas() {
        canvas.width = parent.clientWidth;
        canvas.height = 250;
        drawChart();
    }
    
    // Data points (mock 7 days)
    const data = [120, 250, 200, 310, 420, 380, 420];
    const labels = ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'];
    
    function drawChart() {
        ctx.clearRect(0, 0, canvas.width, canvas.height);
        
        const padding = 40;
        const width = canvas.width - (padding * 2);
        const height = canvas.height - (padding * 2);
        
        const maxVal = Math.max(...data) * 1.2;
        
        // Draw grid
        ctx.beginPath();
        ctx.strokeStyle = '#e2e8f0';
        ctx.lineWidth = 1;
        for (let i = 0; i <= 4; i++) {
            const y = padding + (height * (i/4));
            ctx.moveTo(padding, y);
            ctx.lineTo(canvas.width - padding, y);
            
            // Y-axis labels
            ctx.fillStyle = '#64748b';
            ctx.font = '12px Plus Jakarta Sans';
            ctx.textAlign = 'right';
            ctx.fillText('₹' + Math.round(maxVal * (1 - i/4)), padding - 10, y + 4);
        }
        ctx.stroke();
        
        // Draw path
        ctx.beginPath();
        ctx.strokeStyle = '#1257D6'; // primary-blue
        ctx.lineWidth = 3;
        
        const stepX = width / (data.length - 1);
        
        data.forEach((val, index) => {
            const x = padding + (index * stepX);
            const y = padding + height - ((val / maxVal) * height);
            
            if (index === 0) ctx.moveTo(x, y);
            else ctx.lineTo(x, y);
            
            // X-axis labels
            ctx.fillStyle = '#64748b';
            ctx.textAlign = 'center';
            ctx.fillText(labels[index], x, canvas.height - padding + 20);
        });
        
        ctx.stroke();
        
        // Fill area under path
        ctx.lineTo(padding + width, padding + height);
        ctx.lineTo(padding, padding + height);
        ctx.closePath();
        
        const gradient = ctx.createLinearGradient(0, padding, 0, padding + height);
        gradient.addColorStop(0, 'rgba(18, 87, 214, 0.2)');
        gradient.addColorStop(1, 'rgba(18, 87, 214, 0)');
        ctx.fillStyle = gradient;
        ctx.fill();
        
        // Draw points
        data.forEach((val, index) => {
            const x = padding + (index * stepX);
            const y = padding + height - ((val / maxVal) * height);
            
            ctx.beginPath();
            ctx.arc(x, y, 5, 0, Math.PI * 2);
            ctx.fillStyle = '#fff';
            ctx.fill();
            ctx.lineWidth = 2;
            ctx.strokeStyle = '#1257D6';
            ctx.stroke();
        });
    }
    
    window.addEventListener('resize', resizeCanvas);
    resizeCanvas();
});
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
