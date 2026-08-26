<?php
// dashboard/transactions.php
require_once __DIR__ . '/includes/header.php';

$user_id = $_SESSION['user_id'];

// Filters & Pagination
$search = trim($_GET['search'] ?? '');
$filter_type = $_GET['type'] ?? 'all';
$filter_status = $_GET['status'] ?? 'all';
$filter_date = $_GET['date'] ?? 'all';
$page = max(1, intval($_GET['page'] ?? 1));
$limit = 15;
$offset = ($page - 1) * $limit;

// Base query
$query = "SELECT * FROM transactions WHERE user_id = ?";
$params = [$user_id];

if ($search) {
    // Search by ID or description
    $query .= " AND (id LIKE ? OR description LIKE ?)";
    $params[] = "%$search%";
    $params[] = "%$search%";
}

if ($filter_type !== 'all') {
    $query .= " AND type = ?";
    $params[] = $filter_type;
}

if ($filter_status !== 'all') {
    $query .= " AND status = ?";
    $params[] = $filter_status;
}

if ($filter_date !== 'all') {
    if ($filter_date === 'today') {
        $query .= " AND DATE(created_at) = DATE('now')";
    } elseif ($filter_date === '7days') {
        $query .= " AND created_at >= date('now', '-7 days')";
    } elseif ($filter_date === '30days') {
        $query .= " AND created_at >= date('now', '-30 days')";
    }
}

// Count total for pagination
$count_query = "SELECT COUNT(*) FROM (" . $query . ")";
$stmt_count = $pdo->prepare($count_query);
$stmt_count->execute($params);
$total_rows = $stmt_count->fetchColumn();
$total_pages = max(1, ceil($total_rows / $limit));

// Add ordering and limits
$query .= " ORDER BY created_at DESC LIMIT $limit OFFSET $offset";

$stmt_tx = $pdo->prepare($query);
$stmt_tx->execute($params);
$transactions = $stmt_tx->fetchAll();
?>

<style>
.tx-card {
    background: var(--white);
    border-radius: var(--radius-lg);
    border: 1px solid var(--border-color);
    box-shadow: var(--shadow-sm);
    overflow: hidden;
}
.tx-toolbar {
    padding: 20px 24px;
    border-bottom: 1px solid var(--border-color);
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 16px;
    background: #fafafa;
}
.filter-form {
    display: flex;
    gap: 12px;
    flex: 1;
    flex-wrap: wrap;
}
.filter-input, .filter-select {
    padding: 10px 16px;
    border: 1px solid var(--border-color);
    border-radius: var(--radius-sm);
    font-size: 14px;
    background: var(--white);
    outline: none;
    transition: border-color 0.2s;
}
.filter-input {
    flex: 1;
    min-width: 200px;
}
.filter-input:focus, .filter-select:focus {
    border-color: var(--primary-blue);
}
.tx-type-profit { color: var(--success-green); }
.tx-type-referral { color: var(--primary-blue); }
.tx-type-deposit { color: #8b5cf6; }
.tx-type-withdrawal { color: var(--danger-red); }
.tx-type-investment { color: #f59e0b; }
.tx-type-refund { color: #64748b; }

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
</style>

<div class="dashboard-page-header">
    <h1 style="color: var(--primary-navy); margin-bottom: 8px;">Transactions</h1>
    <p>View your complete financial history on the platform.</p>
</div>

<div class="tx-card">
    <div class="tx-toolbar">
        <form method="GET" class="filter-form">
            <input type="text" name="search" class="filter-input" placeholder="Search by ID or description..." value="<?= htmlspecialchars($search) ?>">
            
            <select name="type" class="filter-select">
                <option value="all" <?= $filter_type == 'all' ? 'selected' : '' ?>>All Types</option>
                <option value="deposit" <?= $filter_type == 'deposit' ? 'selected' : '' ?>>Deposit</option>
                <option value="investment" <?= $filter_type == 'investment' ? 'selected' : '' ?>>Investment</option>
                <option value="profit" <?= $filter_type == 'profit' ? 'selected' : '' ?>>Daily Profit</option>
                <option value="referral" <?= $filter_type == 'referral' ? 'selected' : '' ?>>Referral Bonus</option>
                <option value="withdrawal" <?= $filter_type == 'withdrawal' ? 'selected' : '' ?>>Withdrawal</option>
                <option value="refund" <?= $filter_type == 'refund' ? 'selected' : '' ?>>Refund</option>
            </select>
            
            <select name="status" class="filter-select">
                <option value="all" <?= $filter_status == 'all' ? 'selected' : '' ?>>All Status</option>
                <option value="completed" <?= $filter_status == 'completed' ? 'selected' : '' ?>>Completed</option>
                <option value="pending" <?= $filter_status == 'pending' ? 'selected' : '' ?>>Pending</option>
                <option value="failed" <?= $filter_status == 'failed' ? 'selected' : '' ?>>Failed</option>
            </select>
            
            <select name="date" class="filter-select">
                <option value="all" <?= $filter_date == 'all' ? 'selected' : '' ?>>All Time</option>
                <option value="today" <?= $filter_date == 'today' ? 'selected' : '' ?>>Today</option>
                <option value="7days" <?= $filter_date == '7days' ? 'selected' : '' ?>>Last 7 Days</option>
                <option value="30days" <?= $filter_date == '30days' ? 'selected' : '' ?>>Last 30 Days</option>
            </select>
            
            <button type="submit" class="btn btn-primary" style="padding: 10px 20px;">Filter</button>
        </form>
    </div>

    <div class="table-responsive">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Txn ID</th>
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
                    <td colspan="6" style="text-align: center; padding: 40px; color: var(--text-secondary);">
                        <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" style="margin-bottom: 12px; opacity: 0.5;"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline><line x1="16" y1="13" x2="8" y2="13"></line><line x1="16" y1="17" x2="8" y2="17"></line><polyline points="10 9 9 9 8 9"></polyline></svg>
                        <br>No transactions found matching your criteria.
                    </td>
                </tr>
                <?php else: ?>
                    <?php foreach ($transactions as $tx): ?>
                    <?php
                        $type_class = 'tx-type-' . strtolower(str_replace(' ', '', $tx['type']));
                        $is_positive = in_array($tx['type'], ['profit', 'referral', 'deposit', 'refund']);
                        $sign = $is_positive ? '+' : '-';
                        
                        // Fallback type class if css is missing
                        if (!in_array($tx['type'], ['profit', 'referral', 'deposit', 'withdrawal', 'investment', 'refund'])) {
                            $type_class = 'tx-type-refund';
                        }
                    ?>
                    <tr>
                        <td data-label="Txn ID" style="font-family: monospace; color: var(--text-secondary); font-size: 13px;">
                            #TXN-<?= str_pad($tx['id'], 6, '0', STR_PAD_LEFT) ?>
                        </td>
                        <td data-label="Date" style="color: var(--text-dark); white-space: nowrap;">
                            <?= date('M d, Y h:i A', strtotime($tx['created_at'])) ?>
                        </td>
                        <td data-label="Type">
                            <span style="text-transform: capitalize; font-weight: 600; white-space: nowrap;" class="<?= $type_class ?>">
                                <?= htmlspecialchars($tx['type']) ?>
                            </span>
                        </td>
                        <td data-label="Description" style="color: var(--text-secondary); min-width: 200px;">
                            <?= htmlspecialchars($tx['description']) ?>
                        </td>
                        <td data-label="Amount" style="font-weight: 700; color: <?= $is_positive ? 'var(--success-green)' : 'var(--danger-red)' ?>; white-space: nowrap;">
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
                // Show a small window around the current page
                if ($i == 1 || $i == $total_pages || ($i >= $page - 2 && $i <= $page + 2)) {
                    $query_params['page'] = $i;
                    $url = "?" . http_build_query($query_params);
                    $active = ($i == $page) ? 'active' : '';
                    echo "<a href='$url' class='page-btn $active'>$i</a>";
                } elseif ($i == $page - 3 || $i == $page + 3) {
                    echo "<span class='page-btn disabled'>...</span>";
                }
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
