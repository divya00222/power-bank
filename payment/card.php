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
    <title>Card Payment - PowerEarn</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; background: #f8fafc; display: flex; align-items: center; justify-content: center; min-height: 100vh; margin: 0; padding: 20px; box-sizing: border-box; }
        .checkout-card { background: #fff; padding: 40px; border-radius: 12px; box-shadow: 0 10px 15px -3px rgba(0,0,0,0.1); max-width: 400px; width: 100%; text-align: left; border-top: 4px solid #0f172a; box-sizing: border-box; }
        .btn { background: #0f172a; color: white; border: none; padding: 14px; border-radius: 6px; width: 100%; font-size: 16px; font-weight: 600; cursor: pointer; transition: 0.2s; }
        .btn:hover { background: #1e293b; }
        .form-group { margin-bottom: 16px; }
        .form-group label { display: block; font-size: 14px; font-weight: 500; color: #475569; margin-bottom: 6px; }
        .form-control { width: 100%; padding: 12px; border: 1px solid #cbd5e1; border-radius: 6px; font-size: 14px; box-sizing: border-box; outline: none; transition: border-color 0.2s; }
        .form-control:focus { border-color: #0f172a; }
        .grid-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }
    </style>
</head>
<body>
    <div class="checkout-card">
        <h2 style="color: #0f172a; margin: 0 0 24px; text-align: center;">Pay with Card</h2>
        
        <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; padding: 16px; margin-bottom: 24px; text-align: center;">
            <div style="color: #64748b; font-size: 14px; margin-bottom: 4px;">Total Amount</div>
            <div style="font-size: 24px; font-weight: 700; color: #0f172a;"><?= CURRENCY ?><?= number_format($txn['amount'], 2) ?></div>
        </div>

        <form action="callback.php" method="POST">
            <input type="hidden" name="txn_id" value="<?= $txn['id'] ?>">
            
            <div class="form-group">
                <label>Card Number (Demo)</label>
                <input type="text" class="form-control" placeholder="0000 0000 0000 0000" value="4111 1111 1111 1111">
            </div>
            
            <div class="grid-2">
                <div class="form-group">
                    <label>Expiry Date</label>
                    <input type="text" class="form-control" placeholder="MM/YY" value="12/28">
                </div>
                <div class="form-group">
                    <label>CVC</label>
                    <input type="password" class="form-control" placeholder="123" value="123">
                </div>
            </div>
            
            <div class="form-group" style="margin-bottom: 24px;">
                <label>Cardholder Name</label>
                <input type="text" class="form-control" placeholder="John Doe">
            </div>

            <button type="submit" class="btn">Pay <?= CURRENCY ?><?= number_format($txn['amount'], 2) ?></button>
        </form>
        <a href="/dashboard/recharge.php" style="display: block; margin-top: 20px; color: #64748b; text-decoration: none; font-size: 14px; text-align: center;">Cancel</a>
    </div>
</body>
</html>
