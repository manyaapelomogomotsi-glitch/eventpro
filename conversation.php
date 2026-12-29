<?php
require_once 'includes/db.php';
require_once 'includes/functions.php';
require_login();

$me    = current_user($pdo);
$other = isset($_GET['user']) ? (int)$_GET['user'] : 0;

// you cannot have a conversation with yourself
if ($other <= 0 || $other === (int)$me['id']) {
    header("Location: message.php");
    exit;
}

$stmt = $pdo->prepare("SELECT id, full_name, email, profile_picture FROM users WHERE id = ? LIMIT 1");
$stmt->execute([$other]);
$otherUser = $stmt->fetch();

if (!$otherUser) {
    set_flash('error', 'User not found.');
    header("Location: message.php");
    exit;
}

$errors = [];

// send a new message
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (!check_csrf($_POST['csrf'] ?? '')) {
        $errors[] = "Invalid form submission.";
    }

    $text = trim($_POST['message'] ?? '');

    if ($text === '') {
        $errors[] = "Message cannot be empty.";
    } elseif (mb_strlen($text) > 1000) {
        $errors[] = "Message is too long (max 1000 characters).";
    }

    if (empty($errors)) {
        $stmt = $pdo->prepare(
            "INSERT INTO messages (sender_id, receiver_id, body) VALUES (?, ?, ?)"
        );
        $stmt->execute([$me['id'], $otherUser['id'], $text]);

        header("Location: conversation.php?user=" . $otherUser['id']);
        exit;
    }
}

/*
 * Load the conversation.
 * The WHERE clause makes sure I can only ever see messages
 * where I am the sender or the receiver (access control).
 */
$stmt = $pdo->prepare(
    "SELECT * FROM messages
     WHERE (sender_id = ? AND receiver_id = ?)
        OR (sender_id = ? AND receiver_id = ?)
     ORDER BY created_at ASC"
);
$stmt->execute([$me['id'], $otherUser['id'], $otherUser['id'], $me['id']]);
$messages = $stmt->fetchAll();

$page_title = "Conversation";
require 'includes/header.php';
?>

<div class="card">
    <h2>Conversation</h2>

    <div class="profile-head">
        <img class="avatar-sm" src="<?= e(profile_picture_path($otherUser['profile_picture'])) ?>" alt="">
        <div style="flex:1;">
            <strong><?= e($otherUser['full_name']) ?></strong>
            <div class="muted small"><?= e($otherUser['email']) ?></div>
        </div>
        <a class="btn small grey" href="user_profile.php?id=<?= (int)$otherUser['id'] ?>">View Profile</a>
    </div>
</div>

<div class="card">
    <h3>Messages</h3>

    <?php if (!$messages): ?>
        <p class="muted">No messages yet. Say hello!</p>
    <?php else: ?>
        <div class="chat">
        <?php foreach ($messages as $m): ?>
            <div class="msg <?= (int)$m['sender_id'] === (int)$me['id'] ? 'mine' : 'theirs' ?>">
                <div class="msg-head">
                    <strong><?= (int)$m['sender_id'] === (int)$me['id'] ? 'You' : e($otherUser['full_name']) ?></strong>
                    <span class="msg-time"><?= e(date('Y-m-d H:i', strtotime($m['created_at']))) ?></span>
                </div>
                <div class="msg-body"><?= nl2br(e($m['body'])) ?></div>
            </div>
        <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <?php if ($errors): ?>
        <div class="alert alert-error">
            <?php foreach ($errors as $err): ?><div><?= e($err) ?></div><?php endforeach; ?>
        </div>
    <?php endif; ?>

    <h3 style="margin-top:22px;">New Message</h3>
    <form method="post">
        <input type="hidden" name="csrf" value="<?= csrf_token() ?>">
        <textarea name="message" rows="4" placeholder="Type your message..." maxlength="1000"></textarea>
        <div class="btn-row">
            <button type="submit" class="btn">Send</button>
            <a href="message.php" class="btn grey">Back</a>
        </div>
    </form>
</div>

<?php require 'includes/footer.php'; ?>