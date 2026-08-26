<?php
// includes/navbar.php
$current_page = basename($_SERVER['PHP_SELF']);
?>
<nav class="main-nav" id="mainNav">
    <a href="<?= APP_URL ?>/how-it-works.php" class="<?= $current_page == 'how-it-works.php' ? 'active' : '' ?>">How It Works</a>
    <a href="<?= APP_URL ?>/about.php" class="<?= $current_page == 'about.php' ? 'active' : '' ?>">About Us</a>
    <a href="<?= APP_URL ?>/affiliate.php" class="<?= $current_page == 'affiliate.php' ? 'active' : '' ?>">Affiliate</a>
    <a href="<?= APP_URL ?>/faq.php" class="<?= $current_page == 'faq.php' ? 'active' : '' ?>">FAQ</a>
    <a href="<?= APP_URL ?>/contact.php" class="<?= $current_page == 'contact.php' ? 'active' : '' ?>">Contact</a>
    
    <!-- Mobile Auth Buttons -->
    <div class="mobile-auth">
        <?php if(is_logged_in()): ?>
            <a href="<?= APP_URL ?>/dashboard/index.php" class="btn btn-primary">Dashboard</a>
        <?php else: ?>
            <a href="<?= APP_URL ?>/login.php" class="btn btn-outline">Login</a>
            <a href="<?= APP_URL ?>/register.php" class="btn btn-accent">Sign Up</a>
        <?php endif; ?>
    </div>
</nav>
