<?php
require_once '../config/config.php';
// Admin layout could be similar to dashboard layout but with different sidebar links
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - <?= APP_NAME ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= APP_URL ?>/assets/css/style.css">
    <link rel="stylesheet" href="<?= APP_URL ?>/assets/css/dashboard.css">
</head>
<body class="dashboard-body">
    <div class="dashboard-wrapper">
        <aside class="dashboard-sidebar">
            <div class="sidebar-brand">
                <a href="<?= APP_URL ?>/admin/index.php" class="logo">
                    <span style="color: var(--danger-red);">Admin Panel</span>
                </a>
            </div>
            <nav class="sidebar-nav">
                <a href="<?= APP_URL ?>/admin/index.php" class="active">Dashboard</a>
                <a href="<?= APP_URL ?>/admin/users.php">Users</a>
                <a href="<?= APP_URL ?>/admin/plans.php">Plans</a>
                <a href="<?= APP_URL ?>/admin/investments.php">Investments</a>
                <a href="<?= APP_URL ?>/admin/withdrawals.php">Withdrawals</a>
            </nav>
            <div class="sidebar-bottom">
                <a href="<?= APP_URL ?>/logout.php" class="logout-btn">Logout</a>
            </div>
        </aside>
        
        <main class="dashboard-content">
            <header class="dashboard-header">
                <div class="header-search">
                    <input type="text" placeholder="Search Admin...">
                </div>
                <div class="header-user">
                    <div class="user-info">
                        <span class="user-name">Admin</span>
                    </div>
                </div>
            </header>
            
            <div class="dashboard-inner">
                <div class="dashboard-page-header">
                    <h1>Admin Overview</h1>
                </div>
                
                <div class="stats-grid">
                    <div class="stat-card">
                        <div class="stat-label">Total Users</div>
                        <div class="stat-value">1,245</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-label">Active Investments</div>
                        <div class="stat-value">3,450</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-label">Pending Withdrawals</div>
                        <div class="stat-value danger">24</div>
                    </div>
                </div>
                
                <!-- Additional Admin Content -->
            </div>
        </main>
    </div>
</body>
</html>
