<?php 
require_once 'includes/db.php';
require_once 'includes/functions.php';

if (is_logged_in()
) {
    header('Location: index.php');
    exit;
}

$error = [];
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    //CSRF token check
    if (!check_csrf($_POST['csrf'] ?? '')) {
        $error[] = "Invalid CSRF token. Please try again.";
    }

    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($email === '' || $password === '') {
        $error[] = "Please enter both email and password";
    }

    if (empty($error)) {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password_hash'])) {
            session_regenerate_id(true);

            $_SESSION['user_id'] = $user['id'];
            set_flash('success', 'Welcome back!');
            header('Location: index.php');
            exit;
        } else {
            $error[] = "Invalid email or password";
        }
    }
}
        
$page_title = "Login";
require 'includes/header.php';
?>

<div class="auth-wrap">
    <div class ="card">
        <h2>Login</h2>

        <?php if (!empty($error)): ?>
            <div class="alert alert-error">
                <ul>
                    <?php foreach ($error as $err): ?>
                        <li><?= e($err) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <form method="post" id="loginForm" novalidate>
            <input type="hidden" name="csrf" value="<?= csrf_token() ?>">

            <label>Email</label>
            <input type="email" id="email" name="email" value="<?= e($email) ?>" required>

            <label>Password</label>
            <input type="password" id="password" name="password" required>

            <div class="btn-row">
                <button type="submit" class="btn">Login</button>
                <a href="forgot_password.php" class="btn small grey">Forgot Password</a>
            </div>
        </form>

        <p class="muted" style="margin-top:14px;">
            New Here? <a href="register.php">Create an account</a>.
        </p>
</div>

<div class="card">
    <h2>Welcome to EventPro</h2>
    <p>EventPro is your go to platform for managing and discovering events. Whether you're an event organizer or an attendee, EventPro provides the tools you need to create, manage, and explore events seamlessly.</p>
    <p>Join our community today and start your journey with EventPro!</p>
    <ul class="check-list">
        <li>Create and manage your events with ease.</li>
        <li>Discover events that match your interests.</li>
        <li>Connect with other event enthusiasts.</li>
        <li>Receive timely notifications about upcoming events.</li>
    </ul>
    <p>Don't miss out on the latest events happening around you. Sign up now and start discovering events.</p>
</div>
 </div>

 <?php require 'includes/footer.php'; ?>