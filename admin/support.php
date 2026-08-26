<?php
require_once __DIR__ . '/includes/admin-auth.php';
require_once __DIR__ . '/../config/database.php';

$pageTitle = "Support Tickets";
require_once __DIR__ . '/includes/header.php';
?>

<div class="admin-card">
    <div class="card-header">
        <h2>Support Center</h2>
    </div>
    <div class="table-responsive">
        <div style="padding: 40px; text-align: center; color: var(--text-secondary);">
            <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1" style="margin-bottom: 16px;"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"></path></svg>
            <p>No active support tickets found.</p>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
