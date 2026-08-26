<?php
require_once __DIR__ . '/includes/admin-auth.php';
require_once __DIR__ . '/../config/database.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && verify_csrf($_POST['csrf_token'] ?? '')) {
    foreach ($_POST['settings'] as $key => $value) {
        $stmt = $pdo->prepare("INSERT INTO settings (setting_key, setting_value) VALUES (?, ?) 
                               ON CONFLICT(setting_key) DO UPDATE SET setting_value = EXCLUDED.setting_value");
        $stmt->execute([$key, $value]);
    }
    $success = "Settings updated successfully";
}

$pageTitle = "System Settings";
require_once __DIR__ . '/includes/header.php';

// Fetch current settings
$stmt = $pdo->query("SELECT * FROM settings");
$settings_raw = $stmt->fetchAll();
$settings = [];
foreach ($settings_raw as $s) { $settings[$s['setting_key']] = $s['setting_value']; }
?>

<div class="admin-card">
    <div class="card-header">
        <h2>General Settings</h2>
    </div>
    <form method="POST" style="padding: 24px;">
        <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">
        
        <?php if(isset($success)): ?>
            <div class="alert alert-success"><?= $success ?></div>
        <?php endif; ?>

        <div class="form-group" style="margin-bottom: 20px;">
            <label>App Name</label>
            <input type="text" name="settings[app_name]" class="form-control" value="<?= htmlspecialchars($settings['app_name'] ?? 'PowerEarn') ?>">
        </div>
        
        <div class="form-group" style="margin-bottom: 20px;">
            <label>Min Withdrawal (<?= CURRENCY ?>)</label>
            <input type="number" name="settings[min_withdraw]" class="form-control" value="<?= htmlspecialchars($settings['min_withdraw'] ?? '500') ?>">
        </div>

        <div class="form-group" style="margin-bottom: 20px;">
            <label>Level 1 Commission (%)</label>
            <input type="number" name="settings[ref_l1]" class="form-control" value="<?= htmlspecialchars($settings['ref_l1'] ?? '10') ?>">
        </div>

        <button type="submit" class="btn btn-primary">Save Settings</button>
    </form>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
