<?php
// dashboard/account.php
require_once __DIR__ . '/includes/header.php';

$user_id = $_SESSION['user_id'];

$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch();

$initials = strtoupper(substr($user['name'], 0, 1));
?>

<style>
.account-layout {
    display: grid;
    grid-template-columns: 280px 1fr;
    gap: 32px;
}
.settings-sidebar {
    background: var(--white);
    border-radius: var(--radius-lg);
    border: 1px solid var(--border-color);
    box-shadow: var(--shadow-sm);
    overflow: hidden;
    position: sticky;
    top: 24px;
}
.settings-nav {
    display: flex;
    flex-direction: column;
}
.settings-nav-item {
    padding: 16px 24px;
    border-bottom: 1px solid var(--border-color);
    display: flex;
    align-items: center;
    gap: 12px;
    color: var(--text-secondary);
    text-decoration: none;
    font-weight: 500;
    transition: all 0.2s;
    cursor: pointer;
}
.settings-nav-item:last-child {
    border-bottom: none;
}
.settings-nav-item:hover, .settings-nav-item.active {
    background: var(--very-light-blue);
    color: var(--primary-blue);
}
.settings-nav-item.active {
    border-left: 3px solid var(--primary-blue);
    padding-left: 21px;
}

.settings-panel {
    background: var(--white);
    border-radius: var(--radius-lg);
    border: 1px solid var(--border-color);
    box-shadow: var(--shadow-sm);
    padding: 32px;
    display: none;
}
.settings-panel.active {
    display: block;
}

.profile-header {
    display: flex;
    align-items: center;
    gap: 24px;
    margin-bottom: 32px;
    padding-bottom: 32px;
    border-bottom: 1px solid var(--border-color);
}
.profile-avatar-lg {
    width: 80px;
    height: 80px;
    background: linear-gradient(135deg, var(--primary-navy) 0%, var(--primary-blue) 100%);
    color: white;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 32px;
    font-weight: 700;
    position: relative;
}
.avatar-edit-btn {
    position: absolute;
    bottom: -5px;
    right: -5px;
    background: var(--white);
    border: 1px solid var(--border-color);
    width: 32px;
    height: 32px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: var(--text-secondary);
    cursor: pointer;
    box-shadow: var(--shadow-sm);
    transition: all 0.2s;
}
.avatar-edit-btn:hover {
    color: var(--primary-blue);
    border-color: var(--primary-blue);
}

.form-group {
    margin-bottom: 24px;
}
.form-group label {
    display: block;
    font-weight: 500;
    color: var(--primary-navy);
    margin-bottom: 8px;
    font-size: 14px;
}
.form-control {
    width: 100%;
    padding: 12px 16px;
    border: 1px solid var(--border-color);
    border-radius: var(--radius-sm);
    font-size: 15px;
    box-sizing: border-box;
    transition: border-color 0.2s;
}
.form-control:focus {
    border-color: var(--primary-blue);
    outline: none;
}
.form-control:disabled {
    background: #f1f5f9;
    color: var(--text-secondary);
    cursor: not-allowed;
}
.grid-2 {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 24px;
}

.toast {
    position: fixed;
    bottom: 24px;
    right: 24px;
    background: #1e293b;
    color: white;
    padding: 12px 24px;
    border-radius: var(--radius-md);
    box-shadow: 0 10px 15px -3px rgba(0,0,0,0.1);
    display: flex;
    align-items: center;
    gap: 12px;
    transform: translateY(100px);
    opacity: 0;
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    z-index: 1000;
}
.toast.show {
    transform: translateY(0);
    opacity: 1;
}
.toast-success { border-left: 4px solid var(--success-green); }
.toast-error { border-left: 4px solid var(--danger-red); }

@media (max-width: 992px) {
    .account-layout {
        grid-template-columns: 1fr;
    }
    .settings-sidebar {
        position: static;
    }
    .settings-nav {
        flex-direction: row;
        overflow-x: auto;
    }
    .settings-nav-item {
        border-bottom: 2px solid transparent;
        white-space: nowrap;
    }
    .settings-nav-item.active {
        border-left: none;
        border-bottom: 2px solid var(--primary-blue);
        padding-left: 24px;
    }
    .grid-2 {
        grid-template-columns: 1fr;
    }
}
</style>

<div class="dashboard-page-header">
    <h1 style="color: var(--primary-navy); margin-bottom: 8px;">Account Settings</h1>
    <p>Manage your personal profile, security, and preferences.</p>
</div>

<div class="account-layout">
    <!-- Sidebar Navigation -->
    <div class="settings-sidebar">
        <div class="settings-nav">
            <div class="settings-nav-item active" data-target="panel-profile">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path><circle cx="12" cy="7" r="4"></circle></svg>
                Edit Profile
            </div>
            <div class="settings-nav-item" data-target="panel-security">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect><path d="M7 11V7a5 5 0 0 1 10 0v4"></path></svg>
                Security & Password
            </div>
            <div class="settings-nav-item" data-target="panel-payment">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="1" y="4" width="22" height="16" rx="2" ry="2"></rect><line x1="1" y1="10" x2="23" y2="10"></line></svg>
                Payment Methods
            </div>
            <div class="settings-nav-item" data-target="panel-kyc">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline><line x1="16" y1="13" x2="8" y2="13"></line><line x1="16" y1="17" x2="8" y2="17"></line><polyline points="10 9 9 9 8 9"></polyline></svg>
                KYC Verification
            </div>
            <div class="settings-nav-item" data-target="panel-notifications">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"></path><path d="M13.73 21a2 2 0 0 1-3.46 0"></path></svg>
                Notifications
            </div>
            <a href="<?= APP_URL ?>/logout.php" class="settings-nav-item" style="color: var(--danger-red);">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path><polyline points="16 17 21 12 16 7"></polyline><line x1="21" y1="12" x2="9" y2="12"></line></svg>
                Logout
            </a>
        </div>
    </div>

    <!-- Main Content Panels -->
    <div class="settings-content">
        
        <!-- Profile Panel -->
        <div class="settings-panel active" id="panel-profile">
            <h2 style="font-size: 20px; color: var(--primary-navy); margin-bottom: 24px; margin-top: 0;">Personal Information</h2>
            
            <div class="profile-header">
                <div class="profile-avatar-lg">
                    <?= $initials ?>
                    <div class="avatar-edit-btn" onclick="showToast('Profile photo upload coming soon!', 'info')">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path><polyline points="17 8 12 3 7 8"></polyline><line x1="12" y1="3" x2="12" y2="15"></line></svg>
                    </div>
                </div>
                <div>
                    <h3 style="margin: 0 0 4px; color: var(--primary-navy);"><?= htmlspecialchars($user['name']) ?></h3>
                    <div style="color: var(--text-secondary); font-size: 14px;">Member since <?= date('F Y', strtotime($user['created_at'])) ?></div>
                </div>
            </div>

            <form id="profileForm">
                <div class="grid-2">
                    <div class="form-group">
                        <label>Full Name</label>
                        <input type="text" name="name" class="form-control" value="<?= htmlspecialchars($user['name']) ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Email Address</label>
                        <input type="email" class="form-control" value="<?= htmlspecialchars($user['email']) ?>" disabled>
                        <small style="color: var(--text-secondary); font-size: 12px; margin-top: 4px; display: block;">Email cannot be changed.</small>
                    </div>
                </div>
                
                <div class="grid-2">
                    <div class="form-group">
                        <label>Phone Number</label>
                        <input type="tel" name="mobile" class="form-control" value="<?= htmlspecialchars($user['mobile']) ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Referral Code</label>
                        <div style="position: relative;">
                            <input type="text" class="form-control" value="<?= htmlspecialchars($user['referral_code']) ?>" disabled>
                            <button type="button" onclick="navigator.clipboard.writeText('<?= htmlspecialchars($user['referral_code']) ?>'); showToast('Code copied!', 'success');" style="position: absolute; right: 8px; top: 8px; background: var(--very-light-blue); color: var(--primary-blue); border: none; padding: 4px 12px; border-radius: 4px; cursor: pointer; font-size: 12px; font-weight: 600;">Copy</button>
                        </div>
                    </div>
                </div>

                <div style="margin-top: 16px;">
                    <button type="submit" class="btn btn-primary" id="saveProfileBtn">Save Changes</button>
                </div>
            </form>
        </div>

        <!-- Security Panel (Mock) -->
        <div class="settings-panel" id="panel-security">
            <h2 style="font-size: 20px; color: var(--primary-navy); margin-bottom: 24px; margin-top: 0;">Security & Password</h2>
            <form onsubmit="event.preventDefault(); showToast('Password change simulation successful.', 'success'); this.reset();">
                <div class="form-group" style="max-width: 400px;">
                    <label>Current Password</label>
                    <input type="password" class="form-control" required placeholder="Enter current password">
                </div>
                <div class="form-group" style="max-width: 400px;">
                    <label>New Password</label>
                    <input type="password" class="form-control" required placeholder="Enter new password">
                </div>
                <div class="form-group" style="max-width: 400px; margin-bottom: 32px;">
                    <label>Confirm New Password</label>
                    <input type="password" class="form-control" required placeholder="Confirm new password">
                </div>
                <button type="submit" class="btn btn-primary">Update Password</button>
            </form>
        </div>

        <!-- Payment Panel (Mock) -->
        <div class="settings-panel" id="panel-payment">
            <h2 style="font-size: 20px; color: var(--primary-navy); margin-bottom: 8px; margin-top: 0;">Saved Payment Methods</h2>
            <p style="color: var(--text-secondary); margin-bottom: 24px;">Manage your bank accounts and digital wallets for quick withdrawals.</p>
            
            <div style="border: 1px dashed var(--border-color); padding: 32px; text-align: center; border-radius: var(--radius-md); background: #fafafa;">
                <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" style="color: var(--text-secondary); margin-bottom: 12px;"><rect x="1" y="4" width="22" height="16" rx="2" ry="2"></rect><line x1="1" y1="10" x2="23" y2="10"></line></svg>
                <h3 style="margin: 0 0 8px; font-size: 16px; color: var(--primary-navy);">No Payment Methods Saved</h3>
                <p style="color: var(--text-secondary); margin-bottom: 16px; font-size: 14px;">Add a bank account or wallet to make withdrawals easier.</p>
                <button class="btn btn-primary" onclick="showToast('Feature coming soon!', 'info')">Add Payment Method</button>
            </div>
        </div>

        <!-- KYC Panel (Mock) -->
        <div class="settings-panel" id="panel-kyc">
            <h2 style="font-size: 20px; color: var(--primary-navy); margin-bottom: 8px; margin-top: 0;">KYC Verification</h2>
            <p style="color: var(--text-secondary); margin-bottom: 24px;">Verify your identity to increase withdrawal limits and secure your account.</p>
            
            <div style="display: flex; align-items: flex-start; gap: 16px; padding: 24px; background: #fffbeb; border: 1px solid #fef3c7; border-radius: var(--radius-md);">
                <div style="color: #f59e0b; flex-shrink: 0;">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"></path><line x1="12" y1="9" x2="12" y2="13"></line><line x1="12" y1="17" x2="12.01" y2="17"></line></svg>
                </div>
                <div>
                    <h3 style="margin: 0 0 8px; font-size: 16px; color: #92400e;">Unverified Account</h3>
                    <p style="color: #b45309; margin: 0 0 16px; font-size: 14px; line-height: 1.5;">Your account is currently unverified. Please upload a valid government-issued ID (Citizenship, Passport, or Driving License) to complete verification.</p>
                    <button class="btn btn-primary" onclick="showToast('KYC Portal opening soon.', 'info')" style="background: #f59e0b; border: none;">Start Verification</button>
                </div>
            </div>
        </div>
        
        <!-- Notifications Panel (Mock) -->
        <div class="settings-panel" id="panel-notifications">
            <h2 style="font-size: 20px; color: var(--primary-navy); margin-bottom: 24px; margin-top: 0;">Notification Preferences</h2>
            
            <div style="display: flex; justify-content: space-between; align-items: center; padding-bottom: 16px; border-bottom: 1px solid var(--border-color); margin-bottom: 16px;">
                <div>
                    <div style="font-weight: 500; color: var(--primary-navy); margin-bottom: 4px;">Daily Profit Alerts</div>
                    <div style="font-size: 13px; color: var(--text-secondary);">Receive a notification when daily profits are credited.</div>
                </div>
                <input type="checkbox" checked style="width: 18px; height: 18px; accent-color: var(--primary-blue);">
            </div>
            
            <div style="display: flex; justify-content: space-between; align-items: center; padding-bottom: 16px; border-bottom: 1px solid var(--border-color); margin-bottom: 16px;">
                <div>
                    <div style="font-weight: 500; color: var(--primary-navy); margin-bottom: 4px;">Referral Signups</div>
                    <div style="font-size: 13px; color: var(--text-secondary);">Get notified when a new user joins via your link.</div>
                </div>
                <input type="checkbox" checked style="width: 18px; height: 18px; accent-color: var(--primary-blue);">
            </div>
            
            <div style="display: flex; justify-content: space-between; align-items: center; padding-bottom: 16px; border-bottom: 1px solid var(--border-color); margin-bottom: 16px;">
                <div>
                    <div style="font-weight: 500; color: var(--primary-navy); margin-bottom: 4px;">Promotional Emails</div>
                    <div style="font-size: 13px; color: var(--text-secondary);">Receive updates about new plans and bonuses.</div>
                </div>
                <input type="checkbox" style="width: 18px; height: 18px; accent-color: var(--primary-blue);">
            </div>
            
            <button class="btn btn-primary" onclick="showToast('Preferences saved.', 'success')">Save Preferences</button>
        </div>

    </div>
</div>

<div id="toast" class="toast">
    <div id="toastIcon"></div>
    <div id="toastMessage" style="font-weight: 500; font-size: 14px;"></div>
</div>

<script>
// Tab Switching Logic
document.querySelectorAll('.settings-nav-item[data-target]').forEach(item => {
    item.addEventListener('click', function() {
        // Remove active class from all nav items and panels
        document.querySelectorAll('.settings-nav-item').forEach(nav => nav.classList.remove('active'));
        document.querySelectorAll('.settings-panel').forEach(panel => panel.classList.remove('active'));
        
        // Add active class to clicked nav and target panel
        this.classList.add('active');
        document.getElementById(this.getAttribute('data-target')).classList.add('active');
    });
});

// Toast Notification System
function showToast(message, type = 'info') {
    const toast = document.getElementById('toast');
    const msgEl = document.getElementById('toastMessage');
    const iconEl = document.getElementById('toastIcon');
    
    toast.className = 'toast show';
    msgEl.innerText = message;
    
    if (type === 'success') {
        toast.classList.add('toast-success');
        iconEl.innerHTML = '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="20 6 9 17 4 12"></polyline></svg>';
    } else if (type === 'error') {
        toast.classList.add('toast-error');
        iconEl.innerHTML = '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"></circle><line x1="15" y1="9" x2="9" y2="15"></line><line x1="9" y1="9" x2="15" y2="15"></line></svg>';
    } else {
        iconEl.innerHTML = '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="16" x2="12" y2="12"></line><line x1="12" y1="8" x2="12.01" y2="8"></line></svg>';
    }
    
    setTimeout(() => {
        toast.classList.remove('show');
    }, 3000);
}

// Profile AJAX Update
document.getElementById('profileForm').addEventListener('submit', function(e) {
    e.preventDefault();
    const btn = document.getElementById('saveProfileBtn');
    const originalText = btn.innerText;
    btn.innerText = 'Saving...';
    btn.disabled = true;

    const formData = new FormData(this);
    const data = Object.fromEntries(formData.entries());
    data.csrf_token = '<?= $_SESSION['csrf_token'] ?>';

    fetch('api/update_profile.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
        },
        body: JSON.stringify(data)
    })
    .then(response => response.json())
    .then(result => {
        if (result.success) {
            showToast(result.message, 'success');
        } else {
            showToast(result.message || 'Failed to update profile.', 'error');
        }
    })
    .catch(error => {
        showToast('An error occurred.', 'error');
    })
    .finally(() => {
        btn.innerText = originalText;
        btn.disabled = false;
    });
});
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
