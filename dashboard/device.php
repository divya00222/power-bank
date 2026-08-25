<?php
// dashboard/device.php
require_once __DIR__ . '/includes/header.php';

// Fetch user devices
$stmt = $pdo->prepare("
    SELECT d.*, p.name as plan_name 
    FROM devices d
    JOIN investments i ON d.investment_id = i.id
    JOIN plans p ON i.plan_id = p.id
    WHERE d.user_id = ?
    ORDER BY d.created_at DESC
");
$stmt->execute([$_SESSION['user_id']]);
$devices = $stmt->fetchAll();
?>

<style>
.device-card {
    background: var(--white);
    border-radius: var(--radius-lg);
    box-shadow: var(--shadow-sm);
    border: 1px solid var(--border-color);
    margin-bottom: 24px;
    overflow: hidden;
    transition: transform 0.2s, box-shadow 0.2s;
}
.device-card:hover {
    box-shadow: var(--shadow-md);
}
.device-header {
    padding: 24px;
    border-bottom: 1px solid var(--border-color);
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 16px;
}
.device-meta {
    display: flex;
    gap: 16px;
    flex-wrap: wrap;
    color: var(--text-secondary);
    font-size: 14px;
}
.device-meta-item {
    display: flex;
    align-items: center;
    gap: 6px;
}
.device-body {
    padding: 24px;
    background: #fafafa;
}
.perf-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 20px;
}
.perf-card {
    background: var(--white);
    padding: 16px;
    border-radius: var(--radius-md);
    border: 1px solid var(--border-color);
}
.perf-label {
    font-size: 12px;
    color: var(--text-secondary);
    margin-bottom: 8px;
}
.perf-value {
    font-size: 20px;
    font-weight: 600;
    color: var(--primary-navy);
}

@media (max-width: 768px) {
    .perf-grid {
        grid-template-columns: 1fr 1fr;
    }
    .device-header {
        flex-direction: column;
        align-items: flex-start;
    }
}
</style>

<div class="dashboard-page-header">
    <h1 style="color: var(--primary-navy); margin-bottom: 8px;">My Device</h1>
    <p>Monitor your active power bank stations in real-time.</p>
</div>

<?php if (empty($devices)): ?>
    <div class="dashboard-section" style="text-align: center; padding: 60px 20px;">
        <div style="width: 80px; height: 80px; background: var(--very-light-blue); color: var(--primary-blue); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 24px;">
            <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="5" y="2" width="14" height="20" rx="2" ry="2"></rect><line x1="12" y1="18" x2="12.01" y2="18"></line></svg>
        </div>
        <h3 style="color: var(--primary-navy); margin-bottom: 12px; font-size: 20px;">No Devices Assigned</h3>
        <p style="color: var(--text-secondary); margin-bottom: 24px; max-width: 400px; margin-left: auto; margin-right: auto;">You need an active investment to get an assigned power bank device. Devices generate your daily rental revenue.</p>
        <a href="<?= APP_URL ?>/investments.php" class="btn btn-primary">Go to Investments</a>
    </div>
<?php else: ?>

    <?php foreach ($devices as $dev): ?>
    <div class="device-card">
        <div class="device-header">
            <div>
                <h2 style="color: var(--primary-navy); margin-bottom: 12px; font-size: 20px;"><?= htmlspecialchars($dev['plan_name']) ?></h2>
                <div class="device-meta">
                    <span class="device-meta-item">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="7" width="20" height="14" rx="2" ry="2"></rect><path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"></path></svg>
                        ID: <?= htmlspecialchars($dev['device_code']) ?>
                    </span>
                    <span class="device-meta-item">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path><circle cx="12" cy="10" r="3"></circle></svg>
                        <?= htmlspecialchars($dev['location']) ?>
                    </span>
                    <span class="device-meta-item" style="color: var(--success-green); font-weight: 500;">
                        <span style="width: 8px; height: 8px; border-radius: 50%; background: var(--success-green);"></span>
                        <?= htmlspecialchars($dev['status']) ?>
                    </span>
                </div>
            </div>
            <div style="text-align: right; background: var(--very-light-blue); padding: 12px 24px; border-radius: var(--radius-md);">
                <div style="font-size: 12px; color: var(--primary-blue); font-weight: 600; margin-bottom: 4px; text-transform: uppercase; letter-spacing: 0.5px;">Today's Income</div>
                <div style="font-size: 24px; font-weight: 700; color: var(--primary-navy);">+<?= CURRENCY ?><?= number_format($dev['today_revenue'], 2) ?></div>
            </div>
        </div>
        
        <div class="device-body">
            <h3 style="font-size: 13px; color: var(--primary-navy); margin-bottom: 16px; text-transform: uppercase; letter-spacing: 0.5px; font-weight: 600;">Device Performance Overview</h3>
            <div class="perf-grid">
                <div class="perf-card">
                    <div class="perf-label">Rentals Today</div>
                    <div class="perf-value"><?= number_format($dev['today_rentals']) ?></div>
                </div>
                <div class="perf-card">
                    <div class="perf-label">Total Rentals</div>
                    <div class="perf-value"><?= number_format($dev['total_rentals']) ?></div>
                </div>
                <div class="perf-card">
                    <div class="perf-label">Today's Revenue</div>
                    <div class="perf-value" style="color: var(--success-green);"><?= CURRENCY ?><?= number_format($dev['today_revenue'], 2) ?></div>
                </div>
                <div class="perf-card">
                    <div class="perf-label">Total Revenue</div>
                    <div class="perf-value" style="color: var(--primary-blue);"><?= CURRENCY ?><?= number_format($dev['total_revenue'], 2) ?></div>
                </div>
            </div>
        </div>
    </div>
    <?php endforeach; ?>

<?php endif; ?>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
