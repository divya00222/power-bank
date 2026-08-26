<?php
require_once __DIR__ . '/includes/header.php';

// Handle Add/Edit/Delete
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf($_POST['csrf_token'] ?? '')) {
        die("Invalid security token.");
    }
    $action = $_POST['action'] ?? '';
    if ($action === 'create' || $action === 'update') {
        $name = $_POST['name'];
        $price = (float)$_POST['price'];
        $daily_profit = (float)$_POST['daily_profit'];
        $validity_days = (int)$_POST['validity_days'];
        $total_return = (float)$_POST['total_return'];
        $is_active = (int)($_POST['is_active'] ?? 1);
        
        if ($action === 'create') {
            $stmt = $pdo->prepare("INSERT INTO plans (name, price, daily_profit, validity_days, total_return, is_active) VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->execute([$name, $price, $daily_profit, $validity_days, $total_return, $is_active]);
            log_admin_action($pdo, 'Create Plan', "Plan: $name");
        } else {
            $id = (int)$_POST['id'];
            $stmt = $pdo->prepare("UPDATE plans SET name=?, price=?, daily_profit=?, validity_days=?, total_return=?, is_active=? WHERE id=?");
            $stmt->execute([$name, $price, $daily_profit, $validity_days, $total_return, $is_active, $id]);
            log_admin_action($pdo, 'Update Plan', "Plan ID: $id");
        }
        header("Location: plans.php");
        exit;
    } elseif ($action === 'delete') {
        $id = (int)$_POST['id'];
        $pdo->prepare("UPDATE plans SET is_active=0 WHERE id=?")->execute([$id]);
        log_admin_action($pdo, 'Disable Plan', "Plan ID: $id");
        header("Location: plans.php");
        exit;
    }
}

$plans = $pdo->query("SELECT * FROM plans")->fetchAll();
?>

<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px;">
    <h1 style="margin: 0;">Manage Plans</h1>
    <button onclick="document.getElementById('planModal').style.display='block'" class="btn btn-primary">+ Add New Plan</button>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="data-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Plan Name</th>
                    <th>Price</th>
                    <th>Daily Profit</th>
                    <th>Validity</th>
                    <th>Total Return</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($plans as $p): ?>
                <tr>
                    <td><?= $p['id'] ?></td>
                    <td style="font-weight: 600;"><?= htmlspecialchars($p['name']) ?></td>
                    <td><?= CURRENCY ?><?= number_format($p['price'], 2) ?></td>
                    <td style="color: var(--success);"><?= CURRENCY ?><?= number_format($p['daily_profit'], 2) ?></td>
                    <td><?= $p['validity_days'] ?> Days</td>
                    <td style="font-weight: 600;"><?= CURRENCY ?><?= number_format($p['total_return'], 2) ?></td>
                    <td>
                        <?php if($p['is_active']): ?>
                            <span class="badge bg-success-light">Active</span>
                        <?php else: ?>
                            <span class="badge bg-danger-light">Disabled</span>
                        <?php endif; ?>
                    </td>
                    <td style="display: flex; gap: 8px;">
                        <button class="btn btn-outline" style="padding: 4px 8px; font-size: 12px;" onclick='editPlan(<?= json_encode($p) ?>)'>Edit</button>
                        <form method="POST" style="margin: 0;" onsubmit="return confirm('Are you sure you want to disable this plan?')">
                            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>">
                            <input type="hidden" name="action" value="delete">
                            <input type="hidden" name="id" value="<?= $p['id'] ?>">
                            <button type="submit" class="btn btn-danger" style="padding: 4px 8px; font-size: 12px;">Disable</button>
                        </form>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Modal -->
<div id="planModal" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 1000; align-items: center; justify-content: center;">
    <div style="background: white; padding: 32px; border-radius: 12px; width: 100%; max-width: 500px; margin: 50px auto;">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px;">
            <h2 style="margin: 0;" id="modalTitle">Add Plan</h2>
            <button onclick="document.getElementById('planModal').style.display='none'" style="background: none; border: none; font-size: 24px; cursor: pointer;">&times;</button>
        </div>
        <form method="POST" id="planForm">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>">
            <input type="hidden" name="action" id="planAction" value="create">
            <input type="hidden" name="id" id="planId" value="">
            
            <div style="margin-bottom: 16px;">
                <label style="display: block; margin-bottom: 8px; font-weight: 500;">Plan Name</label>
                <input type="text" name="name" id="planName" required style="width: 100%; padding: 10px; border: 1px solid var(--border-color); border-radius: 6px; box-sizing: border-box;">
            </div>
            
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px; margin-bottom: 16px;">
                <div>
                    <label style="display: block; margin-bottom: 8px; font-weight: 500;">Price (<?= CURRENCY ?>)</label>
                    <input type="number" step="0.01" name="price" id="planPrice" required style="width: 100%; padding: 10px; border: 1px solid var(--border-color); border-radius: 6px; box-sizing: border-box;">
                </div>
                <div>
                    <label style="display: block; margin-bottom: 8px; font-weight: 500;">Daily Profit (<?= CURRENCY ?>)</label>
                    <input type="number" step="0.01" name="daily_profit" id="planDaily" required style="width: 100%; padding: 10px; border: 1px solid var(--border-color); border-radius: 6px; box-sizing: border-box;">
                </div>
            </div>
            
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px; margin-bottom: 16px;">
                <div>
                    <label style="display: block; margin-bottom: 8px; font-weight: 500;">Validity (Days)</label>
                    <input type="number" name="validity_days" id="planValidity" required style="width: 100%; padding: 10px; border: 1px solid var(--border-color); border-radius: 6px; box-sizing: border-box;">
                </div>
                <div>
                    <label style="display: block; margin-bottom: 8px; font-weight: 500;">Total Return (<?= CURRENCY ?>)</label>
                    <input type="number" step="0.01" name="total_return" id="planTotal" required style="width: 100%; padding: 10px; border: 1px solid var(--border-color); border-radius: 6px; box-sizing: border-box;">
                </div>
            </div>
            
            <div style="margin-bottom: 24px;">
                <label style="display: block; margin-bottom: 8px; font-weight: 500;">Status</label>
                <select name="is_active" id="planStatus" style="width: 100%; padding: 10px; border: 1px solid var(--border-color); border-radius: 6px; box-sizing: border-box;">
                    <option value="1">Active</option>
                    <option value="0">Disabled</option>
                </select>
            </div>
            
            <button type="submit" class="btn btn-primary" style="width: 100%;">Save Plan</button>
        </form>
    </div>
</div>

<script>
function editPlan(p) {
    document.getElementById('modalTitle').innerText = 'Edit Plan';
    document.getElementById('planAction').value = 'update';
    document.getElementById('planId').value = p.id;
    document.getElementById('planName').value = p.name;
    document.getElementById('planPrice').value = p.price;
    document.getElementById('planDaily').value = p.daily_profit;
    document.getElementById('planValidity').value = p.validity_days;
    document.getElementById('planTotal').value = p.total_return;
    document.getElementById('planStatus').value = p.is_active;
    document.getElementById('planModal').style.display = 'block';
}

// Simple calc
document.getElementById('planDaily').addEventListener('input', updateCalc);
document.getElementById('planValidity').addEventListener('input', updateCalc);

function updateCalc() {
    let daily = parseFloat(document.getElementById('planDaily').value) || 0;
    let days = parseInt(document.getElementById('planValidity').value) || 0;
    document.getElementById('planTotal').value = (daily * days).toFixed(2);
}
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
