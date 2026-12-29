<?php

require_once 'includes/functions.php';

$_SESSION = [];

if (ini_get('session.use_cookies')) {
    $cookie = session_get_cookie_params();
    setcookie(
        session_name(),
        '',
        time() - 42000,
        $cookie['path'],
        $cookie['domain'],
        $cookie['secure'],
        $cookie['httponly']
    );
}

session_destroy();

session_start();
session_regenerate_id(true);
set_flash('success', 'You have been logged out successfully.');

header('Location: login.php');
exit;