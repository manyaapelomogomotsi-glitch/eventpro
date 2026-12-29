<?php
require_once 'includes/db.php';
require_once 'includes/functions.php';

header('Content-Type: application/json');

// must be logged in to use the API too
if (!is_logged_in()) {
    http_response_code(403);
    echo json_encode(['error' => 'Not allowed']);
    exit;
}

$q = trim($_GET['q'] ?? '');

if ($q === '' || mb_strlen($q) < 2) {
    echo json_encode(['users' => [], 'events' => []]);
    exit;
}

$like = '%' . $q . '%';

$stmt = $pdo->prepare(
    "SELECT id, full_name, email FROM users
     WHERE full_name LIKE ? OR email LIKE ?
     ORDER BY full_name ASC LIMIT 5"
);
$stmt->execute([$like, $like]);
$users = $stmt->fetchAll();

$stmt = $pdo->prepare(
    "SELECT id, title, location, event_date FROM events
     WHERE title LIKE ? OR location LIKE ? OR category LIKE ?
     ORDER BY event_date ASC LIMIT 5"
);
$stmt->execute([$like, $like, $like]);
$events = $stmt->fetchAll();

foreach ($events as &$ev) {
    $ev['event_date'] = date('d M Y H:i', strtotime($ev['event_date']));
}
unset($ev);

echo json_encode(['users' => $users, 'events' => $events], JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT);