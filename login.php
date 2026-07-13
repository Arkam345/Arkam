<?php
$page_title = 'Login';
require_once 'includes/header.php';

if (isLoggedIn()) {
    header('Location: index.php');
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($email) || empty($password)) {
        $error = 'Please fill in all fields.';
    } else {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['role'] = $user['role'];

            $stmt = $pdo->prepare("UPDATE cart SET user_id = ? WHERE session_id = ?");
            $stmt->execute([$user['id'], session_id()]);

            $stmt = $pdo->prepare("UPDATE wishlist SET user_id = ? WHERE session_id = ?");
            $stmt->execute([$user['id'], session_id()]);

            header('Location: ' . ($_GET['redirect'] ?? 'index.php'));
            exit;
        } else {
            $error = 'Invalid email or password.';
        }
    }
}
?>
<section class="auth-section">
    <div class="auth-container">
        <div class="auth-header">
            <div class="logo-icon"><i class="fas fa-crown"></i></div>
            <h1>Welcome Back</h1>
            <p>Sign in to your Velvet Timepieces account</p>
        </div>
        <?php if ($error): ?>
            <div class="toast error" style="display:flex;margin-bottom:20px;animation:none;"><i class="fas fa-times-circle"></i> <?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>
        <form method="POST">
            <div class="form-group">
                <label>Email Address</label>
                <input type="email" name="email" placeholder="your@email.com" required>
            </div>
            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" placeholder="Enter your password" required>
            </div>
            <div class="form-options">
                <label><input type="checkbox" checked> Remember me</label>
                <a href="#">Forgot password?</a>
            </div>
            <button type="submit" class="btn btn-gold form-submit">Sign In <i class="fas fa-arrow-right"></i></button>
        </form>
        <div class="form-footer">
            Don't have an account? <a href="register.php">Create one here</a>
        </div>
    </div>
</section>
<?php require_once 'includes/footer.php'; ?>
