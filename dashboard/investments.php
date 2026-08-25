<?php
require_once '../includes/dashboard-layout.php';
?>

<div class="dashboard-page-header">
    <h1>My Investments</h1>
    <p>Manage your active power bank stations.</p>
</div>

<div class="dashboard-section">
    <div class="section-header">
        <h2>Active Stations</h2>
    </div>
    <div class="table-responsive">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Device ID</th>
                    <th>Plan</th>
                    <th>Daily Profit</th>
                    <th>Status</th>
                    <th>Start Date</th>
                    <th>End Date</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>#PB-10492</td>
                    <td>Power Station Basic</td>
                    <td class="success">₹0.50</td>
                    <td><span class="badge badge-active">Active</span></td>
                    <td>01 May 2024</td>
                    <td>31 May 2024</td>
                    <td><a href="device.php?id=10492" class="btn btn-outline" style="padding: 6px 12px; font-size: 12px;">View</a></td>
                </tr>
                <tr>
                    <td>#PB-10555</td>
                    <td>Power Station Plus</td>
                    <td class="success">₹0.90</td>
                    <td><span class="badge badge-active">Active</span></td>
                    <td>28 Apr 2024</td>
                    <td>28 May 2024</td>
                    <td><a href="device.php?id=10555" class="btn btn-outline" style="padding: 6px 12px; font-size: 12px;">View</a></td>
                </tr>
            </tbody>
        </table>
    </div>
</div>

<?php require_once '../includes/dashboard-footer.php'; ?>
