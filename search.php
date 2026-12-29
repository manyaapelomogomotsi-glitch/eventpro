<?php
require_once 'includes/db.php';
require_once 'includes/functions.php';
require_login();

$me = current_user($pdo);
$q  = trim($_GET['q'] ?? '');

$users  = [];
$events = [];

if ($q !== '') {
    $like = '%' . $q . '%';

    // search users by name or email
    $stmt = $pdo->prepare(
        "SELECT id, full_name, email, profile_picture
         FROM users
         WHERE full_name LIKE ? OR email LIKE ?
         ORDER BY full_name ASC
         LIMIT 20"
    );
    $stmt->execute([$like, $like]);
    $users = $stmt->fetchAll();

    // search events by title, location or category
    $stmt = $pdo->prepare(
        "SELECT e.*, u.full_name
         FROM events e
         JOIN users u ON u.id = e.user_id
         WHERE e.title LIKE ? OR e.location LIKE ? OR e.category LIKE ?
         ORDER BY e.event_date ASC
         LIMIT 20"
    );
    $stmt->execute([$like, $like, $like]);
    $events = $stmt->fetchAll();
}

$page_title = "Search";
require 'includes/header.php';
?>

<div class="card">
    <h2>Search</h2>

    <form method="get" class="search-bar">
        <input type="text" name="q" id="liveSearch" value="<?= e($q) ?>"
               placeholder="Search users or events" autocomplete="off">
        <button type="submit" class="btn">Search</button>
    </form>
    <p class="muted small">Search by user name/email or event name/location/category.</p>

    <!-- live search results get printed in here by JavaScript -->
    <div id="liveResults"></div>
</div>

<!-- normal (non JavaScript) results -->
<div class="grid-2" id="normalResults">

    <div class="card">
        <h3>Users</h3>
        <?php if ($q === ''): ?>
            <p class="muted">Type something above to search.</p>
        <?php elseif (!$users): ?>
            <p class="muted">No users found.</p>
        <?php else: ?>
            <?php foreach ($users as $u): ?>
                <div class="result-row">
                    <img class="avatar-sm" src="<?= e(profile_picture_path($u['profile_picture'])) ?>" alt="">
                    <div>
                        <a href="user_profile.php?id=<?= (int)$u['id'] ?>"><?= e($u['full_name']) ?></a>
                        <div class="muted small"><?= e($u['email']) ?></div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>

    <div class="card">
        <h3>Events</h3>
        <?php if ($q === ''): ?>
            <p class="muted">Type something above to search.</p>
        <?php elseif (!$events): ?>
            <p class="muted">No events found.</p>
        <?php else: ?>
            <?php foreach ($events as $ev): ?>
                <div class="mini-event">
                    <strong><?= e($ev['title']) ?></strong>
                    <div class="muted small">
                        <?= e(date('d M Y H:i', strtotime($ev['event_date']))) ?> &bull;
                        <?= e($ev['location']) ?> &bull; <?= e($ev['category']) ?>
                    </div>
                    <div class="small">Host: <?= e($ev['full_name']) ?></div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>

</div>

<?php require 'includes/footer.php'; ?>