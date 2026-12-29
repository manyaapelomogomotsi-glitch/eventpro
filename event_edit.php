<?php
require_once 'includes/db.php';
require_once 'includes/functions.php';
require_login();

$me = current_user($pdo);
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// load the event
$stmt = $pdo->prepare("SELECT * FROM events WHERE id = ? LIMIT 1");
$stmt->execute([$id]);
$event = $stmt->fetch();

if (!$event) {
    set_flash('error', 'Event not found.');
    header("Location: index.php");
    exit;
}

// ACCESS CONTROL - you can only edit your own events
if ((int)$event['user_id'] !== (int)$me['id']) {
    set_flash('error', 'You are not allowed to edit that event.');
    header("Location: index.php");
    exit;
}

$errors     = [];
$categories = ['Conference', 'Education', 'Social', 'Sports', 'Workshop', 'Music', 'Other'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (!check_csrf($_POST['csrf'] ?? '')) {
        $errors[] = "Invalid form submission.";
    }

    $title       = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $event_date  = trim($_POST['event_date'] ?? '');
    $location    = trim($_POST['location'] ?? '');
    $category    = trim($_POST['category'] ?? '');

    if ($title === '')            $errors[] = "Event name is required.";
    if ($event_date === '')       $errors[] = "Event date is required.";
    if ($event_date !== '' && strtotime($event_date) === false) {
        $errors[] = "Event date is not valid.";
    }
    if ($location === '')         $errors[] = "Location is required.";
    if (!in_array($category, $categories, true)) $errors[] = "Invalid category.";

    if (empty($errors)) {
        $stmt = $pdo->prepare(
            "UPDATE events
             SET title = ?, description = ?, event_date = ?, location = ?, category = ?
             WHERE id = ? AND user_id = ?"
        );
        $stmt->execute([
            $title, $description,
            date('Y-m-d H:i:s', strtotime($event_date)),
            $location, $category,
            $id, $me['id']
        ]);

        set_flash('success', 'Event updated.');
        header("Location: index.php");
        exit;
    }

    // keep the values the user typed if there was an error
    $event = array_merge($event, [
        'title' => $title, 'description' => $description,
        'event_date' => $event_date, 'location' => $location,
        'category' => $category,
    ]);
}

$eventDateTimestamp = strtotime($event['event_date']);
$page_title = "Edit Event";
require 'includes/header.php';
?>

<div class="card narrow">
    <h2>Edit Event</h2>

    <?php if ($errors): ?>
        <div class="alert alert-error">
            <?php foreach ($errors as $err): ?><div><?= e($err) ?></div><?php endforeach; ?>
        </div>
    <?php endif; ?>

    <form method="post" id="eventForm" novalidate>
        <input type="hidden" name="csrf" value="<?= csrf_token() ?>">

        <label>Event Name *</label>
        <input type="text" name="title" id="title" value="<?= e($event['title']) ?>" maxlength="150">

        <label>Description</label>
        <textarea name="description" id="description" rows="5"><?= e($event['description']) ?></textarea>

        <label>Date *</label>
        <input type="datetime-local" name="event_date" id="event_date"
               value="<?= e($eventDateTimestamp === false ? '' : date('Y-m-d\TH:i', $eventDateTimestamp)) ?>">

        <label>Location *</label>
        <input type="text" name="location" id="location" value="<?= e($event['location']) ?>">

        <label>Category *</label>
        <select name="category" id="category">
            <?php foreach ($categories as $c): ?>
                <option value="<?= e($c) ?>" <?= $event['category'] === $c ? 'selected' : '' ?>>
                    <?= e($c) ?>
                </option>
            <?php endforeach; ?>
        </select>

        <div class="btn-row">
            <button type="submit" class="btn">Save Changes</button>
            <a href="index.php" class="btn grey">Cancel</a>
        </div>
    </form>
</div>

<?php require 'includes/footer.php'; ?>