<?php
require_once 'includes/db.php';
require_once 'includes/functions.php';
require_login();

$me = current_user($pdo);
$errors = [];

$title = $description = $location = $category = $event_date = '';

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

    if ($title === '')               $errors[] = "Event name is required.";
    if (mb_strlen($title) > 150)     $errors[] = "Event name is too long.";
    if ($event_date === '')          $errors[] = "Event date is required.";
    if ($location === '')            $errors[] = "Location is required.";
    if (!in_array($category, $categories, true)) $errors[] = "Please choose a valid category.";

    // the date has to be a real date
    if ($event_date !== '' && strtotime($event_date) === false) {
        $errors[] = "Event date is not valid.";
    }

    if (empty($errors)) {
        $stmt = $pdo->prepare(
            "INSERT INTO events (user_id, title, description, event_date, location, category)
             VALUES (?, ?, ?, ?, ?, ?)"
        );
        $stmt->execute([
            $me['id'], $title, $description,
            date('Y-m-d H:i:s', strtotime($event_date)),
            $location, $category
        ]);

        set_flash('success', 'Event created successfully.');
        header("Location: index.php");
        exit;
    }
}

$page_title = "Create Event";
require 'includes/header.php';
?>

<div class="card narrow">
    <h2>Create Event</h2>

    <?php if ($errors): ?>
        <div class="alert alert-error">
            <?php foreach ($errors as $err): ?><div><?= e($err) ?></div><?php endforeach; ?>
        </div>
    <?php endif; ?>

    <form method="post" id="eventForm" novalidate>
        <input type="hidden" name="csrf" value="<?= csrf_token() ?>">

        <label>Event Name *</label>
        <input type="text" name="title" id="title" value="<?= e($title) ?>" maxlength="150">

        <label>Description</label>
        <textarea name="description" id="description" rows="5"><?= e($description) ?></textarea>

        <label>Date *</label>
        <input type="datetime-local" name="event_date" id="event_date"
               value="<?= e($event_date) ?>">

        <label>Location *</label>
        <input type="text" name="location" id="location" value="<?= e($location) ?>" maxlength="150">

        <label>Category *</label>
        <select name="category" id="category">
            <option value="">-- Select --</option>
            <?php foreach ($categories as $c): ?>
                <option value="<?= e($c) ?>" <?= $category === $c ? 'selected' : '' ?>>
                    <?= e($c) ?>
                </option>
            <?php endforeach; ?>
        </select>

        <div class="btn-row">
            <button type="submit" class="btn">Save Event</button>
            <a href="index.php" class="btn grey">Cancel</a>
        </div>
    </form>
</div>

<?php require 'includes/footer.php'; ?>