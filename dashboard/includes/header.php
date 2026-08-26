<?php
// dashboard/includes/header.php
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../config/database.php';

if (!is_logged_in()) {
    header('Location: ' . APP_URL . '/login.php');
    exit;
}

$current_page = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - PowerEarn</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary-navy: #0F172A;
            --primary-blue: #2563EB;
            --yellow-accent: #F59E0B;
            --success-green: #10B981;
            --danger-red: #EF4444;
            --background: #F8FAFC;
            --white: #FFFFFF;
            --text-dark: #1E293B;
            --text-secondary: #64748B;
            --border-color: #E2E8F0;
            --radius-lg: 16px;
            --radius-md: 12px;
            --radius-sm: 8px;
            --radius-full: 9999px;
            --shadow-sm: 0 1px 2px 0 rgba(0, 0, 0, 0.05);
            --shadow-md: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
            --shadow-lg: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
            --very-light-blue: #EFF6FF;
        }

        body.dashboard-body {
            margin: 0;
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: var(--background);
            color: var(--text-dark);
            -webkit-font-smoothing: antialiased;
        }

        .dashboard-wrapper {
            display: flex;
            min-height: 100vh;
        }

        /* Sidebar */
        .dashboard-sidebar {
            width: 260px;
            background: var(--white);
            border-right: 1px solid var(--border-color);
            display: flex;
            flex-direction: column;
            position: fixed;
            top: 0;
            bottom: 0;
            left: 0;
            z-index: 100;
            transition: transform 0.3s ease;
        }

        .sidebar-brand {
            padding: 24px;
            border-bottom: 1px solid var(--border-color);
        }

        .sidebar-nav {
            padding: 24px 16px;
            flex: 1;
            overflow-y: auto;
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .sidebar-nav a {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 16px;
            color: var(--text-secondary);
            text-decoration: none;
            border-radius: var(--radius-sm);
            font-weight: 500;
            transition: all 0.2s;
        }

        .sidebar-nav a:hover,
        .sidebar-nav a.active {
            background: var(--very-light-blue);
            color: var(--primary-blue);
        }

        .sidebar-bottom {
            padding: 24px 16px;
            border-top: 1px solid var(--border-color);
        }

        .logout-btn {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 16px;
            color: var(--danger-red);
            font-weight: 500;
            border-radius: var(--radius-sm);
            transition: background 0.2s;
        }

        .logout-btn:hover {
            background: #FEF2F2;
        }

        /* Main Content */
        .dashboard-content {
            flex: 1;
            margin-left: 260px;
            display: flex;
            flex-direction: column;
        }

        .dashboard-header {
            height: 72px;
            background: var(--white);
            border-bottom: 1px solid var(--border-color);
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 32px;
            position: sticky;
            top: 0;
            z-index: 90;
        }

        .header-search {
            display: flex;
            align-items: center;
            background: var(--background);
            padding: 8px 16px;
            border-radius: var(--radius-full);
            width: 300px;
        }

        .header-search input {
            border: none;
            background: transparent;
            outline: none;
            margin-left: 8px;
            width: 100%;
            font-size: 14px;
        }

        .header-user {
            display: flex;
            align-items: center;
            gap: 16px;
        }

        .user-info {
            text-align: right;
            display: flex;
            flex-direction: column;
        }

        .user-name {
            font-weight: 600;
            font-size: 14px;
            color: var(--primary-navy);
        }

        .user-role {
            font-size: 12px;
            color: var(--text-secondary);
        }

        .user-avatar {
            width: 40px;
            height: 40px;
            background: linear-gradient(135deg, var(--primary-navy) 0%, var(--primary-blue) 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--white);
            font-weight: 700;
            font-size: 14px;
        }

        /* Stats Grid */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 24px;
            margin-bottom: 32px;
        }
        .stat-card {
            background: var(--white);
            padding: 24px;
            border-radius: var(--radius-md);
            border: 1px solid var(--border-color);
            box-shadow: var(--shadow-sm);
        }
        .stat-label {
            font-size: 13px;
            color: var(--text-secondary);
            margin-bottom: 8px;
            text-transform: uppercase;
            letter-spacing: 0.025em;
            font-weight: 600;
        }
        .stat-value {
            font-size: 24px;
            font-weight: 700;
            color: var(--primary-navy);
        }
        .stat-value.success { color: var(--success-green); }
        .stat-value.danger { color: var(--danger-red); }

        /* Dashboard Section */
        .dashboard-section {
            background: var(--white);
            border-radius: var(--radius-lg);
            border: 1px solid var(--border-color);
            margin-bottom: 32px;
            overflow: hidden;
        }
        .section-header {
            padding: 20px 24px;
            border-bottom: 1px solid var(--border-color);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .section-header h2 {
            font-size: 18px;
            margin: 0;
            color: var(--primary-navy);
        }

        .dashboard-page-header h1 {
            font-size: 24px;
            margin: 0 0 8px 0;
            color: var(--primary-navy);
        }

        .dashboard-page-header p {
            margin: 0;
            color: var(--text-secondary);
            font-size: 14px;
        }

        .btn {
            display: inline-block;
            padding: 12px 24px;
            border-radius: var(--radius-sm);
            font-weight: 600;
            text-align: center;
            cursor: pointer;
            transition: all 0.2s;
            border: none;
            font-family: 'Inter', sans-serif;
            text-decoration: none;
        }

        .btn-primary {
            background: var(--primary-blue);
            color: var(--white);
        }

        .btn-primary:hover {
            background: #0f4bb5;
        }

        .badge {
            display: inline-block;
            padding: 4px 12px;
            border-radius: var(--radius-full);
            font-size: 12px;
            font-weight: 600;
        }

        .badge-active {
            background: rgba(16, 185, 129, 0.1);
            color: var(--success-green);
        }

        .table-responsive {
            overflow-x: auto;
        }

        .data-table {
            width: 100%;
            border-collapse: collapse;
        }

        .data-table th,
        .data-table td {
            padding: 16px 24px;
            text-align: left;
            border-bottom: 1px solid var(--border-color);
        }

        .data-table th {
            background: #fafafa;
            color: var(--text-secondary);
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            font-weight: 600;
        }

        .data-table tbody tr:hover {
            background: #f8fafc;
        }

        /* Mobile specific styles */
        @media (max-width: 992px) {
            .dashboard-sidebar {
                transform: translateX(-100%);
                height: 100vh;
                box-shadow: 10px 0 30px rgba(0,0,0,0.1);
            }
            .dashboard-sidebar.active {
                transform: translateX(0);
            }
            .dashboard-content {
                margin-left: 0;
            }
            .mobile-menu-btn {
                display: block !important;
            }
            .dashboard-header {
                padding: 0 16px;
            }
            .header-search {
                display: none;
            }
            .dashboard-inner {
                padding: 16px;
            }
            .stats-grid {
                grid-template-columns: 1fr 1fr;
                gap: 16px;
            }
        }

        @media (max-width: 576px) {
            .stats-grid {
                grid-template-columns: 1fr;
            }
            .dashboard-page-header h1 {
                font-size: 20px;
            }
            
            /* Responsive Tables in Dashboard */
            .data-table thead {
                display: none;
            }
            .data-table tr {
                display: block;
                margin-bottom: 16px;
                border: 1px solid var(--border-color);
                border-radius: var(--radius-md);
                background: var(--white);
                padding: 8px;
            }
            .data-table td {
                display: flex;
                justify-content: space-between;
                align-items: center;
                padding: 12px 16px;
                border-bottom: 1px solid var(--border-color);
                text-align: right;
                min-height: 48px;
            }
            .data-table td:last-child {
                border-bottom: none;
            }
            .data-table td::before {
                content: attr(data-label);
                font-weight: 600;
                text-align: left;
                color: var(--text-secondary);
                font-size: 12px;
                text-transform: uppercase;
                margin-right: 15px;
            }

            .btn {
                width: 100%;
                margin-bottom: 8px;
            }
        }

        .mobile-menu-btn {
            display: none;
            background: none;
            border: none;
            color: var(--primary-navy);
            cursor: pointer;
            padding: 8px;
            border-radius: var(--radius-sm);
        }
        .mobile-menu-btn:hover {
            background: var(--very-light-blue);
        }

        /* Notification Styles */
        .notification-wrapper {
            position: relative;
        }
        .notification-btn {
            background: none;
            border: none;
            color: var(--text-secondary);
            cursor: pointer;
            padding: 8px;
            border-radius: var(--radius-sm);
            position: relative;
            transition: all 0.2s;
        }
        .notification-btn:hover {
            background: var(--very-light-blue);
            color: var(--primary-blue);
        }
        .notification-badge {
            position: absolute;
            top: 4px;
            right: 4px;
            background: var(--danger-red);
            color: white;
            font-size: 10px;
            font-weight: 700;
            padding: 2px 5px;
            border-radius: 10px;
            border: 2px solid var(--white);
        }
        .notification-dropdown {
            position: absolute;
            top: 100%;
            right: 0;
            width: 320px;
            background: var(--white);
            border: 1px solid var(--border-color);
            border-radius: var(--radius-md);
            box-shadow: var(--shadow-md);
            margin-top: 12px;
            display: none;
            flex-direction: column;
            z-index: 1000;
        }
        .notification-dropdown.active {
            display: flex;
        }
        .notification-header {
            padding: 16px;
            border-bottom: 1px solid var(--border-color);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .notification-header h3 {
            font-size: 16px;
            margin: 0;
            color: var(--primary-navy);
        }
        .notification-header button {
            background: none;
            border: none;
            color: var(--primary-blue);
            font-size: 12px;
            font-weight: 600;
            cursor: pointer;
        }
        .notification-list {
            max-height: 360px;
            overflow-y: auto;
        }
        .notification-item {
            padding: 16px;
            border-bottom: 1px solid var(--border-color);
            display: flex;
            flex-direction: column;
            gap: 4px;
            cursor: pointer;
            transition: background 0.2s;
        }
        .notification-item:hover {
            background: var(--very-light-blue);
        }
        .notification-item.unread {
            background: #f0f7ff;
        }
        .notification-item .notif-title {
            font-size: 14px;
            font-weight: 600;
            color: var(--primary-navy);
        }
        .notification-item .notif-msg {
            font-size: 13px;
            color: var(--text-secondary);
            line-height: 1.4;
        }
        .notification-item .notif-time {
            font-size: 11px;
            color: #94a3b8;
        }
        .notification-empty {
            padding: 32px;
            text-align: center;
            color: var(--text-secondary);
            font-size: 14px;
        }
        .notification-footer {
            padding: 12px;
            text-align: center;
            border-top: 1px solid var(--border-color);
        }
        .notification-footer a {
            font-size: 13px;
            color: var(--primary-blue);
            text-decoration: none;
            font-weight: 600;
        }

        /* Quick Actions Grid */
        .quick-actions {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 16px;
            margin-bottom: 32px;
        }
        .action-card {
            background: var(--white);
            padding: 16px;
            border-radius: var(--radius-md);
            text-align: center;
            text-decoration: none;
            color: var(--primary-navy);
            font-weight: 600;
            font-size: 14px;
            border: 1px solid var(--border-color);
            box-shadow: var(--shadow-sm);
            transition: all 0.2s;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 8px;
        }
        .action-card:hover {
            transform: translateY(-2px);
            box-shadow: var(--shadow-md);
            border-color: var(--primary-blue);
            color: var(--primary-blue);
        }
        .action-icon {
            width: 48px;
            height: 48px;
            background: var(--very-light-blue);
            color: var(--primary-blue);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        @media (max-width: 768px) {
            .quick-actions {
                grid-template-columns: 1fr 1fr;
            }
            .dashboard-inner > div[style*="grid-template-columns: 2fr 1fr"] {
                grid-template-columns: 1fr !important;
            }
        }

    </style>
</head>
<body class="dashboard-body">

<div class="dashboard-wrapper">
    <!-- Sidebar -->
    <?php include __DIR__ . '/sidebar.php'; ?>

    <!-- Main Content -->
    <main class="dashboard-content">
        <!-- Top Header -->
        <header class="dashboard-header">
            <div style="display: flex; align-items: center; gap: 16px;">
                <button class="mobile-menu-btn" id="menuToggle">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="3" y1="12" x2="21" y2="12"></line><line x1="3" y1="6" x2="21" y2="6"></line><line x1="3" y1="18" x2="21" y2="18"></line></svg>
                </button>
            </div>
            
            <div class="header-user">
                <!-- Notifications Dropdown -->
                <div class="notification-wrapper">
                    <button class="notification-btn" id="notificationBtn">
                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"></path><path d="M13.73 21a2 2 0 0 1-3.46 0"></path></svg>
                        <span class="notification-badge" id="notificationCount" style="display: none;">0</span>
                    </button>
                    <div class="notification-dropdown" id="notificationDropdown">
                        <div class="notification-header">
                            <h3>Notifications</h3>
                            <button id="markAllRead">Mark all as read</button>
                        </div>
                        <div class="notification-list" id="notificationList">
                            <div class="notification-empty">Loading notifications...</div>
                        </div>
                        <div class="notification-footer">
                            <a href="#">View all notifications</a>
                        </div>
                    </div>
                </div>

                <div class="user-info">
                    <span class="user-name"><?= htmlspecialchars($_SESSION['user_name'] ?? 'User') ?></span>
                    <span class="user-role">Member</span>
                </div>
                <div class="user-avatar">
                    <?= strtoupper(substr($_SESSION['user_name'] ?? 'U', 0, 1)) ?>
                </div>
            </div>
        </header>

        <div class="dashboard-inner">
