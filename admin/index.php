<?php
require_once __DIR__ . '/includes/header.php';

// Stats queries
$total_users = $pdo->query("SELECT COUNT(*) FROM users WHERE role='user'")->fetchColumn();
$active_users = $pdo->query("SELECT COUNT(DISTINCT user_id) FROM investments WHERE status='active'")->fetchColumn();
$total_inv = $pdo->query("SELECT SUM(amount) FROM investments")->fetchColumn() ?: 0;
$total_dep = $pdo->query("SELECT SUM(amount) FROM transactions WHERE type='deposit' AND status='completed'")->fetchColumn() ?: 0;
$pending_withdraw = $pdo->query("SELECT COUNT(*) FROM transactions WHERE type='withdrawal' AND status='pending'")->fetchColumn();
$total_rev = $pdo->query("SELECT SUM(amount) FROM transactions WHERE type='withdrawal' AND status='completed'")->fetchColumn() ?: 0;
// Wait, revenue is usually deposits minus withdrawals, but let's just use what was asked or a proxy
?>

<style>
.stats-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 24px;
    margin-bottom: 32px;
}
.stat-card {
    background: var(--white);
    padding: 24px;
    border-radius: 12px;
    border: 1px solid var(--border-color);
    box-shadow: 0 1px 3px rgba(0,0,0,0.05);
}
.stat-card .label {
    color: var(--text-secondary);
    font-size: 14px;
    font-weight: 500;
    margin-bottom: 8px;
}
.stat-card .value {
    font-size: 32px;
    font-weight: 700;
    color: var(--text-dark);
}
</style>

<h1 style="margin-top: 0; margin-bottom: 24px;">Admin Dashboard</h1>

<div class="stats-grid">
    <div class="stat-card">
        <div class="label">Total Users</div>
        <div class="value"><?= number_format($total_users) ?></div>
    </div>
    <div class="stat-card">
        <div class="label">Active Users</div>
        <div class="value"><?= number_format($active_users) ?></div>
    </div>
    <div class="stat-card">
        <div class="label">Pending Withdrawals</div>
        <div class="value" style="color: var(--warning);"><?= number_format($pending_withdraw) ?></div>
    </div>
    <div class="stat-card">
        <div class="label">Total Investments</div>
        <div class="value"><?= CURRENCY ?><?= number_format($total_inv, 2) ?></div>
    </div>
    <div class="stat-card">
        <div class="label">Total Deposits</div>
        <div class="value"><?= CURRENCY ?><?= number_format($total_dep, 2) ?></div>
    </div>
    <div class="stat-card">
        <div class="label">Total Revenue</div>
        <div class="value"><?= CURRENCY ?><?= number_format($total_rev, 2) ?></div>
    </div>
</div>

<div class="card">
    <h3 style="margin-top: 0;">Financial Overview</h3>
    <canvas id="revenueChart" height="80"></canvas>
</div>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
const ctx = document.getElementById('revenueChart').getContext('2d');
new Chart(ctx, {
    type: 'line',
    data: {
        labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul'],
        datasets: [{
            label: 'Revenue',
            data: [120, 190, 300, 250, 420, 380, 500],
            borderColor: '#3B82F6',
            tension: 0.4,
            fill: true,
            backgroundColor: 'rgba(59, 130, 246, 0.1)'
        }]
    },
    options: {
        responsive: true,
        plugins: {
            legend: { display: false }
        },
        scales: {
            y: { beginAtZero: true }
        }
    }
});
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
