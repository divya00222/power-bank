<?php
// dashboard/team.php
require_once __DIR__ . '/includes/header.php';

$user_id = $_SESSION['user_id'];

// Get Stats
// Total Members
$stmt = $pdo->prepare("SELECT COUNT(*) FROM users WHERE referred_by = ?");
$stmt->execute([$user_id]);
$total_members = $stmt->fetchColumn();

// Active Members (Has an active investment)
$stmt = $pdo->prepare("SELECT COUNT(DISTINCT u.id) FROM users u JOIN investments i ON u.id = i.user_id WHERE u.referred_by = ? AND i.status = 'active'");
$stmt->execute([$user_id]);
$active_members = $stmt->fetchColumn();

// Team Earnings
$stmt = $pdo->prepare("SELECT SUM(amount) FROM transactions WHERE user_id = ? AND type = 'referral' AND status = 'completed'");
$stmt->execute([$user_id]);
$team_earnings = $stmt->fetchColumn() ?: 0;

// Filters & Pagination
$search = trim($_GET['search'] ?? '');
$filter_status = $_GET['status'] ?? 'all';
$page = max(1, intval($_GET['page'] ?? 1));
$limit = 10;
$offset = ($page - 1) * $limit;

// Base query for members
$query = "SELECT u.id, u.name, u.email, u.created_at,
          (SELECT p.name FROM investments i JOIN plans p ON i.plan_id = p.id WHERE i.user_id = u.id AND i.status = 'active' ORDER BY i.id DESC LIMIT 1) as plan_name,
          (SELECT COUNT(*) FROM investments WHERE user_id = u.id AND status = 'active') as active_count,
          (SELECT SUM(amount) FROM transactions WHERE type='referral' AND user_id=? AND description LIKE '%' || u.name || '%') as income_generated
          FROM users u 
          WHERE u.referred_by = ?";

$params = [$user_id, $user_id];

if ($search) {
    $query .= " AND (u.name LIKE ? OR u.email LIKE ?)";
    $params[] = "%$search%";
    $params[] = "%$search%";
}

if ($filter_status === 'active') {
    $query .= " AND (SELECT COUNT(*) FROM investments WHERE user_id = u.id AND status = 'active') > 0";
} elseif ($filter_status === 'inactive') {
    $query .= " AND (SELECT COUNT(*) FROM investments WHERE user_id = u.id AND status = 'active') = 0";
}

// Count total rows for pagination
// Simple replace for sqlite compatible count
$count_query = "SELECT COUNT(*) FROM (" . $query . ")";
$stmt_count = $pdo->prepare($count_query);
$stmt_count->execute($params);
$total_rows = $stmt_count->fetchColumn();
$total_pages = max(1, ceil($total_rows / $limit));

// Add ordering and limits
$query .= " ORDER BY u.created_at DESC LIMIT $limit OFFSET $offset";

$stmt_members = $pdo->prepare($query);
$stmt_members->execute($params);
$members = $stmt_members->fetchAll();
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
    border-radius: var(--radius-lg);
    border: 1px solid var(--border-color);
    box-shadow: var(--shadow-sm);
    display: flex;
    align-items: center;
    gap: 20px;
}
.stat-icon {
    width: 56px;
    height: 56px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
}
.stat-content .label {
    font-size: 14px;
    color: var(--text-secondary);
    margin-bottom: 4px;
    font-weight: 500;
}
.stat-content .value {
    font-size: 28px;
    font-weight: 700;
    color: var(--primary-navy);
}

.team-card {
    background: var(--white);
    border-radius: var(--radius-lg);
    border: 1px solid var(--border-color);
    box-shadow: var(--shadow-sm);
    overflow: hidden;
}
.team-toolbar {
    padding: 20px 24px;
    border-bottom: 1px solid var(--border-color);
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 16px;
}
.search-form {
    display: flex;
    gap: 12px;
    flex: 1;
    max-width: 500px;
}
.search-input {
    flex: 1;
    padding: 10px 16px;
    border: 1px solid var(--border-color);
    border-radius: var(--radius-sm);
    font-size: 14px;
    outline: none;
    transition: border-color 0.2s;
}
.search-input:focus {
    border-color: var(--primary-blue);
}
.filter-select {
    padding: 10px 16px;
    border: 1px solid var(--border-color);
    border-radius: var(--radius-sm);
    font-size: 14px;
    background: var(--white);
    outline: none;
}
.pagination {
    display: flex;
    justify-content: center;
    align-items: center;
    gap: 8px;
    padding: 20px;
}
.page-btn {
    padding: 8px 16px;
    border: 1px solid var(--border-color);
    background: var(--white);
    color: var(--text-dark);
    border-radius: var(--radius-sm);
    text-decoration: none;
    font-size: 14px;
    font-weight: 500;
    transition: all 0.2s;
}
.page-btn:hover:not(.disabled) {
    background: var(--very-light-blue);
    color: var(--primary-blue);
    border-color: var(--primary-blue);
}
.page-btn.active {
    background: var(--primary-blue);
    color: white;
    border-color: var(--primary-blue);
}
.page-btn.disabled {
    opacity: 0.5;
    cursor: not-allowed;
}

@media (max-width: 768px) {
    .stats-grid {
        grid-template-columns: 1fr;
    }
    .search-form {
        flex-direction: column;
        max-width: 100%;
    }
}
</style>

<div class="dashboard-page-header">
    <h1 style="color: var(--primary-navy); margin-bottom: 8px;">My Team</h1>
    <p>Manage your referrals and view team performance.</p>
</div>

<!-- Stats -->
<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon" style="background: rgba(18, 87, 214, 0.1); color: var(--primary-blue);">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M23 21v-2a4 4 0 0 0-3-3.87"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path></svg>
        </div>
        <div class="stat-content">
            <div class="label">Total Members</div>
            <div class="value"><?= number_format($total_members) ?></div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon" style="background: rgba(34, 197, 94, 0.1); color: var(--success-green);">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path><polyline points="22 4 12 14.01 9 11.01"></polyline></svg>
        </div>
        <div class="stat-content">
            <div class="label">Active Today</div>
            <div class="value"><?= number_format($active_members) ?></div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon" style="background: rgba(234, 179, 8, 0.1); color: #ca8a04;">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="12" y1="1" x2="12" y2="23"></line><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"></path></svg>
        </div>
        <div class="stat-content">
            <div class="label">Team Earnings</div>
            <div class="value"><?= CURRENCY ?><?= number_format($team_earnings, 2) ?></div>
        </div>
    </div>
</div>

<div class="team-card">
    <div class="team-toolbar">
        <form method="GET" class="search-form">
            <input type="text" name="search" class="search-input" placeholder="Search by name or email..." value="<?= htmlspecialchars($search) ?>">
            <select name="status" class="filter-select">
                <option value="all" <?= $filter_status == 'all' ? 'selected' : '' ?>>All Status</option>
                <option value="active" <?= $filter_status == 'active' ? 'selected' : '' ?>>Active Plans</option>
                <option value="inactive" <?= $filter_status == 'inactive' ? 'selected' : '' ?>>Inactive</option>
            </select>
            <button type="submit" class="btn btn-primary" style="padding: 10px 20px;">Filter</button>
        </form>
    </div>

    <div class="table-responsive">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Member Info</th>
                    <th>Plan</th>
                    <th>Join Date</th>
                    <th>Income</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($members)): ?>
                <tr>
                    <td colspan="5" style="text-align: center; padding: 40px; color: var(--text-secondary);">
                        No team members found. Start referring people using your invite link!
                    </td>
                </tr>
                <?php else: ?>
                    <?php foreach ($members as $m): ?>
                    <tr>
                        <td data-label="Member Info">
                            <div style="font-weight: 600; color: var(--primary-navy);"><?= htmlspecialchars($m['name']) ?></div>
                            <div style="font-size: 12px; color: var(--text-secondary);"><?= htmlspecialchars($m['email']) ?></div>
                        </td>
                        <td data-label="Plan">
                            <?php if ($m['active_count'] > 0): ?>
                                <span style="font-weight: 500; color: var(--primary-navy);"><?= htmlspecialchars($m['plan_name']) ?></span>
                            <?php else: ?>
                                <span style="color: var(--text-secondary); font-style: italic;">None</span>
                            <?php endif; ?>
                        </td>
                        <td data-label="Join Date" style="color: var(--text-dark);"><?= date('M d, Y', strtotime($m['created_at'])) ?></td>
                        <td data-label="Income" style="font-weight: 600; color: var(--success-green);">
                            +<?= CURRENCY ?><?= number_format($m['income_generated'] ?: 0, 2) ?>
                        </td>
                        <td data-label="Status">
                            <?php if ($m['active_count'] > 0): ?>
                                <span class="badge badge-active">Active</span>
                            <?php else: ?>
                                <span class="badge" style="background: rgba(100, 116, 139, 0.1); color: var(--text-secondary);">Inactive</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <?php if ($total_pages > 1): ?>
    <div class="pagination">
        <?php 
            $query_params = $_GET;
            
            // Previous button
            $query_params['page'] = $page - 1;
            $prev_url = "?" . http_build_query($query_params);
            if ($page > 1) {
                echo "<a href='$prev_url' class='page-btn'>&laquo; Prev</a>";
            } else {
                echo "<span class='page-btn disabled'>&laquo; Prev</span>";
            }

            // Page numbers
            for ($i = 1; $i <= $total_pages; $i++) {
                $query_params['page'] = $i;
                $url = "?" . http_build_query($query_params);
                $active = ($i == $page) ? 'active' : '';
                echo "<a href='$url' class='page-btn $active'>$i</a>";
            }

            // Next button
            $query_params['page'] = $page + 1;
            $next_url = "?" . http_build_query($query_params);
            if ($page < $total_pages) {
                echo "<a href='$next_url' class='page-btn'>Next &raquo;</a>";
            } else {
                echo "<span class='page-btn disabled'>Next &raquo;</span>";
            }
        ?>
    </div>
    <?php endif; ?>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
