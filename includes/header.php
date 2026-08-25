<?php
// includes/header.php
require_once __DIR__ . '/../config/config.php';

// Helper to check active page
$current_page = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= APP_NAME ?> - Power Bank Earning Platform</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= APP_URL ?>/assets/css/style.css">
</head>
<body>
    <header class="main-header">
        <div class="container header-container">
            <div class="logo-area">
                <a href="<?= APP_URL ?>/index.php" class="logo">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="var(--yellow-accent)" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"></polygon></svg>
                    <span>PowerEarn</span>
                </a>
                <span class="logo-slogan">Share Power, Earn More</span>
            </div>
            
            <button class="menu-toggle" aria-label="Toggle Navigation">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="3" y1="12" x2="21" y2="12"></line><line x1="3" y1="6" x2="21" y2="6"></line><line x1="3" y1="18" x2="21" y2="18"></line></svg>
            </button>

            <nav class="main-nav">
                <a href="<?= APP_URL ?>/index.php" class="<?= $current_page == 'index.php' || $current_page == '' ? 'active' : '' ?>">Home</a>
                <a href="<?= APP_URL ?>/plans.php" class="<?= $current_page == 'plans.php' ? 'active' : '' ?>">Plans</a>
                <a href="<?= APP_URL ?>/how-it-works.php" class="<?= $current_page == 'how-it-works.php' ? 'active' : '' ?>">How It Works</a>
                <a href="<?= APP_URL ?>/about.php" class="<?= $current_page == 'about.php' ? 'active' : '' ?>">About Us</a>
                <a href="<?= APP_URL ?>/affiliate.php" class="<?= $current_page == 'affiliate.php' ? 'active' : '' ?>">Affiliate</a>
                <a href="<?= APP_URL ?>/faq.php" class="<?= $current_page == 'faq.php' ? 'active' : '' ?>">FAQ</a>
                <a href="<?= APP_URL ?>/contact.php" class="<?= $current_page == 'contact.php' ? 'active' : '' ?>">Contact</a>
                
                <!-- Mobile Auth Buttons (visible only on mobile via CSS) -->
                <div class="mobile-auth">
                    <?php if(is_logged_in()): ?>
                        <a href="<?= APP_URL ?>/dashboard/index.php" class="btn btn-primary">Dashboard</a>
                    <?php else: ?>
                        <a href="<?= APP_URL ?>/login.php" class="btn btn-outline">Login</a>
                        <a href="<?= APP_URL ?>/register.php" class="btn btn-accent">Sign Up</a>
                    <?php endif; ?>
                </div>
            </nav>

            <div class="auth-buttons">
                <?php if(is_logged_in()): ?>
                    <a href="<?= APP_URL ?>/dashboard/index.php" class="btn btn-primary">Dashboard</a>
                <?php else: ?>
                    <a href="<?= APP_URL ?>/login.php" class="btn btn-outline">Login</a>
                    <a href="<?= APP_URL ?>/register.php" class="btn btn-accent">Sign Up</a>
                <?php endif; ?>
            </div>
        </div>
    </header>
