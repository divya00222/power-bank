<?php
require_once '../includes/dashboard-layout.php';
?>

<div class="dashboard-page-header">
    <h1>Withdraw Earnings</h1>
    <p>Available Balance: <strong class="success">₹125.00</strong></p>
</div>

<div class="dashboard-section" style="max-width: 600px;">
    <div class="section-header">
        <h2>Submit Withdrawal Request</h2>
    </div>
    <div style="padding: 24px;">
        <form action="" method="POST">
            <div class="form-group" style="margin-bottom: 20px;">
                <label class="form-label" style="display: block; margin-bottom: 8px; font-weight: 500;">Enter Amount (₹)</label>
                <input type="number" class="form-control" style="width: 100%; padding: 12px; border: 1px solid var(--border-color); border-radius: var(--radius-sm);" placeholder="Enter amount" min="10" required>
            </div>
            
            <div class="form-group" style="margin-bottom: 20px;">
                <label class="form-label" style="display: block; margin-bottom: 8px; font-weight: 500;">Withdraw Method</label>
                <div style="display: flex; gap: 20px;">
                    <label style="display: flex; align-items: center; gap: 8px; cursor: pointer; padding: 12px 20px; border: 1px solid var(--primary-blue); border-radius: var(--radius-sm); background: rgba(18, 87, 214, 0.05); color: var(--primary-blue);">
                        <input type="radio" name="method" value="upi" checked> UPI
                    </label>
                    <label style="display: flex; align-items: center; gap: 8px; cursor: pointer; padding: 12px 20px; border: 1px solid var(--border-color); border-radius: var(--radius-sm);">
                        <input type="radio" name="method" value="bank"> Bank Transfer
                    </label>
                </div>
            </div>
            
            <div class="form-group" style="margin-bottom: 24px;">
                <label class="form-label" style="display: block; margin-bottom: 8px; font-weight: 500;">UPI ID</label>
                <input type="text" class="form-control" style="width: 100%; padding: 12px; border: 1px solid var(--border-color); border-radius: var(--radius-sm);" placeholder="Enter your UPI ID" required>
            </div>
            
            <button type="submit" class="btn btn-primary btn-large btn-block" style="width: 100%;">Withdraw Now</button>
        </form>
    </div>
</div>

<div class="dashboard-section">
    <div class="section-header">
        <h2>Withdrawal History</h2>
    </div>
    <div class="table-responsive">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Amount</th>
                    <th>Method</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>29 Apr 2024</td>
                    <td>₹100.00</td>
                    <td>UPI</td>
                    <td><span class="badge badge-active" style="background: rgba(18, 166, 106, 0.1); color: var(--success-green);">Success</span></td>
                </tr>
            </tbody>
        </table>
    </div>
</div>

<?php require_once '../includes/dashboard-footer.php'; ?>
