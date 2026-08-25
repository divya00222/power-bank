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
    <title>Bank Transfer - PowerEarn</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; background: #f8fafc; display: flex; align-items: center; justify-content: center; min-height: 100vh; margin: 0; padding: 20px; box-sizing: border-box; }
        .checkout-card { background: #fff; padding: 40px; border-radius: 12px; box-shadow: 0 10px 15px -3px rgba(0,0,0,0.1); max-width: 450px; width: 100%; text-align: left; border-top: 4px solid #0ea5e9; box-sizing: border-box; }
        .btn { background: #0ea5e9; color: white; border: none; padding: 14px; border-radius: 6px; width: 100%; font-size: 16px; font-weight: 600; cursor: pointer; transition: 0.2s; text-align: center; display: block; box-sizing: border-box;}
        .btn:hover { background: #0284c7; }
        .detail-row { display: flex; justify-content: space-between; margin-bottom: 12px; font-size: 14px; padding-bottom: 12px; border-bottom: 1px solid #e2e8f0; }
        .detail-row:last-child { border-bottom: none; margin-bottom: 0; padding-bottom: 0; }
    </style>
</head>
<body>
    <div class="checkout-card">
        <h2 style="color: #0ea5e9; margin: 0 0 8px; text-align: center;">Bank Transfer</h2>
        <p style="color: #64748b; margin: 0 0 24px; text-align: center;">Please transfer the amount to our bank account below.</p>
        
        <div style="font-size: 24px; font-weight: 700; color: #0f172a; margin-bottom: 24px; text-align: center;">
            Amount: <?= CURRENCY ?><?= number_format($txn['amount'], 2) ?>
        </div>
        
        <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; padding: 16px; margin-bottom: 24px;">
            <div class="detail-row">
                <span style="color: #64748b;">Bank Name</span>
                <strong style="color: #0f172a;">Everest Bank Limited</strong>
            </div>
            <div class="detail-row">
                <span style="color: #64748b;">Account Name</span>
                <strong style="color: #0f172a;">PowerEarn Tech Pvt Ltd</strong>
            </div>
            <div class="detail-row">
                <span style="color: #64748b;">Account Number</span>
                <strong style="color: #0f172a;">01234567890123</strong>
            </div>
            <div class="detail-row">
                <span style="color: #64748b;">Branch</span>
                <strong style="color: #0f172a;">Kathmandu Main</strong>
            </div>
        </div>

        <form action="callback.php" method="POST">
            <input type="hidden" name="txn_id" value="<?= $txn['id'] ?>">
            
            <label style="display: block; font-size: 14px; font-weight: 600; color: #0f172a; margin-bottom: 8px;">Upload Receipt (Optional for this demo)</label>
            <input type="file" style="display: block; width: 100%; padding: 10px; border: 1px solid #e2e8f0; border-radius: 6px; margin-bottom: 24px; font-size: 14px;">

            <button type="submit" class="btn">I have made the transfer</button>
        </form>
        <a href="/dashboard/recharge.php" style="display: block; margin-top: 20px; color: #64748b; text-decoration: none; font-size: 14px; text-align: center;">Cancel & Return</a>
    </div>
</body>
</html>
