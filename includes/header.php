<?php 

require_once __DIR__ . '/functions.php';
$me = is_logged_in() ? current_user($pdo) : null;
$page = basename($_SERVER['PHP_SELF']);
$flash = get_flash();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($page_title) ? e($page_title) : 'EventPro' ?> | EventPro</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <header class="topbar">
        <a class="brand" href="<?= is_logged_in() ? 'index.php' : 'login.php' ?>">EventPro</a>
        <nav>
            <?php if (is_logged_in()): ?>
                <a href="index.php" class="<?= $page == 'index.php' ? 'active' : '' ?>">Dashboard</a>
                <a href="event_create.php" class="<?= $page == 'event_create.php' ? 'active' : '' ?>">Create Event</a>
                <a href="search.php" class="<?= $page == 'search.php' ? 'active' : '' ?>">Search</a>
                <a href="message.php" class="<?= in_array($page, ['message.php', 'conversation.php'], true) ? 'active' : '' ?>">Messages</a>
                <a href="profile.php" class="<?= $page == 'profile.php' ? 'active' : '' ?>"><?= e($me['full_name'] ?? '') ?></a>
                <a href="logout.php" class="btn small danger"> Logout</a>
            <?php else: ?>
                <a href="login.php" class="btn small grey">Login</a>
                <a href="register.php" class="btn small">Register</a>
            <?php endif; ?>
        </nav>
    </header>

    <main class="container">

    <?php if ($flash): ?>
        <div class="alert <?= $flash['type'] === 'error' ? 'alert-error' : 'alert-success' ?>">
            <?= e($flash['msg']) ?>
        </div>
    <?php endif; ?>