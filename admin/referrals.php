<?php
require_once __DIR__ . '/includes/admin-auth.php';
require_once __DIR__ . '/../config/database.php';

$pageTitle = "Referral Network";
require_once __DIR__ . '/includes/header.php';

$stmt = $pdo->query("SELECT u.name as user_name, r.name as referrer_name, u.created_at 
                     FROM users u 
                     JOIN users r ON u.referred_by = r.id 
                     ORDER BY u.created_at DESC");
$referrals = $stmt->fetchAll();
?>

<div class="admin-card">
    <div class="card-header">
        <h2>Referral Tracking</h2>
    </div>
    <div class="table-responsive">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>User</th>
                    <th>Referred By</th>
                    <th>Date Joined</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($referrals as $ref): ?>
                <tr>
                    <td><?= htmlspecialchars($ref['user_name']) ?></td>
                    <td><?= htmlspecialchars($ref['referrer_name']) ?></td>
                    <td><?= $ref['created_at'] ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
