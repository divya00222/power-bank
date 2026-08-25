<?php
require_once 'config/config.php';
require_once 'config/database.php';

if (is_logged_in()) {
    redirect('/dashboard/index.php');
}

$error = '';
$success = '';

// Pre-fill referral code if it's in the URL (e.g. ?ref=CODE)
$ref_code = isset($_GET['ref']) ? htmlspecialchars(trim($_GET['ref'])) : '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf_token($_POST['csrf_token'] ?? '')) {
        $error = "Invalid security token.";
    } else {
        $name = trim($_POST['name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $mobile = trim($_POST['mobile'] ?? '');
        $password = $_POST['password'] ?? '';
        $confirm_password = $_POST['confirm_password'] ?? '';
        $referral_code_input = trim($_POST['referral_code'] ?? '');
        $accept_terms = isset($_POST['accept_terms']);

        if (empty($name) || empty($email) || empty($mobile) || empty($password) || empty($confirm_password)) {
            $error = "All required fields must be filled.";
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $error = "Invalid email format.";
        } elseif ($password !== $confirm_password) {
            $error = "Passwords do not match.";
        } elseif (strlen($password) < 6) {
            $error = "Password must be at least 6 characters long.";
        } elseif (!$accept_terms) {
            $error = "You must accept the Terms and Conditions.";
        } else {
            // Check if email already exists
            $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
            $stmt->execute([$email]);
            if ($stmt->fetch()) {
                $error = "Email is already registered.";
            } else {
                // Determine referred_by ID if referral code is provided
                $referred_by_id = null;
                if (!empty($referral_code_input)) {
                    $ref_stmt = $pdo->prepare("SELECT id FROM users WHERE referral_code = ?");
                    $ref_stmt->execute([$referral_code_input]);
                    $referrer = $ref_stmt->fetch();
                    if ($referrer) {
                        $referred_by_id = $referrer['id'];
                    } else {
                        $error = "Invalid referral code.";
                    }
                }

                if (empty($error)) {
                    // Generate unique referral code for the new user
                    // E.g. PE + random 6 chars
                    $new_user_ref = 'PE' . strtoupper(substr(md5(uniqid(rand(), true)), 0, 6));

                    // Hash password
                    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

                    try {
                        $insert = $pdo->prepare("INSERT INTO users (name, email, mobile, password, referral_code, referred_by) VALUES (?, ?, ?, ?, ?, ?)");
                        $insert->execute([$name, $email, $mobile, $hashed_password, $new_user_ref, $referred_by_id]);
                        
                        $user_id = $pdo->lastInsertId();

                        // Set session and redirect
                        session_regenerate_id(true);
                        $_SESSION['user_id'] = $user_id;
                        $_SESSION['user_role'] = 'user';
                        $_SESSION['user_name'] = $name;

                        redirect('/dashboard/index.php');
                    } catch (PDOException $e) {
                        $error = "Registration failed. Please try again.";
                    }
                }
            }
        }
    }
}

require_once 'includes/header.php';
?>

<main class="page-main" style="padding: 80px 0; background: var(--very-light-blue); min-height: calc(100vh - 80px); display: flex; align-items: center;">
    <div class="container">
        <div style="max-width: 500px; margin: 0 auto; background: var(--white); padding: 40px; border-radius: var(--radius-lg); box-shadow: var(--shadow-md);">
            <div style="text-align: center; margin-bottom: 32px;">
                <h1 style="color: var(--primary-navy); font-size: 32px; margin-bottom: 8px;">Create Account</h1>
                <p style="color: var(--text-secondary);">Start your passive income journey today.</p>
            </div>

            <?php if ($error): ?>
                <div class="alert alert-danger" style="margin-bottom: 24px; padding: 12px; background: #fee2e2; color: #b91c1c; border-radius: var(--radius-sm); font-size: 14px;">
                    <?= htmlspecialchars($error) ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="">
                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>">
                
                <div class="form-group" style="margin-bottom: 20px;">
                    <label style="display: block; margin-bottom: 8px; color: var(--primary-navy); font-weight: 500;">Full Name</label>
                    <input type="text" name="name" class="form-control" style="width: 100%; padding: 12px; border: 1px solid var(--border-color); border-radius: var(--radius-md);" required placeholder="e.g. John Doe" value="<?= htmlspecialchars($_POST['name'] ?? '') ?>">
                </div>

                <div class="form-group" style="margin-bottom: 20px;">
                    <label style="display: block; margin-bottom: 8px; color: var(--primary-navy); font-weight: 500;">Email Address</label>
                    <input type="email" name="email" class="form-control" style="width: 100%; padding: 12px; border: 1px solid var(--border-color); border-radius: var(--radius-md);" required placeholder="you@example.com" value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
                </div>

                <div class="form-group" style="margin-bottom: 20px;">
                    <label style="display: block; margin-bottom: 8px; color: var(--primary-navy); font-weight: 500;">Phone Number</label>
                    <input type="text" name="mobile" class="form-control" style="width: 100%; padding: 12px; border: 1px solid var(--border-color); border-radius: var(--radius-md);" required placeholder="Your mobile number" value="<?= htmlspecialchars($_POST['mobile'] ?? '') ?>">
                </div>

                <div class="form-group" style="margin-bottom: 20px;">
                    <label style="display: block; margin-bottom: 8px; color: var(--primary-navy); font-weight: 500;">Password</label>
                    <input type="password" name="password" class="form-control" style="width: 100%; padding: 12px; border: 1px solid var(--border-color); border-radius: var(--radius-md);" required placeholder="Create a strong password">
                </div>

                <div class="form-group" style="margin-bottom: 20px;">
                    <label style="display: block; margin-bottom: 8px; color: var(--primary-navy); font-weight: 500;">Confirm Password</label>
                    <input type="password" name="confirm_password" class="form-control" style="width: 100%; padding: 12px; border: 1px solid var(--border-color); border-radius: var(--radius-md);" required placeholder="Repeat your password">
                </div>

                <div class="form-group" style="margin-bottom: 24px;">
                    <label style="display: block; margin-bottom: 8px; color: var(--primary-navy); font-weight: 500;">Referral Code (Optional)</label>
                    <input type="text" name="referral_code" class="form-control" style="width: 100%; padding: 12px; border: 1px solid var(--border-color); border-radius: var(--radius-md);" placeholder="If someone invited you" value="<?= htmlspecialchars($_POST['referral_code'] ?? $ref_code) ?>">
                </div>

                <div class="form-group" style="margin-bottom: 32px; display: flex; align-items: flex-start; gap: 12px;">
                    <input type="checkbox" name="accept_terms" id="accept_terms" required style="margin-top: 4px;">
                    <label for="accept_terms" style="color: var(--text-secondary); font-size: 14px; line-height: 1.5; cursor: pointer;">
                        I agree to the <a href="#" style="color: var(--primary-blue); text-decoration: none;">Terms of Service</a> and <a href="#" style="color: var(--primary-blue); text-decoration: none;">Privacy Policy</a>.
                    </label>
                </div>

                <button type="submit" class="btn btn-primary" style="width: 100%; padding: 14px; font-size: 16px;">Create Account</button>
            </form>

            <div style="text-align: center; margin-top: 24px; color: var(--text-secondary); font-size: 14px;">
                Already have an account? <a href="login.php" style="color: var(--primary-blue); text-decoration: none; font-weight: 600;">Log In</a>
            </div>
        </div>
    </div>
</main>

<?php require_once 'includes/footer.php'; ?>
