<?php
require_once 'includes/db.php';
require_once 'includes/functions.php';
require_login();

$me = current_user($pdo);
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

$stmt = $pdo->prepare("SELECT id, full_name, email, profile_picture, created_at FROM users WHERE id = ? LIMIT 1");
$stmt->execute([$id]);
$user = $stmt->fetch();

if (!$user) {
    set_flash('error', 'User not found.');
    header("Location: search.php");
    exit;
}

// their public events (this page is VIEW ONLY)
$stmt = $pdo->prepare("SELECT * FROM events WHERE user_id = ? ORDER BY event_date ASC");
$stmt->execute([$user['id']]);
$events = $stmt->fetchAll();

$page_title = $user['full_name'];
require 'includes/header.php';
?>

<div class="card">
    <h2><?= e($user['full_name']) ?></h2>

    <div class="profile-head">
        <img class="avatar" src="<?= e(profile_picture_path($user['profile_picture'])) ?>" alt="Profile picture">
        <div>
            <div class="muted small"><?= e($user['email']) ?></div>
            <div class="muted small">Member since <?= e(date('d M Y', strtotime($user['created_at']))) ?></div>
        </div>
    </div>

    <?php if ((int)$user['id'] !== (int)$me['id']): ?>
        <div class="btn-row" style="margin-top:16px;">
            <a class="btn" href="conversation.php?user=<?= (int)$user['id'] ?>">Send Message</a>
        </div>
    <?php endif; ?>
</div>

<div class="card">
    <h3>Events by <?= e($user['full_name']) ?></h3>

    <?php if (!$events): ?>
        <p class="muted">This user has no events.</p>
    <?php else: ?>
        <table class="table">
            <thead>
                <tr><th>Date</th><th>Event</th><th>Location</th><th>Category</th></tr>
            </thead>
            <tbody>
            <?php foreach ($events as $ev): ?>
                <tr>
                    <td class="nowrap"><?= e(date('Y-m-d H:i', strtotime($ev['event_date']))) ?></td>
                    <td><strong><?= e($ev['title']) ?></strong></td>
                    <td><?= e($ev['location']) ?></td>
                    <td><?= e($ev['category']) ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>

<?php require 'includes/footer.php'; ?>