<?php
require_once 'includes/db.php';
require_once 'includes/functions.php';

//If the user is already logged in they dont need this page
if (is_logged_in()) {
    header('Location: index.php');
    exit;
}

$error = [];
$full_name = $email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    //CSRF token check
    if (!check_csrf($_POST['csrf'] ?? '')) {
        $error[] = "Invalid CSRF token. Please try again.";
    }

    $full_name = trim($_POST['full_name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';

    //validate inputs
    if (empty($full_name)) {
        $error[] = "Full name is required";
    }
    if (empty($email)) {
        $error[] = "Email is required";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error[] = "Invalid email format";
    }
    if (empty($password)) {
        $error[] = "Password is required";
    } elseif (strlen($password) < 8) {
        $error[] = "Password must be at least 8 characters long";
    }
    if ($password !== $confirm_password) {
        $error[] = "Passwords do not match";
    }

    //check if email already unique
    if (empty($error)) {
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            $error[] = "Email is already registered";
        }
    }

    //handle the profile picture
    $pictureName = null;
    $pictureName = null;
    if (empty($error)) {
        list($pictureName, $uploadError) = save_profile_picture($_FILES['profile_picture'] ?? null);
        if ($uploadError) {
            $error[] = $uploadError;
        }
    }
    

//inser the new user 

if (empty($error)) {
    $hash = password_hash($password, PASSWORD_DEFAULT);

    $stmt = $pdo->prepare("INSERT INTO users (full_name, email, password_hash, profile_picture) VALUES (?, ?, ?, ?)");
    $stmt->execute([$full_name, $email, $hash, $pictureName]);
    set_flash('success', 'Registration successful! You can now log in.');
    header('Location: login.php');
    exit;   
    }
}

$page_title = "Register";
require 'includes/header.php';
?>

<div class="auth-wrap">
    <div class="card">
        <h2>Create an Account</h2>
        <?php if (!empty($error)): ?>
            <div class="alert alert-error">
                <ul>
                    <?php foreach ($error as $err): ?>
                        <li><?= e($err) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <form method="post" enctype="multipart/form-data" id="registerForm" novalidate>
            <input type="hidden" name="csrf" value="<?= csrf_token() ?>">

            <label>Full Name *</label>
            <input type="text" name="full_name" id="full_name" value="<?= e($full_name) ?>" maxlength="100" required>

            <label>Email *</label>
            <input type="email" name="email" value="<?= e($email) ?>" required>

            <label>Password *</label>
            <input type="password" name="password"  id ="password" placeholder="At least 8 characters" required>

            <label>Confirm Password *</label>
            <input type="password" name="confirm_password" id="confirm_password" required>

            <label>Profile Picture (optional)</label>
            <input type="file" name="profile_picture" id="profile_picture" accept="image/jpeg,image/png,image/webp">
            <small class="muted">Max 2MB. JPG/PNG/WEBP only.</small>

            <div class="preview-box">
                <img id="preview" alt="Preview" style="display:none;">
                    </div>

                    <button type="submit" class="btn">Register</button>
                    </form>

                    <p class="muted" style="margin-top:14px;">Already have an account? <a href="login.php">Login here</a>.</p>
    </div>
</div>

<?php require 'includes/footer.php'; ?>