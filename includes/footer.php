<?php
// includes/footer.php
?>
    <footer class="main-footer">
        <div class="container footer-container">
            <div class="footer-brand">
                <a href="<?= APP_URL ?>/index.php" class="logo">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="var(--yellow-accent)" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"></polygon></svg>
                    <span>PowerEarn</span>
                </a>
                <p>Smart platform that allows you to earn passive income by sharing power banks in high traffic locations. Build the world's largest network of power banks while creating financial freedom for everyone.</p>
            </div>
            <div class="footer-links">
                <h4>Quick Links</h4>
                <a href="<?= APP_URL ?>/plans.php">Investment Plans</a>
                <a href="<?= APP_URL ?>/how-it-works.php">How it Works</a>
                <a href="<?= APP_URL ?>/about.php">About Us</a>
                <a href="<?= APP_URL ?>/affiliate.php">Affiliate Program</a>
            </div>
            <div class="footer-links">
                <h4>Support</h4>
                <a href="<?= APP_URL ?>/faq.php">FAQ</a>
                <a href="<?= APP_URL ?>/contact.php">Contact Us</a>
                <a href="#">Terms & Conditions</a>
                <a href="#">Privacy Policy</a>
            </div>
            <div class="footer-contact">
                <h4>Get in Touch</h4>
                <p style="display: flex; align-items: center; gap: 8px;">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path><polyline points="22,6 12,13 2,6"></polyline></svg>
                    support@powerearn.com
                </p>
                <p style="display: flex; align-items: center; gap: 8px;">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path></svg>
                    +91 98765 43210
                </p>
                <p style="display: flex; align-items: flex-start; gap: 8px; margin-top: 12px;">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="flex-shrink: 0; margin-top: 4px;"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path><circle cx="12" cy="10" r="3"></circle></svg>
                    <span>PowerEarn Technology Pvt. Ltd.<br>123, Digital City, India</span>
                </p>
            </div>
        </div>
        <div class="footer-bottom">
            <div class="container">
                <p>&copy; <?= date('Y') ?> PowerEarn Technology Pvt. Ltd. All rights reserved.</p>
            </div>
        </div>
    </footer>
    <script src="<?= APP_URL ?>/assets/js/main.js"></script>
</body>
</html>
