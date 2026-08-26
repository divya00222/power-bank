<?php
// dashboard/withdraw.php
require_once __DIR__ . '/includes/header.php';

// Fetch current user balance
$stmt = $pdo->prepare("SELECT balance FROM users WHERE id = ?");
$stmt->execute([$_SESSION['user_id']]);
$user = $stmt->fetch();
$balance = floatval($user['balance']);

$message = '';
$message_type = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf($_POST['csrf_token'] ?? '')) {
        $message = "Invalid security token.";
        $message_type = "danger";
    } else {
        $amount = floatval($_POST['amount'] ?? 0);
        $method = $_POST['method'] ?? '';
        $account_id = trim($_POST['account_id'] ?? '');
        
        $allowed_methods = ['esewa', 'khalti', 'bank'];
        
        if ($amount < 100) {
            $message = "Minimum withdrawal amount is " . CURRENCY . "100.";
            $message_type = "danger";
        } elseif ($amount > $balance) {
            $message = "Insufficient balance. Your available balance is " . CURRENCY . number_format($balance, 2) . ".";
            $message_type = "danger";
        } elseif (!in_array($method, $allowed_methods)) {
            $message = "Please select a valid withdrawal method.";
            $message_type = "danger";
        } elseif (empty($account_id)) {
            $message = "Please enter your Account / Wallet ID.";
            $message_type = "danger";
        } else {
            try {
                $pdo->beginTransaction();
                
                // Deduct from available balance immediately to prevent double spend
                $update_stmt = $pdo->prepare("UPDATE users SET balance = balance - ? WHERE id = ? AND balance >= ?");
                $update_stmt->execute([$amount, $_SESSION['user_id'], $amount]);
                
                if ($update_stmt->rowCount() > 0) {
                    // Record pending transaction
                    $desc = "Withdrawal via " . ucfirst($method) . " (Account: " . htmlspecialchars($account_id) . ")";
                    $insert_stmt = $pdo->prepare("INSERT INTO transactions (user_id, type, amount, status, description) VALUES (?, 'withdrawal', ?, 'pending', ?)");
                    $insert_stmt->execute([$_SESSION['user_id'], $amount, $desc]);
                    
                    $pdo->commit();
                    $balance -= $amount; // Update local variable for display
                    $message = "Withdrawal request of " . CURRENCY . number_format($amount, 2) . " submitted successfully and is pending admin approval.";
                    $message_type = "success";
                } else {
                    $pdo->rollBack();
                    $message = "Failed to process withdrawal. Please try again.";
                    $message_type = "danger";
                }
            } catch (Exception $e) {
                $pdo->rollBack();
                $message = "Database error. Please try again.";
                $message_type = "danger";
            }
        }
    }
}

// Fetch withdrawal history
$stmt = $pdo->prepare("SELECT * FROM transactions WHERE user_id = ? AND type = 'withdrawal' ORDER BY created_at DESC");
$stmt->execute([$_SESSION['user_id']]);
$withdrawals = $stmt->fetchAll();
?>

<style>
.dashboard-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 32px;
}
.withdraw-card {
    background: var(--white);
    border-radius: var(--radius-lg);
    box-shadow: var(--shadow-sm);
    border: 1px solid var(--border-color);
    padding: 32px;
}
.balance-display {
    background: var(--very-light-blue);
    border-radius: var(--radius-md);
    padding: 24px;
    text-align: center;
    margin-bottom: 32px;
}
.gateway-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 12px;
    margin-bottom: 24px;
}
.gateway-card {
    position: relative;
    cursor: pointer;
}
.gateway-card input {
    position: absolute;
    opacity: 0;
    cursor: pointer;
}
.gateway-content {
    border: 1px solid var(--border-color);
    border-radius: var(--radius-md);
    padding: 12px;
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 8px;
    transition: all 0.2s;
    font-weight: 500;
    font-size: 14px;
    color: var(--text-dark);
}
.gateway-card input:checked ~ .gateway-content {
    border-color: var(--primary-blue);
    background: rgba(18, 87, 214, 0.05);
    box-shadow: 0 0 0 1px var(--primary-blue);
}
.history-card {
    background: var(--white);
    border-radius: var(--radius-lg);
    box-shadow: var(--shadow-sm);
    border: 1px solid var(--border-color);
    overflow: hidden;
}
.history-header {
    padding: 20px 24px;
    border-bottom: 1px solid var(--border-color);
}
.history-item {
    padding: 16px 24px;
    border-bottom: 1px solid var(--border-color);
    display: flex;
    justify-content: space-between;
    align-items: center;
}
.history-item:last-child {
    border-bottom: none;
}
.form-group {
    margin-bottom: 24px;
}
.form-group label {
    display: block;
    font-weight: 600;
    color: var(--primary-navy);
    margin-bottom: 8px;
}
.form-control {
    width: 100%;
    padding: 12px 16px;
    border: 1px solid var(--border-color);
    border-radius: var(--radius-sm);
    font-size: 15px;
    box-sizing: border-box;
}
.alert {
    padding: 16px;
    border-radius: var(--radius-sm);
    margin-bottom: 24px;
    font-size: 14px;
    font-weight: 500;
}
.alert-success {
    background: #dcfce7;
    color: #166534;
    border: 1px solid #bbf7d0;
}
.alert-danger {
    background: #fee2e2;
    color: #b91c1c;
    border: 1px solid #fecaca;
}
@media (max-width: 992px) {
    .dashboard-grid {
        grid-template-columns: 1fr;
    }
}
</style>

<div class="dashboard-page-header">
    <h1 style="color: var(--primary-navy); margin-bottom: 8px;">Withdraw Funds</h1>
    <p>Transfer your earnings to your bank or digital wallet.</p>
</div>

<div class="dashboard-grid">
    <!-- Withdrawal Form -->
    <div class="withdraw-card">
        <div class="balance-display">
            <div style="font-size: 14px; color: var(--text-secondary); margin-bottom: 8px;">Available Balance</div>
            <div style="font-size: 32px; font-weight: 700; color: var(--primary-navy);"><?= CURRENCY ?><?= number_format($balance, 2) ?></div>
        </div>

        <?php if ($message): ?>
            <div class="alert alert-<?= $message_type ?>">
                <?= htmlspecialchars($message) ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>">
            <div class="form-group">
                <label>Withdrawal Method</label>
                <div class="gateway-grid">
                    <label class="gateway-card">
                        <input type="radio" name="method" value="esewa" required>
                        <div class="gateway-content">
                            <div style="width: 32px; height: 32px; background: #60a5fa; color: white; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: bold; font-size: 12px;">eS</div>
                            eSewa
                        </div>
                    </label>
                    <label class="gateway-card">
                        <input type="radio" name="method" value="khalti" required>
                        <div class="gateway-content">
                            <div style="width: 32px; height: 32px; background: #5c2d91; color: white; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: bold; font-size: 12px;">Kh</div>
                            Khalti
                        </div>
                    </label>
                    <label class="gateway-card">
                        <input type="radio" name="method" value="bank" required>
                        <div class="gateway-content">
                            <div style="width: 32px; height: 32px; background: #0ea5e9; color: white; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="7" width="20" height="14" rx="2" ry="2"></rect><path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"></path></svg>
                            </div>
                            Bank Transfer
                        </div>
                    </label>
                </div>
            </div>

            <div class="form-group">
                <label>Amount (Min <?= CURRENCY ?>100)</label>
                <input type="number" name="amount" min="100" max="<?= floor($balance) ?>" step="1" required class="form-control" placeholder="Enter amount to withdraw">
            </div>

            <div class="form-group" style="margin-bottom: 32px;">
                <label>Account / Wallet ID</label>
                <input type="text" name="account_id" required class="form-control" placeholder="e.g., 98XXXXXXXX or Bank Acc No">
            </div>

            <button type="submit" class="btn btn-primary" style="width: 100%; padding: 14px; font-size: 16px;">Request Withdrawal</button>
        </form>
    </div>

    <!-- Withdrawal History -->
    <div class="history-card">
        <div class="history-header">
            <h2 style="font-size: 18px; color: var(--primary-navy); margin: 0;">Recent Withdrawals</h2>
        </div>
        
        <?php if (empty($withdrawals)): ?>
            <div style="padding: 40px 20px; text-align: center; color: var(--text-secondary);">
                <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" style="margin-bottom: 12px; opacity: 0.5;"><path d="M21 12V7H5a2 2 0 0 1 0-4h14v4"></path><path d="M3 5v14a2 2 0 0 0 2 2h16v-5"></path><path d="M18 12a2 2 0 0 0 0 4h4v-4Z"></path></svg>
                <p>No withdrawal history found.</p>
            </div>
        <?php else: ?>
            <div>
                <?php foreach ($withdrawals as $w): ?>
                <div class="history-item">
                    <div>
                        <div style="font-weight: 600; color: var(--primary-navy); margin-bottom: 4px;"><?= CURRENCY ?><?= number_format($w['amount'], 2) ?></div>
                        <div style="font-size: 12px; color: var(--text-secondary);"><?= htmlspecialchars($w['description']) ?></div>
                        <div style="font-size: 12px; color: var(--text-secondary); margin-top: 4px;"><?= date('M d, Y h:i A', strtotime($w['created_at'])) ?></div>
                    </div>
                    <div>
                        <?php if ($w['status'] === 'pending'): ?>
                            <span class="badge" style="background: rgba(234, 179, 8, 0.1); color: #ca8a04;">Pending</span>
                        <?php elseif ($w['status'] === 'completed'): ?>
                            <span class="badge badge-active">Approved</span>
                        <?php else: ?>
                            <span class="badge" style="background: rgba(239, 68, 68, 0.1); color: var(--danger-red);">Rejected</span>
                        <?php endif; ?>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
