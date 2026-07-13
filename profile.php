<?php
$page_title = 'My Profile';
require_once 'includes/header.php';

if (!isLoggedIn()) {
    header('Location: login.php?redirect=profile.php');
    exit;
}

$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($password) {
        $hashed = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $pdo->prepare("UPDATE users SET username = ?, email = ?, password = ? WHERE id = ?");
        $stmt->execute([$username, $email, $hashed, $_SESSION['user_id']]);
    } else {
        $stmt = $pdo->prepare("UPDATE users SET username = ?, email = ? WHERE id = ?");
        $stmt->execute([$username, $email, $_SESSION['user_id']]);
    }
    $_SESSION['username'] = $username;
    $msg = 'Profile updated successfully.';
}

$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$_SESSION['user_id']]);
$user = $stmt->fetch();
?>
<section class="section">
    <div class="container">
        <div class="auth-container" style="max-width:600px;">
            <div class="auth-header">
                <h1>My Profile</h1>
            </div>
            <?php if ($msg): ?>
                <div class="toast success" style="display:flex;margin-bottom:20px;animation:none;"><i class="fas fa-check-circle"></i> <?php echo $msg; ?></div>
            <?php endif; ?>
            <form method="POST">
                <div class="form-group">
                    <label>Username</label>
                    <input type="text" name="username" value="<?php echo htmlspecialchars($user['username']); ?>" required>
                </div>
                <div class="form-group">
                    <label>Email</label>
                    <input type="email" name="email" value="<?php echo htmlspecialchars($user['email']); ?>" required>
                </div>
                <div class="form-group">
                    <label>New Password (leave blank to keep current)</label>
                    <input type="password" name="password" placeholder="Enter new password">
                </div>
                <button type="submit" class="btn btn-gold form-submit">Update Profile</button>
            </form>
            <div style="margin-top:20px;text-align:center;">
                <a href="orders.php" style="color:var(--gold);">View My Orders</a>
            </div>
        </div>
    </div>
</section>
<?php require_once 'includes/footer.php'; ?>
