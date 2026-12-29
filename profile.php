<?php
require_once 'includes/db.php';
require_once 'includes/functions.php';
require_login();

$me     = current_user($pdo);
$errors = [];
$fullName = $me['full_name'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (!check_csrf($_POST['csrf'] ?? '')) {
        $errors[] = "Invalid form submission.";
    }

    $fullName = trim($_POST['full_name'] ?? '');

    if ($fullName === '') {
        $errors[] = "Full name cannot be empty.";
    } elseif (mb_strlen($fullName) > 100) {
        $errors[] = "Full name is too long.";
    }

    // optional new picture
    $newPicture = $me['profile_picture'];
    if (empty($errors)) {
        list($uploaded, $uploadError) = save_profile_picture($_FILES['profile_picture'] ?? null);
        if ($uploadError) {
            $errors[] = $uploadError;
        }
        if ($uploaded) {
            $newPicture = $uploaded;
        }
    }

    if (empty($errors)) {
        $stmt = $pdo->prepare("UPDATE users SET full_name = ?, profile_picture = ? WHERE id = ?");
        $stmt->execute([$fullName, $newPicture, $me['id']]);

        set_flash('success', 'Profile updated.');
        header("Location: profile.php");
        exit;
    }
}

// my recent events (to display on the profile page)
$stmt = $pdo->prepare("SELECT * FROM events WHERE user_id = ? ORDER BY event_date DESC LIMIT 3");
$stmt->execute([$me['id']]);
$recent = $stmt->fetchAll();

$page_title = "My Profile";
require 'includes/header.php';
?>

<div class="grid-2">

    <div class="card">
        <h2>Your Profile</h2>

        <div class="profile-head">
            <img class="avatar" src="<?= e(profile_picture_path($me['profile_picture'])) ?>" alt="Profile picture">
            <div>
                <strong><?= e($me['full_name']) ?></strong>
                <div class="muted small"><?= e($me['email']) ?></div>
            </div>
        </div>

        <h3 style="margin-top:22px;">Update Profile</h3>

        <?php if ($errors): ?>
            <div class="alert alert-error">
                <?php foreach ($errors as $err): ?><div><?= e($err) ?></div><?php endforeach; ?>
            </div>
        <?php endif; ?>

        <form method="post" enctype="multipart/form-data" id="profileForm" novalidate>
            <input type="hidden" name="csrf" value="<?= csrf_token() ?>">

            <label>Full Name</label>
            <input type="text" name="full_name" id="full_name" value="<?= e($fullName) ?>">

            <label>Profile Picture</label>
            <input type="file" name="profile_picture" id="profile_picture" accept="image/jpeg,image/png,image/webp">
            <small class="muted">Max 2MB. JPG/PNG/WEBP only.</small>

            <div class="preview-box">
                <img id="preview" alt="Preview" style="display:none;">
            </div>

            <button type="submit" class="btn">Save</button>
        </form>
    </div>

    <div class="card">
        <h2>Your Recent Events</h2>

        <?php if (!$recent): ?>
            <p class="muted">You have not created any events yet.</p>
        <?php else: ?>
            <?php foreach ($recent as $ev): ?>
                <div class="mini-event">
                    <strong><?= e($ev['title']) ?></strong>
                    <div class="muted small">
                        <?= e($ev['category']) ?> &bull;
                        <?= e(date('Y-m-d H:i', strtotime($ev['event_date']))) ?> &bull;
                        <?= e($ev['location']) ?>
                    </div>
                    <div class="small"><?= e(mb_strimwidth($ev['description'] ?? '', 0, 120, '...')) ?></div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>

</div>

<?php require 'includes/footer.php'; ?>