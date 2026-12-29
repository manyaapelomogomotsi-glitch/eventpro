<?php
require_once 'includes/functions.php';
require_once 'includes/db.php';

$message = '';
$resetLink = '';
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    //CSRF token check
    if (!check_csrf($_POST['csrf'] ?? '')) {
        $errors[] = "Invalid CSRF token. Please try again.";
    }

    $email = trim($_POST['email'] ?? '');

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Please enter a valid email address.";
    }

    if (empty($errors)) {
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ? LIMIT 1");
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if ($user) {
            $pdo->prepare("DELETE FROM password_resets WHERE user_id = ?")->execute([$user['id']]);

            $token = bin2hex(random_bytes(16));
            $expires = date("Y-m-d H:i:s", time() + 3600);

            $tokenHash = hash('sha256', $token);
            $stmt = $pdo->prepare("INSERT INTO password_resets (user_id, token_hash, expires_at) VALUES (?, ?, ?)");
            $stmt->execute([$user['id'], $tokenHash, $expires]);

            $resetLink = "reset_password.php?token=" . urlencode($token);
            $message = "A reset link has been generated. Click it below to set a new password.";
        } 
        else {
            $message = "If that email exists in our system, a reset link will be created.";
        }
    }
}

$page_title = "Forgot Password";
require 'includes/header.php';
?>

<div class="auth-wrap">
    <div class="card">
        <h2>Forgot Password</h2>

        <?php if ($errors): ?>
            <div class="alert alert-error">
                <?php foreach ($errors as $err): ?><div><?= e($err) ?></div><?php endforeach; ?>
            </div>
        <?php endif; ?>
            
        <?php if ($message): ?>
            <div class="alert alert-success"><?= e($message) ?></div>
        <?php endif; ?>
                    
        <?php if ($resetLink): ?>
            <p><a class="btn" href="<?= e($resetLink) ?>">Reset My Password</a></p>
        <?php endif; ?>
                        
        <form method="post">
            <input type="hidden" name="csrf" value="<?= csrf_token() ?>">
            <label>Email address</label>
            <input type="email" name="email" id="email" required>
            <button type="submit" class="btn">Send Reset Link</button>
        </form>

        <p class="muted" style="margin-top:14px;"><a href="login.php">Back to login</a></p>
    </div>
</div>

<?php require 'includes/footer.php'; ?>