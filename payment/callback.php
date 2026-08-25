<?php
require_once '../config/config.php';
require_once '../config/database.php';
if (!is_logged_in()) redirect('/login.php');

$txn_id = $_POST['txn_id'] ?? 0;
// We explicitly keep it pending to simulate actual behavior when credentials are missing
$stmt = $pdo->prepare("UPDATE transactions SET status = 'pending' WHERE id = ? AND user_id = ?");
$stmt->execute([$txn_id, $_SESSION['user_id']]);

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment Pending - PowerEarn</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; background: #f8fafc; display: flex; align-items: center; justify-content: center; min-height: 100vh; margin: 0; padding: 20px; box-sizing: border-box; text-align: center; }
        .card { background: #fff; padding: 40px; border-radius: 12px; box-shadow: 0 10px 15px -3px rgba(0,0,0,0.1); max-width: 450px; width: 100%; border-top: 4px solid #eab308; box-sizing: border-box; }
        .icon { width: 64px; height: 64px; background: #fef9c3; color: #eab308; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 24px; }
        .btn { display: inline-block; background: #1257D6; color: white; padding: 12px 24px; border-radius: 6px; text-decoration: none; font-weight: 600; transition: background 0.2s; }
        .btn:hover { background: #0f48b3; }
    </style>
</head>
<body>
    <div class="card">
        <div class="icon">
            <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg>
        </div>
        <h2 style="color: #0f172a; margin: 0 0 12px;">Payment Pending</h2>
        <p style="color: #64748b; margin: 0 0 32px; line-height: 1.6;">
            Your recharge request has been recorded. Since no live gateway credentials are available, the status is marked as <strong>Pending Payment</strong>. An administrator will verify the transaction shortly.
        </p>
        <a href="/dashboard/index.php" class="btn">Return to Dashboard</a>
    </div>
</body>
</html>
