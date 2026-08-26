<?php
require_once __DIR__ . '/includes/header.php';

// Action: Activate/Deactivate
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['toggle_status'])) {
    if (!verify_csrf($_POST['csrf_token'] ?? '')) {
        die("Invalid security token.");
    }
    $uid = (int)$_POST['id'];
    $stmt = $pdo->prepare("SELECT status FROM users WHERE id = ?");
    $stmt->execute([$uid]);
    $u = $stmt->fetch();
    if ($u) {
        $new_status = $u['status'] === 'active' ? 'banned' : 'active';
        $pdo->prepare("UPDATE users SET status = ? WHERE id = ?")->execute([$new_status, $uid]);
        log_admin_action($pdo, 'Toggle User Status', "User ID $uid status changed to $new_status");
        header("Location: users.php");
        exit;
    }
}

// Search and list
$search = trim($_GET['search'] ?? '');
$query = "SELECT * FROM users WHERE role = 'user'";
$params = [];

if ($search) {
    $query .= " AND (name LIKE ? OR email LIKE ? OR mobile LIKE ?)";
    $params = ["%$search%", "%$search%", "%$search%"];
}
$query .= " ORDER BY id DESC LIMIT 50";

$stmt = $pdo->prepare($query);
$stmt->execute($params);
$users = $stmt->fetchAll();
?>

<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px;">
    <h1 style="margin: 0;">Manage Users</h1>
    <form method="GET" style="display: flex; gap: 8px;">
        <input type="text" name="search" value="<?= htmlspecialchars($search) ?>" placeholder="Search users..." style="padding: 8px 12px; border: 1px solid var(--border-color); border-radius: 6px; width: 250px;">
        <button type="submit" class="btn btn-primary">Search</button>
    </form>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="data-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>User</th>
                    <th>Mobile</th>
                    <th>Balance</th>
                    <th>Joined</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($users as $u): ?>
                <tr>
                    <td><?= $u['id'] ?></td>
                    <td>
                        <div style="font-weight: 600; color: var(--admin-primary);"><?= htmlspecialchars($u['name']) ?></div>
                        <div style="font-size: 12px; color: var(--text-secondary);"><?= htmlspecialchars($u['email']) ?></div>
                    </td>
                    <td><?= htmlspecialchars($u['mobile']) ?></td>
                    <td style="font-weight: 600;"><?= CURRENCY ?><?= number_format($u['balance'], 2) ?></td>
                    <td><?= date('Y-m-d', strtotime($u['created_at'])) ?></td>
                    <td>
                        <?php if($u['status'] === 'active'): ?>
                            <span class="badge bg-success-light">Active</span>
                        <?php else: ?>
                            <span class="badge bg-danger-light">Banned</span>
                        <?php endif; ?>
                    </td>
                    <td style="display: flex; gap: 8px;">
                        <a href="user_view.php?id=<?= $u['id'] ?>" class="btn btn-outline" style="padding: 4px 8px; font-size: 12px;">View</a>
                        <form method="POST" style="margin: 0;">
                            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>">
                            <input type="hidden" name="toggle_status" value="1">
                            <input type="hidden" name="id" value="<?= $u['id'] ?>">
                            <button type="submit" class="btn <?= $u['status'] === 'active' ? 'btn-danger' : 'btn-success' ?>" style="padding: 4px 8px; font-size: 12px;" onclick="return confirm('Are you sure?')">
                                <?= $u['status'] === 'active' ? 'Ban' : 'Unban' ?>
                            </button>
                        </form>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
