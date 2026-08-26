<?php
// admin/includes/header.php
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../config/database.php';

if (!is_logged_in() || $_SESSION['user_role'] !== 'admin') {
    header('Location: ' . APP_URL . '/login.php');
    exit;
}

$current_page = basename($_SERVER['PHP_SELF']);

function log_admin_action($pdo, $action, $details = '') {
    $stmt = $pdo->prepare("INSERT INTO admin_logs (admin_id, action, details, ip_address) VALUES (?, ?, ?, ?)");
    $stmt->execute([$_SESSION['user_id'], $action, $details, $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1']);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - PowerEarn</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --admin-primary: #020617;
            --admin-secondary: #0F172A;
            --admin-accent: #2563EB;
            --background: #F8FAFC;
            --white: #FFFFFF;
            --text-dark: #1E293B;
            --text-secondary: #64748B;
            --border-color: #E2E8F0;
            --success: #10B981;
            --danger: #EF4444;
            --warning: #F59E0B;
        }

        body {
            margin: 0;
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: var(--background);
            color: var(--text-dark);
            display: flex;
            min-height: 100vh;
            -webkit-font-smoothing: antialiased;
        }

        /* Sidebar */
        .admin-sidebar {
            width: 260px;
            background: var(--admin-primary);
            color: var(--text-secondary);
            display: flex;
            flex-direction: column;
            position: fixed;
            top: 0;
            bottom: 0;
            left: 0;
            z-index: 100;
        }

        .sidebar-brand {
            padding: 24px;
            border-bottom: 1px solid rgba(255,255,255,0.1);
            color: white;
            font-weight: 700;
            font-size: 20px;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .sidebar-nav {
            padding: 24px 0;
            flex: 1;
            overflow-y: auto;
        }

        .sidebar-nav a {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 24px;
            color: #94A3B8;
            text-decoration: none;
            font-weight: 500;
            transition: all 0.2s;
        }

        .sidebar-nav a:hover, .sidebar-nav a.active {
            background: rgba(255,255,255,0.05);
            color: white;
            border-radius: 6px;
            margin: 0 12px;
            padding: 12px 12px;
        }

        /* Main Content */
        .admin-content {
            flex: 1;
            margin-left: 260px;
            display: flex;
            flex-direction: column;
        }

        .admin-header {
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
        
        .admin-inner {
            padding: 32px;
            max-width: 1400px;
            width: 100%;
            box-sizing: border-box;
        }

        .card {
            background: var(--white);
            border-radius: 12px;
            border: 1px solid var(--border-color);
            box-shadow: 0 1px 3px rgba(0,0,0,0.05);
            padding: 24px;
        }
        
        .table-responsive {
            overflow-x: auto;
        }

        .data-table {
            width: 100%;
            border-collapse: collapse;
        }

        .data-table th, .data-table td {
            padding: 16px;
            text-align: left;
            border-bottom: 1px solid var(--border-color);
        }

        .data-table th {
            background: #fafafa;
            color: var(--text-secondary);
            font-size: 13px;
            text-transform: uppercase;
            font-weight: 600;
        }
        
        .btn {
            padding: 8px 16px;
            border-radius: 6px;
            font-weight: 500;
            text-decoration: none;
            cursor: pointer;
            border: 1px solid transparent;
            font-size: 14px;
            display: inline-block;
        }
        .btn-primary { background: var(--admin-accent); color: white; }
        .btn-success { background: var(--success); color: white; }
        .btn-danger { background: var(--danger); color: white; }
        .btn-outline { border-color: var(--border-color); color: var(--text-dark); background: white; }
        
        .badge {
            padding: 4px 10px;
            border-radius: 99px;
            font-size: 12px;
            font-weight: 600;
        }
        .bg-success-light { background: rgba(16, 185, 129, 0.1); color: var(--success); }
        .bg-danger-light { background: rgba(239, 68, 68, 0.1); color: var(--danger); }
        .bg-warning-light { background: rgba(245, 158, 11, 0.1); color: var(--warning); }
    </style>
</head>
<body>

    <?php include __DIR__ . '/sidebar.php'; ?>

    <main class="admin-content">
        <header class="admin-header">
            <div>
                <h2 style="margin: 0; font-size: 18px;">PowerEarn Admin</h2>
            </div>
            <div>
                Admin User
            </div>
        </header>
        <div class="admin-inner">
