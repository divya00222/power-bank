<?php
require_once '../config/config.php';
require_once '../config/database.php';

// Handle form submissions
$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action'])) {
        $action = $_POST['action'];

        // Handle Add / Edit
        if ($action === 'save_plan') {
            $id = isset($_POST['id']) ? intval($_POST['id']) : 0;
            $name = trim($_POST['name']);
            $price = floatval($_POST['price']);
            $daily_profit = floatval($_POST['daily_profit']);
            $validity_days = intval($_POST['validity_days']);
            $total_return = floatval($_POST['total_return']);
            
            // File upload logic for image
            $imageName = $_POST['existing_image'] ?? '';
            
            if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
                $uploadDir = '../uploads/';
                if (!is_dir($uploadDir)) {
                    mkdir($uploadDir, 0755, true);
                }
                
                $fileTmp = $_FILES['image']['tmp_name'];
                $fileName = time() . '_' . basename($_FILES['image']['name']);
                $destPath = $uploadDir . $fileName;
                
                if (move_uploaded_file($fileTmp, $destPath)) {
                    $imageName = $fileName;
                } else {
                    $error = "Failed to upload image.";
                }
            }

            if (empty($error)) {
                if ($id > 0) {
                    // Update
                    $stmt = $pdo->prepare("UPDATE plans SET name=?, price=?, daily_profit=?, validity_days=?, total_return=?, image=? WHERE id=?");
                    $stmt->execute([$name, $price, $daily_profit, $validity_days, $total_return, $imageName, $id]);
                    $success = "Plan updated successfully.";
                } else {
                    // Insert
                    $stmt = $pdo->prepare("INSERT INTO plans (name, price, daily_profit, validity_days, total_return, image) VALUES (?, ?, ?, ?, ?, ?)");
                    $stmt->execute([$name, $price, $daily_profit, $validity_days, $total_return, $imageName]);
                    $success = "New plan added successfully.";
                }
            }
        }
        
        // Handle Toggle Status
        if ($action === 'toggle_status') {
            $id = intval($_POST['id']);
            $current_status = intval($_POST['current_status']);
            $new_status = $current_status === 1 ? 0 : 1;
            
            $stmt = $pdo->prepare("UPDATE plans SET is_active = ? WHERE id = ?");
            $stmt->execute([$new_status, $id]);
            $success = "Plan status updated.";
        }
    }
}

// Fetch all plans
$stmt = $pdo->query("SELECT * FROM plans ORDER BY id DESC");
$plans = $stmt->fetchAll();

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Plans - Admin Panel</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= APP_URL ?>/assets/css/style.css">
    <link rel="stylesheet" href="<?= APP_URL ?>/assets/css/dashboard.css">
    <style>
        .admin-table {
            width: 100%;
            border-collapse: collapse;
            background: var(--white);
            border-radius: var(--radius-md);
            overflow: hidden;
            box-shadow: var(--shadow-sm);
        }
        .admin-table th, .admin-table td {
            padding: 12px 16px;
            text-align: left;
            border-bottom: 1px solid var(--border-color);
        }
        .admin-table th {
            background: var(--very-light-blue);
            font-weight: 600;
            color: var(--primary-navy);
        }
        .admin-table img {
            max-width: 50px;
            border-radius: 4px;
        }
        .action-btns {
            display: flex;
            gap: 8px;
        }
        .btn-sm {
            padding: 6px 12px;
            font-size: 13px;
        }
        .btn-danger {
            background: var(--danger-red);
            color: white;
            border: none;
        }
        
        /* Modal Styles */
        .modal {
            display: none; 
            position: fixed; 
            z-index: 1000; 
            left: 0;
            top: 0;
            width: 100%; 
            height: 100%; 
            overflow: auto; 
            background-color: rgba(0,0,0,0.5); 
            align-items: center;
            justify-content: center;
        }
        .modal-content {
            background-color: var(--white);
            padding: 24px;
            border-radius: var(--radius-md);
            width: 100%;
            max-width: 500px;
            box-shadow: var(--shadow-lg);
            position: relative;
        }
        .close-btn {
            position: absolute;
            top: 16px;
            right: 20px;
            font-size: 24px;
            cursor: pointer;
            color: var(--text-secondary);
        }
        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 16px;
        }
        .full-width {
            grid-column: 1 / -1;
        }
    </style>
</head>
<body class="dashboard-body">
    <div class="dashboard-wrapper">
        <aside class="dashboard-sidebar">
            <div class="sidebar-brand">
                <a href="<?= APP_URL ?>/admin/index.php" class="logo">
                    <span style="color: var(--danger-red);">Admin Panel</span>
                </a>
            </div>
            <nav class="sidebar-nav">
                <a href="<?= APP_URL ?>/admin/index.php">Dashboard</a>
                <a href="<?= APP_URL ?>/admin/users.php">Users</a>
                <a href="<?= APP_URL ?>/admin/plans.php" class="active">Plans</a>
                <a href="<?= APP_URL ?>/admin/investments.php">Investments</a>
                <a href="<?= APP_URL ?>/admin/withdrawals.php">Withdrawals</a>
            </nav>
            <div class="sidebar-bottom">
                <a href="<?= APP_URL ?>/logout.php" class="logout-btn">Logout</a>
            </div>
        </aside>
        
        <main class="dashboard-content">
            <header class="dashboard-header">
                <div class="header-search">
                    <input type="text" placeholder="Search Admin...">
                </div>
                <div class="header-user">
                    <div class="user-info">
                        <span class="user-name">Admin</span>
                    </div>
                </div>
            </header>
            
            <div class="dashboard-inner">
                <div class="dashboard-page-header" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px;">
                    <h1>Manage Investment Plans</h1>
                    <button class="btn btn-primary" onclick="openPlanModal()">+ Add New Plan</button>
                </div>
                
                <?php if($success): ?>
                    <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
                <?php endif; ?>
                <?php if($error): ?>
                    <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
                <?php endif; ?>
                
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>Image</th>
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
                        <?php foreach($plans as $plan): ?>
                        <tr>
                            <td>
                                <?php if($plan['image']): ?>
                                    <img src="<?= APP_URL ?>/uploads/<?= htmlspecialchars($plan['image']) ?>" alt="Plan Image">
                                <?php else: ?>
                                    <div style="width:40px; height:40px; background:#eee; border-radius:4px; display:flex; align-items:center; justify-content:center; font-size:10px;">No Img</div>
                                <?php endif; ?>
                            </td>
                            <td><strong><?= htmlspecialchars($plan['name']) ?></strong></td>
                            <td><?= CURRENCY ?><?= number_format($plan['price'], 2) ?></td>
                            <td><?= CURRENCY ?><?= number_format($plan['daily_profit'], 2) ?></td>
                            <td><?= htmlspecialchars($plan['validity_days']) ?> Days</td>
                            <td><?= CURRENCY ?><?= number_format($plan['total_return'], 2) ?></td>
                            <td>
                                <?php if($plan['is_active'] == 1): ?>
                                    <span class="badge" style="background: var(--success-green); color: white;">Active</span>
                                <?php else: ?>
                                    <span class="badge" style="background: var(--text-secondary); color: white;">Disabled</span>
                                <?php endif; ?>
                            </td>
                            <td class="action-btns">
                                <button class="btn btn-primary btn-sm" onclick="editPlan(<?= htmlspecialchars(json_encode($plan)) ?>)">Edit</button>
                                
                                <form method="POST" style="display: inline;">
                                    <input type="hidden" name="action" value="toggle_status">
                                    <input type="hidden" name="id" value="<?= $plan['id'] ?>">
                                    <input type="hidden" name="current_status" value="<?= $plan['is_active'] ?>">
                                    <button type="submit" class="btn btn-sm <?= $plan['is_active'] == 1 ? 'btn-danger' : 'btn-outline' ?>">
                                        <?= $plan['is_active'] == 1 ? 'Disable' : 'Enable' ?>
                                    </button>
                                </form>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                        
                        <?php if(empty($plans)): ?>
                        <tr>
                            <td colspan="8" style="text-align: center; padding: 30px;">No plans found.</td>
                        </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </main>
    </div>

    <!-- Add/Edit Plan Modal -->
    <div id="planModal" class="modal">
        <div class="modal-content">
            <span class="close-btn" onclick="closePlanModal()">&times;</span>
            <h2 id="modalTitle" style="margin-bottom: 20px;">Add New Plan</h2>
            
            <form method="POST" enctype="multipart/form-data">
                <input type="hidden" name="action" value="save_plan">
                <input type="hidden" name="id" id="plan_id" value="0">
                <input type="hidden" name="existing_image" id="existing_image" value="">
                
                <div class="form-grid">
                    <div class="form-group full-width">
                        <label>Plan Name</label>
                        <input type="text" name="name" id="plan_name" class="form-control" required>
                    </div>
                    
                    <div class="form-group">
                        <label>Price (<?= CURRENCY ?>)</label>
                        <input type="number" step="0.01" name="price" id="plan_price" class="form-control" required>
                    </div>
                    
                    <div class="form-group">
                        <label>Daily Profit (<?= CURRENCY ?>)</label>
                        <input type="number" step="0.01" name="daily_profit" id="plan_daily_profit" class="form-control" required>
                    </div>
                    
                    <div class="form-group">
                        <label>Validity (Days)</label>
                        <input type="number" name="validity_days" id="plan_validity_days" class="form-control" required>
                    </div>
                    
                    <div class="form-group">
                        <label>Total Return (<?= CURRENCY ?>)</label>
                        <input type="number" step="0.01" name="total_return" id="plan_total_return" class="form-control" required>
                    </div>
                    
                    <div class="form-group full-width">
                        <label>Plan Image</label>
                        <input type="file" name="image" id="plan_image" class="form-control" accept="image/*">
                        <small id="current_image_text" style="display:none; color: var(--text-secondary); margin-top: 4px;">Leave blank to keep existing image.</small>
                    </div>
                    
                    <div class="form-group full-width" style="margin-top: 10px;">
                        <button type="submit" class="btn btn-primary btn-block">Save Plan</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <script>
        const modal = document.getElementById('planModal');
        
        function openPlanModal() {
            document.getElementById('modalTitle').innerText = 'Add New Plan';
            document.getElementById('plan_id').value = '0';
            document.getElementById('plan_name').value = '';
            document.getElementById('plan_price').value = '';
            document.getElementById('plan_daily_profit').value = '';
            document.getElementById('plan_validity_days').value = '';
            document.getElementById('plan_total_return').value = '';
            document.getElementById('existing_image').value = '';
            document.getElementById('current_image_text').style.display = 'none';
            
            modal.style.display = 'flex';
        }
        
        function editPlan(plan) {
            document.getElementById('modalTitle').innerText = 'Edit Plan';
            document.getElementById('plan_id').value = plan.id;
            document.getElementById('plan_name').value = plan.name;
            document.getElementById('plan_price').value = plan.price;
            document.getElementById('plan_daily_profit').value = plan.daily_profit;
            document.getElementById('plan_validity_days').value = plan.validity_days;
            document.getElementById('plan_total_return').value = plan.total_return;
            
            document.getElementById('existing_image').value = plan.image || '';
            if(plan.image) {
                document.getElementById('current_image_text').style.display = 'block';
            } else {
                document.getElementById('current_image_text').style.display = 'none';
            }
            
            modal.style.display = 'flex';
        }
        
        function closePlanModal() {
            modal.style.display = 'none';
        }
        
        window.onclick = function(event) {
            if (event.target == modal) {
                closePlanModal();
            }
        }
    </script>
</body>
</html>
