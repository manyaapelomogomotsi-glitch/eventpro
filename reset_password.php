<?php 
require_once 'includes/db.php';
require_once 'includes/functions.php';

$submittedToken = $_GET['token'] ?? ($_POST['token'] ?? '');
$token = is_string($submittedToken) ? $submittedToken : '';
$error = [];


//validation the token
$stmt = $pdo->prepare("SELECT * FROM password_resets WHERE token_hash = ? AND expires_at > NOW() LIMIT 1");
$stmt->execute([hash('sha256', $token)]);
$reset = $stmt->fetch();

if (!$reset) {
    $page_title = "Reset Password";
    require 'includes/header.php';
    echo "<div class='card'><h2>Reset Password</h2>
    <div class='alert-error'>Invalid or expired token. Please request a new password reset.</div></div>";
    require 'includes/footer.php';
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!check_csrf($_POST['csrf'] ?? '')) {
        $error[] = "Invalid CSRF token.";
    }

    $password = $_POST['password'] ?? '';
    $confirm = $_POST['confirm_password'] ?? '';

    if (strlen($password) < 8) {
        $error[] = "Password must be at least 8 characters long.";
    }

    if ($password !== $confirm) {
        $error[] = "Passwords do not match.";
    }

    if (empty($error)) {
        $hashed = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $pdo->prepare("UPDATE users SET password_hash = ? WHERE id = ?");
        $stmt->execute([$hashed, $reset['user_id']]);

        $pdo->prepare("DELETE FROM password_resets WHERE user_id = ?")->execute([$reset['user_id']]);

        set_flash('success', 'Your password has been reset successfully. You can now log in.');
        header("Location: login.php");
        exit;
    }
}

$page_title = "Reset Password";
require 'includes/header.php';
?>

<div class="auth-wrap">
    <div class="card">
        <h2>New password</h2>

        <?php if (!empty($error)): ?>
            <div class="alert-error">
                <?php foreach ($error as $err): ?><div><?= e($err) ?></div><?php endforeach; ?>
            </div>
        <?php endif; ?>

        <form method="post" id="resetForm" novalidate>
            <input type="hidden" name="csrf" value="<?= csrf_token() ?>">
            <input type="hidden" name="token" value="<?= e($token) ?>">

            <label>New Password</label>
            <input type="password" name="password" id="password" required minlength="8">

            <label>Confirm New Password</label>
            <input type="password" name="confirm_password" id="confirm" required minlength="8">

            <button type="submit" class="btn">Reset Password</button>
        </form>
    </div>
</div>

<?php require 'includes/footer.php'; ?>