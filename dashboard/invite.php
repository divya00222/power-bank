<?php
// dashboard/invite.php
require_once __DIR__ . '/includes/header.php';

$user_id = $_SESSION['user_id'];

// Get referral code
$stmt = $pdo->prepare("SELECT referral_code FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch();
$ref_code = $user['referral_code'] ?? 'USERCODE';
$ref_link = "https://powerearn.com/r/" . $ref_code; // Simulated for display

// Get Stats
$stmt = $pdo->prepare("SELECT COUNT(*) FROM users WHERE referred_by = ?");
$stmt->execute([$user_id]);
$total_invites = $stmt->fetchColumn();

$stmt = $pdo->prepare("SELECT COUNT(DISTINCT u.id) FROM users u JOIN investments i ON u.id = i.user_id WHERE u.referred_by = ? AND i.status = 'active'");
$stmt->execute([$user_id]);
$successful_invites = $stmt->fetchColumn();

$pending_invites = max(0, $total_invites - $successful_invites);

$stmt = $pdo->prepare("SELECT SUM(amount) FROM transactions WHERE user_id = ? AND type = 'referral' AND status = 'completed'");
$stmt->execute([$user_id]);
$referral_earnings = $stmt->fetchColumn() ?: 0;
?>

<style>
.invite-header-card {
    background: linear-gradient(135deg, var(--primary-navy) 0%, var(--primary-blue) 100%);
    border-radius: var(--radius-lg);
    padding: 40px;
    color: white;
    text-align: center;
    margin-bottom: 32px;
    box-shadow: 0 10px 30px rgba(18, 87, 214, 0.2);
}
.invite-header-card h1 {
    color: white;
    margin-bottom: 16px;
    font-size: 28px;
}
.link-box {
    background: rgba(255, 255, 255, 0.1);
    border: 1px solid rgba(255, 255, 255, 0.2);
    padding: 16px 24px;
    border-radius: var(--radius-md);
    display: inline-flex;
    align-items: center;
    gap: 16px;
    margin-bottom: 24px;
    font-family: monospace;
    font-size: 16px;
    max-width: 100%;
}
.link-box span {
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
}
.share-grid {
    display: flex;
    justify-content: center;
    gap: 16px;
    flex-wrap: wrap;
}
.share-btn {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 12px 24px;
    border-radius: var(--radius-full);
    font-weight: 600;
    text-decoration: none;
    transition: transform 0.2s;
    font-size: 14px;
}
.share-btn:hover {
    transform: translateY(-2px);
}
.btn-whatsapp { background: #25D366; color: white; }
.btn-telegram { background: #0088cc; color: white; }
.btn-facebook { background: #1877F2; color: white; }
.btn-copy { background: white; color: var(--primary-navy); }

.stats-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 24px;
}
.stat-card {
    background: var(--white);
    padding: 24px;
    border-radius: var(--radius-lg);
    border: 1px solid var(--border-color);
    box-shadow: var(--shadow-sm);
    text-align: center;
}
.stat-card .value {
    font-size: 32px;
    font-weight: 700;
    color: var(--primary-navy);
    margin-bottom: 8px;
}
.stat-card .label {
    font-size: 14px;
    color: var(--text-secondary);
    font-weight: 500;
}
@media (max-width: 992px) {
    .stats-grid { grid-template-columns: 1fr 1fr; }
}
@media (max-width: 600px) {
    .stats-grid { grid-template-columns: 1fr; }
    .invite-header-card { padding: 32px 20px; }
}
</style>

<div class="dashboard-page-header">
    <h1 style="color: var(--primary-navy); margin-bottom: 8px;">Invite & Earn</h1>
    <p>Share your referral link and earn a 10% commission on every active purchase.</p>
</div>

<div class="invite-header-card">
    <h1>Invite Friends, Earn Together</h1>
    <p style="opacity: 0.9; margin-bottom: 32px; max-width: 600px; margin-left: auto; margin-right: auto; line-height: 1.6;">
        Your network is your net worth! Share PowerEarn with your friends. When they sign up and buy a power bank plan, you earn an instant bonus directly to your wallet.
    </p>
    
    <div class="link-box">
        <span id="refLink"><?= htmlspecialchars($ref_link) ?></span>
    </div>
    
    <div class="share-grid">
        <button onclick="copyLink()" class="share-btn btn-copy" id="copyBtn">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg>
            Copy Link
        </button>
        <a href="https://api.whatsapp.com/send?text=Join%20PowerEarn%20and%20start%20earning%20daily!%20<?= urlencode($ref_link) ?>" target="_blank" class="share-btn btn-whatsapp">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"></path></svg>
            WhatsApp
        </a>
        <a href="https://t.me/share/url?url=<?= urlencode($ref_link) ?>&text=Join%20PowerEarn!" target="_blank" class="share-btn btn-telegram">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="22" y1="2" x2="11" y2="13"></line><polygon points="22 2 15 22 11 13 2 9 22 2"></polygon></svg>
            Telegram
        </a>
        <a href="https://www.facebook.com/sharer/sharer.php?u=<?= urlencode($ref_link) ?>" target="_blank" class="share-btn btn-facebook">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"></path></svg>
            Facebook
        </a>
    </div>
</div>

<h2 style="font-size: 18px; color: var(--primary-navy); margin-bottom: 24px;">Referral Statistics</h2>
<div class="stats-grid">
    <div class="stat-card">
        <div class="value"><?= number_format($total_invites) ?></div>
        <div class="label">Total Invites</div>
    </div>
    <div class="stat-card">
        <div class="value" style="color: var(--success-green);"><?= number_format($successful_invites) ?></div>
        <div class="label">Successful Invites</div>
    </div>
    <div class="stat-card">
        <div class="value" style="color: #ca8a04;"><?= number_format($pending_invites) ?></div>
        <div class="label">Pending</div>
    </div>
    <div class="stat-card">
        <div class="value" style="color: var(--primary-blue);"><?= CURRENCY ?><?= number_format($referral_earnings, 2) ?></div>
        <div class="label">Referral Earnings</div>
    </div>
</div>

<script>
function copyLink() {
    const linkText = document.getElementById('refLink').innerText;
    navigator.clipboard.writeText(linkText).then(() => {
        const btn = document.getElementById('copyBtn');
        const originalHtml = btn.innerHTML;
        btn.innerHTML = '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="20 6 9 17 4 12"></polyline></svg> Copied!';
        setTimeout(() => {
            btn.innerHTML = originalHtml;
        }, 2000);
    }).catch(err => {
        alert("Failed to copy link: " + err);
    });
}
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
