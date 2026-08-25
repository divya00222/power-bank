<?php
require_once '../config/config.php';
require_once '../config/database.php';
if (!is_logged_in()) redirect('/login.php');

$txn_id = $_GET['txn_id'] ?? 0;
$stmt = $pdo->prepare("SELECT * FROM transactions WHERE id = ? AND user_id = ? AND type = 'deposit'");
$stmt->execute([$txn_id, $_SESSION['user_id']]);
$txn = $stmt->fetch();
if (!$txn) redirect('/dashboard/recharge.php');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Khalti Checkout - PowerEarn</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; background: #f8fafc; display: flex; align-items: center; justify-content: center; min-height: 100vh; margin: 0; padding: 20px; box-sizing: border-box; }
        .checkout-card { background: #fff; padding: 40px; border-radius: 12px; box-shadow: 0 10px 15px -3px rgba(0,0,0,0.1); max-width: 400px; width: 100%; text-align: center; border-top: 4px solid #5c2d91; box-sizing: border-box; }
        .btn { background: #5c2d91; color: white; border: none; padding: 14px; border-radius: 6px; width: 100%; font-size: 16px; font-weight: 600; cursor: pointer; transition: 0.2s; }
        .btn:hover { background: #4a2474; }
    </style>
</head>
<body>
    <div class="checkout-card">
        <h2 style="color: #5c2d91; margin: 0 0 8px;">Khalti Checkout</h2>
        <p style="color: #64748b; margin: 0 0 24px;">Merchant: PowerEarn Platform</p>
        
        <div style="font-size: 32px; font-weight: 700; color: #0f172a; margin-bottom: 32px;">
            <?= CURRENCY ?><?= number_format($txn['amount'], 2) ?>
        </div>
        
        <div style="background: #fef3c7; color: #b45309; padding: 16px; border-radius: 8px; font-size: 14px; margin-bottom: 32px; text-align: left; line-height: 1.5;">
            <strong>Notice:</strong> Actual Khalti credentials are not configured in this preview environment. Pressing continue will mark this transaction as <strong>Pending Payment</strong> for manual verification.
        </div>
        
        <form action="callback.php" method="POST">
            <input type="hidden" name="txn_id" value="<?= $txn['id'] ?>">
            <button type="submit" class="btn">Simulate Payment</button>
        </form>
        <a href="/dashboard/recharge.php" style="display: block; margin-top: 20px; color: #64748b; text-decoration: none; font-size: 14px;">Cancel & Return</a>
    </div>
</body>
</html>
