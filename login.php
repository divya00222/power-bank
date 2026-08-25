<?php
require_once 'config/config.php';
require_once 'config/database.php';

if (is_logged_in()) {
    redirect('/dashboard/index.php');
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf_token($_POST['csrf_token'] ?? '')) {
        $error = "Invalid security token.";
    } else {
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        $remember = isset($_POST['remember_me']);

        if (empty($email) || empty($password)) {
            $error = "Email and Password are required.";
        } else {
            $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
            $stmt->execute([$email]);
            $user = $stmt->fetch();

            if ($user && password_verify($password, $user['password'])) {
                if ($user['status'] === 'suspended') {
                    $error = "Your account has been suspended. Please contact support.";
                } else {
                    session_regenerate_id(true);
                    $_SESSION['user_id'] = $user['id'];
                    $_SESSION['user_role'] = $user['role'];
                    $_SESSION['user_name'] = $user['name'];

                    if ($user['role'] === 'admin') {
                        redirect('/admin/index.php');
                    } else {
                        redirect('/dashboard/index.php');
                    }
                }
            } else {
                $error = "Invalid email or password.";
            }
        }
    }
}

require_once 'includes/header.php';
?>

<main class="page-main" style="padding: 80px 0; background: var(--very-light-blue); min-height: calc(100vh - 80px); display: flex; align-items: center;">
    <div class="container">
        <div style="max-width: 450px; margin: 0 auto; background: var(--white); padding: 40px; border-radius: var(--radius-lg); box-shadow: var(--shadow-md);">
            <div style="text-align: center; margin-bottom: 32px;">
                <h1 style="color: var(--primary-navy); font-size: 32px; margin-bottom: 8px;">Welcome Back</h1>
                <p style="color: var(--text-secondary);">Log in to your PowerEarn dashboard.</p>
            </div>

            <?php if ($error): ?>
                <div class="alert alert-danger" style="margin-bottom: 24px; padding: 12px; background: #fee2e2; color: #b91c1c; border-radius: var(--radius-sm); font-size: 14px;">
                    <?= htmlspecialchars($error) ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="">
                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>">
                
                <div class="form-group" style="margin-bottom: 20px;">
                    <label style="display: block; margin-bottom: 8px; color: var(--primary-navy); font-weight: 500;">Email Address</label>
                    <input type="email" name="email" class="form-control" style="width: 100%; padding: 12px; border: 1px solid var(--border-color); border-radius: var(--radius-md);" required placeholder="you@example.com" value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
                </div>

                <div class="form-group" style="margin-bottom: 24px;">
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 8px;">
                        <label style="color: var(--primary-navy); font-weight: 500;">Password</label>
                        <a href="#" style="color: var(--primary-blue); text-decoration: none; font-size: 14px;">Forgot Password?</a>
                    </div>
                    <div style="position: relative;">
                        <input type="password" name="password" id="password" class="form-control" style="width: 100%; padding: 12px; border: 1px solid var(--border-color); border-radius: var(--radius-md);" required placeholder="Enter your password">
                        <button type="button" id="togglePassword" style="position: absolute; right: 12px; top: 50%; transform: translateY(-50%); background: none; border: none; color: var(--text-secondary); cursor: pointer; display: flex;">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path><circle cx="12" cy="12" r="3"></circle></svg>
                        </button>
                    </div>
                </div>

                <div class="form-group" style="margin-bottom: 32px; display: flex; align-items: center; gap: 10px;">
                    <input type="checkbox" name="remember_me" id="remember_me" style="width: 16px; height: 16px;">
                    <label for="remember_me" style="color: var(--text-secondary); font-size: 14px; cursor: pointer;">Remember Me</label>
                </div>

                <button type="submit" class="btn btn-primary" style="width: 100%; padding: 14px; font-size: 16px;">Log In</button>
            </form>

            <div style="text-align: center; margin-top: 24px; color: var(--text-secondary); font-size: 14px;">
                Don't have an account? <a href="register.php" style="color: var(--primary-blue); text-decoration: none; font-weight: 600;">Create Account</a>
            </div>
        </div>
    </div>
</main>

<script>
document.getElementById('togglePassword').addEventListener('click', function() {
    const passwordInput = document.getElementById('password');
    const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
    passwordInput.setAttribute('type', type);
});
</script>

<?php require_once 'includes/footer.php'; ?>
