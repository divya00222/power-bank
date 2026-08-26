<?php
// dashboard/recharge.php
require_once __DIR__ . '/includes/header.php';

// Fetch user balance
$stmt = $pdo->prepare("SELECT balance FROM users WHERE id = ?");
$stmt->execute([$_SESSION['user_id']]);
$user = $stmt->fetch();
$balance = $user['balance'];

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf($_POST['csrf_token'] ?? '')) {
        $error = "Invalid security token.";
    } else {
        $amount = floatval($_POST['amount'] ?? 0);
        $gateway = $_POST['gateway'] ?? '';

        $allowed_gateways = ['esewa', 'khalti', 'bank-transfer', 'card'];

        if ($amount < 100) {
            $error = "Minimum recharge amount is " . CURRENCY . "100.";
        } elseif (!in_array($gateway, $allowed_gateways)) {
            $error = "Please select a valid payment method.";
        } else {
            // Create pending transaction
            $stmt = $pdo->prepare("INSERT INTO transactions (user_id, type, amount, status, description) VALUES (?, 'deposit', ?, 'pending', ?)");
            $stmt->execute([$_SESSION['user_id'], $amount, "Recharge via " . ucfirst(str_replace('-', ' ', $gateway))]);
            $txn_id = $pdo->lastInsertId();

            redirect("/payment/{$gateway}.php?txn_id={$txn_id}");
        }
    }
}
?>

<style>
.recharge-card {
    background: var(--white);
    border-radius: var(--radius-lg);
    box-shadow: var(--shadow-sm);
    border: 1px solid var(--border-color);
    padding: 32px;
    max-width: 600px;
    margin: 0 auto;
}
.balance-display {
    background: var(--very-light-blue);
    border-radius: var(--radius-md);
    padding: 24px;
    text-align: center;
    margin-bottom: 32px;
}
.amount-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 12px;
    margin-bottom: 16px;
}
.amount-btn {
    background: var(--white);
    border: 1px solid var(--border-color);
    padding: 12px;
    border-radius: var(--radius-sm);
    font-weight: 600;
    color: var(--primary-navy);
    cursor: pointer;
    transition: all 0.2s;
}
.amount-btn:hover, .amount-btn.active {
    border-color: var(--primary-blue);
    background: rgba(18, 87, 214, 0.05);
    color: var(--primary-blue);
}
.gateway-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 16px;
    margin-bottom: 32px;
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
    padding: 16px;
    display: flex;
    align-items: center;
    gap: 12px;
    transition: all 0.2s;
    font-weight: 500;
    color: var(--text-dark);
}
.gateway-card input:checked ~ .gateway-content {
    border-color: var(--primary-blue);
    background: rgba(18, 87, 214, 0.05);
    box-shadow: 0 0 0 1px var(--primary-blue);
}
@media (max-width: 600px) {
    .amount-grid { grid-template-columns: repeat(2, 1fr); }
    .gateway-grid { grid-template-columns: 1fr; }
}
</style>

<div class="dashboard-page-header">
    <h1 style="color: var(--primary-navy); margin-bottom: 8px;">Recharge Wallet</h1>
    <p>Add funds to your account to purchase power bank stations.</p>
</div>

<div class="recharge-card">
    <div class="balance-display">
        <div style="font-size: 14px; color: var(--text-secondary); margin-bottom: 8px;">Current Balance</div>
        <div style="font-size: 32px; font-weight: 700; color: var(--primary-navy);"><?= CURRENCY ?><?= number_format($balance, 2) ?></div>
    </div>

    <?php if ($error): ?>
        <div class="alert alert-danger" style="margin-bottom: 24px; padding: 12px; background: #fee2e2; color: #b91c1c; border-radius: var(--radius-sm); font-size: 14px;">
            <?= htmlspecialchars($error) ?>
        </div>
    <?php endif; ?>

    <form method="POST" action="">
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>">
        <div style="margin-bottom: 32px;">
            <label style="display: block; font-weight: 600; color: var(--primary-navy); margin-bottom: 12px;">Select Amount</label>
            <div class="amount-grid">
                <button type="button" class="amount-btn" data-val="100"><?= CURRENCY ?>100</button>
                <button type="button" class="amount-btn" data-val="200"><?= CURRENCY ?>200</button>
                <button type="button" class="amount-btn" data-val="500"><?= CURRENCY ?>500</button>
                <button type="button" class="amount-btn" data-val="1000"><?= CURRENCY ?>1,000</button>
            </div>
            <div style="position: relative;">
                <span style="position: absolute; left: 16px; top: 50%; transform: translateY(-50%); color: var(--text-secondary); font-weight: 600;"><?= CURRENCY ?></span>
                <input type="number" name="amount" id="custom_amount" min="100" step="1" required class="form-control" style="width: 100%; padding: 12px 12px 12px 32px; border: 1px solid var(--border-color); border-radius: var(--radius-sm);" placeholder="Other Amount (Min <?= CURRENCY ?>100)">
            </div>
        </div>

        <div style="margin-bottom: 32px;">
            <label style="display: block; font-weight: 600; color: var(--primary-navy); margin-bottom: 12px;">Payment Method</label>
            <div class="gateway-grid">
                <label class="gateway-card">
                    <input type="radio" name="gateway" value="esewa" required>
                    <div class="gateway-content">
                        <div style="width: 32px; height: 32px; background: #60a5fa; color: white; border-radius: 4px; display: flex; align-items: center; justify-content: center; font-weight: bold; font-size: 12px;">eS</div>
                        eSewa
                    </div>
                </label>
                <label class="gateway-card">
                    <input type="radio" name="gateway" value="khalti" required>
                    <div class="gateway-content">
                        <div style="width: 32px; height: 32px; background: #5c2d91; color: white; border-radius: 4px; display: flex; align-items: center; justify-content: center; font-weight: bold; font-size: 12px;">Kh</div>
                        Khalti
                    </div>
                </label>
                <label class="gateway-card">
                    <input type="radio" name="gateway" value="bank-transfer" required>
                    <div class="gateway-content">
                        <div style="width: 32px; height: 32px; background: #0ea5e9; color: white; border-radius: 4px; display: flex; align-items: center; justify-content: center;">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="7" width="20" height="14" rx="2" ry="2"></rect><path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"></path></svg>
                        </div>
                        Bank Transfer
                    </div>
                </label>
                <label class="gateway-card">
                    <input type="radio" name="gateway" value="card" required>
                    <div class="gateway-content">
                        <div style="width: 32px; height: 32px; background: #0f172a; color: white; border-radius: 4px; display: flex; align-items: center; justify-content: center;">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="1" y="4" width="22" height="16" rx="2" ry="2"></rect><line x1="1" y1="10" x2="23" y2="10"></line></svg>
                        </div>
                        Card Payment
                    </div>
                </label>
            </div>
        </div>

        <button type="submit" class="btn btn-primary" style="width: 100%; padding: 14px; font-size: 16px;">Proceed to Payment</button>
    </form>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const btns = document.querySelectorAll('.amount-btn');
    const customInput = document.getElementById('custom_amount');

    btns.forEach(btn => {
        btn.addEventListener('click', function() {
            btns.forEach(b => b.classList.remove('active'));
            this.classList.add('active');
            customInput.value = this.getAttribute('data-val');
        });
    });

    customInput.addEventListener('input', function() {
        btns.forEach(b => b.classList.remove('active'));
    });
});
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
