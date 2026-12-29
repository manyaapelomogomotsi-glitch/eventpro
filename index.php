<?php 
require_once 'includes/db.php';
require_once 'includes/functions.php';
require_login();

$me = current_user($pdo);

//my own events 
$stmt = $pdo->prepare("SELECT * FROM events WHERE user_id = ? ORDER BY created_at DESC");
$stmt->execute([$me['id']]);
$myEvents = $stmt->fetchAll();

//upcoming events for everyone
$stmt = $pdo->prepare("SELECT events.*, users.full_name FROM events JOIN users ON events.user_id = users.id WHERE events.event_date >= CURDATE() ORDER BY events.event_date ASC");
$stmt->execute();
$upcomingEvents = $stmt->fetchAll();

$page_title = "Dashboard";
require 'includes/header.php';
?>

<div class="alert alert-success">Welcome back, <?= e($me['full_name']) ?>!</div>

<div class="grid-2">

<!-- Left column: My Events -->
<div class="card">
    <h2>Your dashboard</h2>
    <p class="muted">Manage your events and see upcoming events and messages.</p>

    <div class="btn-row">
        <a href="event_create.php" class="btn">Create New Event</a>
        <a href="search.php" class="btn small grey">Search Events</a>
        <a href="message.php" class="btn small grey">Messages</a>
    </div>

    <h3 style="margin-top: 20px;">My Events</h3>

    <?php if (!$myEvents): ?>
        <p class="muted">You have not created any events yet.</p>
        <?php else: ?>
            <table class="table">
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Event</th>
                        <th>Location</th>
                        <th>Category</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($myEvents as $event): ?>
                        <tr>
                            <td class="nowrap"><?= e(date("M d, Y", strtotime($event['event_date']))) ?></td>
                            <td>
                                <strong><?= e($event['title']) ?></strong><br>
                                <?php if ($event['updated_at'] != $event['created_at']): ?>
                                    <span class="tag">(Update)</span>
                                <?php endif; ?>
                                <div class="muted small"><?= e(mb_strimwidth($event['description'] ?? '', 0, 50, "...")) ?></div>
                            </td>
                            <td><?= e($event['location']) ?></td>
                            <td><?= e($event['category']) ?></td>
                            <td class="nowrap">
                                <a class="btn small grey" href="event_edit.php?id=<?= (int)$event['id'] ?>">Edit</a>

                                <!-- Delete form -->
                                <form method="post" action="event_delete.php" style="display:inline;" class="inline-form" onsubmit="return confirm('Are you sure you want to delete this event?');">
                                    <input type="hidden" name="csrf" value="<?= csrf_token() ?>">
                                    <input type="hidden" name="id" value="<?= (int)$event['id'] ?>">
                                    <button type="submit" class="btn small red">Delete</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
    <?php endif; ?>
</div>

<!-- RIGHT COLUMN -->
    <div>
        <div class="card">
            <h2>Security Checklist</h2>
            <ul class="check-list">
                <li>Prepared statements for SQL injection prevention</li>
                <li>Output escaping to prevent XSS</li>
                <li>CSRF tokens on forms</li>
                <li>Validated image uploads</li>
                <li>Session-protected pages</li>
            </ul>
        </div>

        <div class="card">
            <h2>Upcoming Events</h2>
            <?php if (!$upcomingEvents): ?>
                <p class="muted">There are no upcoming events yet.</p>
            <?php else: ?>
                <?php foreach ($upcomingEvents as $ev): ?>
                    <div class="mini-event">
                        <strong><?= e($ev['title']) ?></strong>
                        <div class="muted small">
                            <?= e(date('d M Y H:i', strtotime($ev['event_date']))) ?> &bull;
                            <?= e($ev['location']) ?> &bull;
                            Host: <?= e($ev['full_name']) ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>

</div>

<?php require 'includes/footer.php'; ?>