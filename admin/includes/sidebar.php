<?php
// admin/includes/sidebar.php
$current_page = basename($_SERVER['PHP_SELF']);
?>
<aside class="admin-sidebar">
    <div class="sidebar-brand">
        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 2v20M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"></path></svg>
        Admin Panel
    </div>
    <nav class="sidebar-nav">
        <a href="index.php" class="<?= $current_page == 'index.php' ? 'active' : '' ?>">Dashboard</a>
        <a href="users.php" class="<?= $current_page == 'users.php' ? 'active' : '' ?>">Users</a>
        <a href="plans.php" class="<?= $current_page == 'plans.php' ? 'active' : '' ?>">Plans</a>
        <a href="investments.php" class="<?= $current_page == 'investments.php' ? 'active' : '' ?>">Investments</a>
        <a href="devices.php" class="<?= $current_page == 'devices.php' ? 'active' : '' ?>">Devices</a>
        <a href="deposits.php" class="<?= $current_page == 'deposits.php' ? 'active' : '' ?>">Deposits</a>
        <a href="withdrawals.php" class="<?= $current_page == 'withdrawals.php' ? 'active' : '' ?>">Withdrawals</a>
        <a href="transactions.php" class="<?= $current_page == 'transactions.php' ? 'active' : '' ?>">Transactions</a>
        <a href="referrals.php" class="<?= $current_page == 'referrals.php' ? 'active' : '' ?>">Referrals</a>
        <a href="support.php" class="<?= $current_page == 'support.php' ? 'active' : '' ?>">Support</a>
        <a href="settings.php" class="<?= $current_page == 'settings.php' ? 'active' : '' ?>">Settings</a>
        <a href="<?= APP_URL ?>/logout.php" style="color: #ef4444; margin-top: auto;">Logout</a>
    </nav>
</aside>
