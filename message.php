<?php
require_once 'includes/db.php';
require_once 'includes/functions.php';
require_login();

$me = current_user($pdo);

/*
 * This query finds every person I have spoken to.
 * IF() picks the "other" person depending on who sent the message.
 */
$stmt = $pdo->prepare(
    "SELECT u.id, u.full_name, u.email, u.profile_picture, MAX(m.created_at) AS last_time
     FROM messages m
     JOIN users u ON u.id = IF(m.sender_id = ?, m.receiver_id, m.sender_id)
     WHERE m.sender_id = ? OR m.receiver_id = ?
     GROUP BY u.id, u.full_name, u.email, u.profile_picture
     ORDER BY last_time DESC"
);
$stmt->execute([$me['id'], $me['id'], $me['id']]);
$conversations = $stmt->fetchAll();

$page_title = "Messages";
require 'includes/header.php';
?>

<div class="card">
    <h2>Messages</h2>
    <p class="muted small">Start a message from Search &rarr; User &rarr; Message.</p>
</div>

<div class="card">
    <h3>Recent Conversations</h3>

    <?php if (!$conversations): ?>
        <p class="muted">No messages yet. Say hello to someone!</p>
    <?php else: ?>
        <?php foreach ($conversations as $c): ?>
            <div class="result-row">
                <img class="avatar-sm" src="<?= e(profile_picture_path($c['profile_picture'])) ?>" alt="">
                <div style="flex:1;">
                    <strong><?= e($c['full_name']) ?></strong>
                    <div class="muted small"><?= e($c['email']) ?></div>
                </div>
                <a class="btn small" href="conversation.php?user=<?= (int)$c['id'] ?>">Open</a>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>

<?php require 'includes/footer.php'; ?>