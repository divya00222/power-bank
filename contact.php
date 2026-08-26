<?php 
require_once 'config/config.php';
require_once 'config/database.php';

$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Validate CSRF token (if we had one, but we'll just sanitize for now since phase 19 is later, but let's do basic sanitization)
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $subject = trim($_POST['subject'] ?? '');
    $message = trim($_POST['message'] ?? '');

    if (empty($name) || empty($email) || empty($subject) || empty($message)) {
        $error = "All fields are required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Invalid email format.";
    } else {
        try {
            $stmt = $pdo->prepare("INSERT INTO contact_messages (name, email, subject, message) VALUES (?, ?, ?, ?)");
            $stmt->execute([$name, $email, $subject, $message]);
            $success = "Your message has been sent successfully. We will get back to you shortly.";
        } catch (PDOException $e) {
            $error = "Failed to send message. Please try again later.";
        }
    }
}

$pageTitle = "Contact Us";
$pageDesc = "Have questions? Our support team is here to help. Get in touch with us via email or live support.";
require_once 'includes/header.php'; 
?>

<main class="page-main" style="padding: 80px 0; background: var(--very-light-blue);">
    <div class="container">
        <div style="text-align: center; max-width: 700px; margin: 0 auto 60px;">
            <h1 style="color: var(--primary-navy); margin-bottom: 24px; font-size: 40px;">Contact Us</h1>
            <p style="color: var(--text-secondary); font-size: 18px; line-height: 1.6;">Have questions or need assistance? Reach out to our support team.</p>
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1.5fr; gap: 60px; max-width: 1000px; margin: 0 auto;">
            
            <!-- Left: Contact Info -->
            <div>
                <h3 style="color: var(--primary-navy); font-size: 24px; margin-bottom: 30px;">Get in Touch</h3>
                
                <div style="display: flex; gap: 16px; margin-bottom: 24px;">
                    <div style="width: 48px; height: 48px; background: var(--white); color: var(--primary-blue); border-radius: 50%; display: flex; align-items: center; justify-content: center; box-shadow: var(--shadow-sm); flex-shrink: 0;">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path><polyline points="22,6 12,13 2,6"></polyline></svg>
                    </div>
                    <div>
                        <div style="color: var(--text-secondary); font-size: 14px; margin-bottom: 4px;">Email</div>
                        <strong style="color: var(--primary-navy);">support@powerearn.com</strong>
                    </div>
                </div>
                
                <div style="display: flex; gap: 16px; margin-bottom: 24px;">
                    <div style="width: 48px; height: 48px; background: var(--white); color: var(--primary-blue); border-radius: 50%; display: flex; align-items: center; justify-content: center; box-shadow: var(--shadow-sm); flex-shrink: 0;">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path></svg>
                    </div>
                    <div>
                        <div style="color: var(--text-secondary); font-size: 14px; margin-bottom: 4px;">Phone</div>
                        <strong style="color: var(--primary-navy);">+977 980 000 0000</strong>
                    </div>
                </div>

                <div style="display: flex; gap: 16px; margin-bottom: 24px;">
                    <div style="width: 48px; height: 48px; background: var(--white); color: var(--primary-blue); border-radius: 50%; display: flex; align-items: center; justify-content: center; box-shadow: var(--shadow-sm); flex-shrink: 0;">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="22" y1="2" x2="11" y2="13"></line><polygon points="22 2 15 22 11 13 2 9 22 2"></polygon></svg>
                    </div>
                    <div>
                        <div style="color: var(--text-secondary); font-size: 14px; margin-bottom: 4px;">Telegram</div>
                        <strong style="color: var(--primary-navy);">@PowerEarnSupport</strong>
                    </div>
                </div>

                <div style="display: flex; gap: 16px; margin-bottom: 24px;">
                    <div style="width: 48px; height: 48px; background: var(--white); color: var(--primary-blue); border-radius: 50%; display: flex; align-items: center; justify-content: center; box-shadow: var(--shadow-sm); flex-shrink: 0;">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path><circle cx="12" cy="10" r="3"></circle></svg>
                    </div>
                    <div>
                        <div style="color: var(--text-secondary); font-size: 14px; margin-bottom: 4px;">Address</div>
                        <strong style="color: var(--primary-navy);">Kathmandu, Nepal</strong>
                    </div>
                </div>
                
                <div style="display: flex; gap: 16px; margin-bottom: 24px;">
                    <div style="width: 48px; height: 48px; background: var(--white); color: var(--primary-blue); border-radius: 50%; display: flex; align-items: center; justify-content: center; box-shadow: var(--shadow-sm); flex-shrink: 0;">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg>
                    </div>
                    <div>
                        <div style="color: var(--text-secondary); font-size: 14px; margin-bottom: 4px;">Support Hours</div>
                        <strong style="color: var(--primary-navy);">24/7 Available</strong>
                    </div>
                </div>
            </div>

            <!-- Right: Contact Form -->
            <div style="background: var(--white); padding: 40px; border-radius: var(--radius-lg); box-shadow: var(--shadow-sm);">
                <h3 style="color: var(--primary-navy); font-size: 24px; margin-bottom: 30px;">Send a Message</h3>
                
                <?php if ($success): ?>
                    <div class="alert alert-success" style="margin-bottom: 20px;"><?= htmlspecialchars($success) ?></div>
                <?php endif; ?>
                
                <?php if ($error): ?>
                    <div class="alert alert-danger" style="margin-bottom: 20px;"><?= htmlspecialchars($error) ?></div>
                <?php endif; ?>

                <form method="POST" action="">
                    <div class="form-group">
                        <label>Name</label>
                        <input type="text" name="name" class="form-control" required placeholder="Your full name">
                    </div>
                    <div class="form-group">
                        <label>Email</label>
                        <input type="email" name="email" class="form-control" required placeholder="Your email address">
                    </div>
                    <div class="form-group">
                        <label>Subject</label>
                        <input type="text" name="subject" class="form-control" required placeholder="Message subject">
                    </div>
                    <div class="form-group">
                        <label>Message</label>
                        <textarea name="message" class="form-control" rows="5" required placeholder="How can we help you?"></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary btn-block">Send Message</button>
                </form>
            </div>
            
        </div>
    </div>
</main>

<style>
@media (max-width: 768px) {
    main.page-main > .container > div:nth-child(2) {
        grid-template-columns: 1fr !important;
    }
}
</style>

<?php require_once 'includes/footer.php'; ?>
