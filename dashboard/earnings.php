<?php
// dashboard/earnings.php
require_once __DIR__ . '/includes/header.php';

$user_id = $_SESSION['user_id'];
$filter = $_GET['filter'] ?? '7';
$allowed_filters = [
    '7' => '-7 days',
    '30' => '-30 days',
    '90' => '-90 days',
    '365' => '-1 year'
];

if (!array_key_exists($filter, $allowed_filters)) {
    $filter = '7';
}
$date_modifier = $allowed_filters[$filter];

// Stats
// Today's Earnings
$stmt = $pdo->prepare("SELECT SUM(amount) FROM transactions WHERE user_id = ? AND type IN ('profit', 'referral') AND status = 'completed' AND DATE(created_at) = DATE('now')");
$stmt->execute([$user_id]);
$today_earnings = $stmt->fetchColumn() ?: 0;

// This Month
$stmt = $pdo->prepare("SELECT SUM(amount) FROM transactions WHERE user_id = ? AND type IN ('profit', 'referral') AND status = 'completed' AND strftime('%Y-%m', created_at) = strftime('%Y-%m', 'now')");
$stmt->execute([$user_id]);
$month_earnings = $stmt->fetchColumn() ?: 0;

// Total Earnings
$stmt = $pdo->prepare("SELECT SUM(amount) FROM transactions WHERE user_id = ? AND type IN ('profit', 'referral') AND status = 'completed'");
$stmt->execute([$user_id]);
$total_earnings = $stmt->fetchColumn() ?: 0;

// Chart Data (Grouped by date for the selected period)
$stmt = $pdo->prepare("SELECT DATE(created_at) as dt, SUM(amount) as total FROM transactions WHERE user_id = ? AND type IN ('profit', 'referral') AND status = 'completed' AND created_at >= date('now', ?) GROUP BY DATE(created_at) ORDER BY dt ASC");
$stmt->execute([$user_id, $date_modifier]);
$chart_data_raw = $stmt->fetchAll();

$chart_labels = [];
$chart_values = [];
foreach ($chart_data_raw as $row) {
    $chart_labels[] = date('M d', strtotime($row['dt']));
    $chart_values[] = round($row['total'], 2);
}

// Transactions list
$stmt = $pdo->prepare("SELECT * FROM transactions WHERE user_id = ? ORDER BY created_at DESC LIMIT 50");
$stmt->execute([$user_id]);
$transactions = $stmt->fetchAll();
?>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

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
    border-radius: var(--radius-lg);
    border: 1px solid var(--border-color);
    box-shadow: var(--shadow-sm);
    display: flex;
    flex-direction: column;
}
.stat-card .label {
    font-size: 14px;
    color: var(--text-secondary);
    margin-bottom: 8px;
    font-weight: 500;
}
.stat-card .value {
    font-size: 32px;
    font-weight: 700;
    color: var(--primary-navy);
}

.chart-card {
    background: var(--white);
    padding: 24px;
    border-radius: var(--radius-lg);
    border: 1px solid var(--border-color);
    box-shadow: var(--shadow-sm);
    margin-bottom: 32px;
}
.chart-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 24px;
    flex-wrap: wrap;
    gap: 16px;
}
.filter-btn-group {
    display: flex;
    background: #f1f5f9;
    padding: 4px;
    border-radius: var(--radius-md);
}
.filter-btn {
    padding: 8px 16px;
    border-radius: var(--radius-sm);
    font-size: 13px;
    font-weight: 600;
    color: var(--text-secondary);
    text-decoration: none;
    transition: all 0.2s;
}
.filter-btn.active {
    background: var(--white);
    color: var(--primary-navy);
    box-shadow: 0 2px 4px rgba(0,0,0,0.05);
}
.filter-btn:hover:not(.active) {
    color: var(--primary-navy);
}

.tx-card {
    background: var(--white);
    border-radius: var(--radius-lg);
    border: 1px solid var(--border-color);
    box-shadow: var(--shadow-sm);
    overflow: hidden;
}
.tx-header {
    padding: 20px 24px;
    border-bottom: 1px solid var(--border-color);
}
.tx-type-profit { color: var(--success-green); }
.tx-type-referral { color: var(--primary-blue); }
.tx-type-deposit { color: #8b5cf6; }
.tx-type-withdrawal { color: var(--danger-red); }

@media (max-width: 768px) {
    .stats-grid {
        grid-template-columns: 1fr;
    }
}
</style>

<div class="dashboard-page-header">
    <h1 style="color: var(--primary-navy); margin-bottom: 8px;">Earnings Report</h1>
    <p>Track your profits, referrals, and overall performance.</p>
</div>

<!-- Key Metrics -->
<div class="stats-grid">
    <div class="stat-card">
        <div class="label">Today's Earnings</div>
        <div class="value" style="color: var(--success-green);"><?= CURRENCY ?><?= number_format($today_earnings, 2) ?></div>
    </div>
    <div class="stat-card">
        <div class="label">This Month</div>
        <div class="value" style="color: var(--primary-blue);"><?= CURRENCY ?><?= number_format($month_earnings, 2) ?></div>
    </div>
    <div class="stat-card">
        <div class="label">Total Earnings</div>
        <div class="value"><?= CURRENCY ?><?= number_format($total_earnings, 2) ?></div>
    </div>
</div>

<!-- Chart Section -->
<div class="chart-card">
    <div class="chart-header">
        <h2 style="font-size: 18px; color: var(--primary-navy); margin: 0;">Income Trend</h2>
        <div class="filter-btn-group">
            <a href="?filter=7" class="filter-btn <?= $filter == '7' ? 'active' : '' ?>">7 Days</a>
            <a href="?filter=30" class="filter-btn <?= $filter == '30' ? 'active' : '' ?>">30 Days</a>
            <a href="?filter=90" class="filter-btn <?= $filter == '90' ? 'active' : '' ?>">90 Days</a>
            <a href="?filter=365" class="filter-btn <?= $filter == '365' ? 'active' : '' ?>">1 Year</a>
        </div>
    </div>
    
    <div style="height: 300px; width: 100%;">
        <canvas id="earningsChart"></canvas>
    </div>
</div>

<!-- Transactions Table -->
<div class="tx-card">
    <div class="tx-header">
        <h2 style="font-size: 18px; color: var(--primary-navy); margin: 0;">Transaction History</h2>
    </div>
    <div class="table-responsive">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Type</th>
                    <th>Description</th>
                    <th>Amount</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($transactions)): ?>
                <tr>
                    <td colspan="5" style="text-align: center; padding: 40px; color: var(--text-secondary);">No transactions found.</td>
                </tr>
                <?php else: ?>
                    <?php foreach ($transactions as $tx): ?>
                    <?php
                        $type_class = 'tx-type-' . $tx['type'];
                        $is_positive = in_array($tx['type'], ['profit', 'referral', 'deposit']);
                        $sign = $is_positive ? '+' : '-';
                    ?>
                    <tr>
                        <td data-label="Date" style="color: var(--text-dark);"><?= date('M d, Y h:i A', strtotime($tx['created_at'])) ?></td>
                        <td data-label="Type">
                            <span style="text-transform: capitalize; font-weight: 600;" class="<?= $type_class ?>">
                                <?= htmlspecialchars($tx['type']) ?>
                            </span>
                        </td>
                        <td data-label="Description" style="color: var(--text-secondary);"><?= htmlspecialchars($tx['description']) ?></td>
                        <td data-label="Amount" style="font-weight: 700; color: <?= $is_positive ? 'var(--success-green)' : 'var(--danger-red)' ?>;">
                            <?= $sign ?><?= CURRENCY ?><?= number_format($tx['amount'], 2) ?>
                        </td>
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
document.addEventListener('DOMContentLoaded', function() {
    const ctx = document.getElementById('earningsChart').getContext('2d');
    
    const labels = <?= json_encode($chart_labels) ?>;
    const dataPoints = <?= json_encode($chart_values) ?>;
    
    // Gradient for the line area
    let gradient = ctx.createLinearGradient(0, 0, 0, 300);
    gradient.addColorStop(0, 'rgba(18, 87, 214, 0.2)');   
    gradient.addColorStop(1, 'rgba(18, 87, 214, 0)');

    new Chart(ctx, {
        type: 'line',
        data: {
            labels: labels,
            datasets: [{
                label: 'Earnings (<?= CURRENCY ?>)',
                data: dataPoints,
                borderColor: '#1257D6',
                backgroundColor: gradient,
                borderWidth: 3,
                pointBackgroundColor: '#ffffff',
                pointBorderColor: '#1257D6',
                pointBorderWidth: 2,
                pointRadius: 4,
                pointHoverRadius: 6,
                fill: true,
                tension: 0.4 // Smooth curves
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: false
                },
                tooltip: {
                    backgroundColor: '#03143D',
                    padding: 12,
                    titleFont: { size: 13, family: 'Inter' },
                    bodyFont: { size: 14, family: 'Inter', weight: 'bold' },
                    displayColors: false,
                    callbacks: {
                        label: function(context) {
                            return '+<?= CURRENCY ?>' + context.parsed.y.toFixed(2);
                        }
                    }
                }
            },
            scales: {
                x: {
                    grid: { display: false },
                    ticks: {
                        font: { family: 'Inter', size: 12 },
                        color: '#64748b'
                    }
                },
                y: {
                    border: { display: false },
                    grid: {
                        color: '#f1f5f9',
                        drawTicks: false
                    },
                    ticks: {
                        font: { family: 'Inter', size: 12 },
                        color: '#64748b',
                        callback: function(value) {
                            return '<?= CURRENCY ?>' + value;
                        }
                    },
                    beginAtZero: true
                }
            }
        }
    });
});
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
