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
    <style>
        html, body { overflow-x: hidden; width: 100%; position: relative; }
    </style>
    <title><?= (isset($pageTitle) ? $pageTitle . ' | ' : '') . APP_NAME ?></title>
    <meta name="description" content="<?= $pageDesc ?? 'PowerEarn - The leading power bank sharing and earning platform. Invest in clean energy infrastructure and earn daily profits.' ?>">
    <meta name="keywords" content="<?= $pageKeywords ?? 'power bank, passive income, earning platform, green energy investment, mobile battery rental' ?>">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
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
            
            <button class="menu-toggle" id="mobileMenuToggle" aria-label="Toggle Navigation">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="3" y1="12" x2="21" y2="12"></line><line x1="3" y1="6" x2="21" y2="6"></line><line x1="3" y1="18" x2="21" y2="18"></line></svg>
            </button>

            <?php include __DIR__ . '/navbar.php'; ?>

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
