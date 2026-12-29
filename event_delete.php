<?php
require_once 'includes/db.php';
require_once 'includes/functions.php';
require_login();

$me = current_user($pdo);

// only accept POST requests, never GET, so a link cannot delete an event
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: index.php");
    exit;
}

if (!check_csrf($_POST['csrf'] ?? '')) {
    set_flash('error', 'Invalid request.');
    header("Location: index.php");
    exit;
}

$id = isset($_POST['id']) ? (int)$_POST['id'] : 0;

// the WHERE clause also contains user_id so a user can only delete their own events
$stmt = $pdo->prepare("DELETE FROM events WHERE id = ? AND user_id = ?");
$stmt->execute([$id, $me['id']]);

if ($stmt->rowCount() > 0) {
    set_flash('success', 'Event deleted.');
} else {
    set_flash('error', 'Event not found or you are not allowed to delete it.');
}

header("Location: index.php");
exit;