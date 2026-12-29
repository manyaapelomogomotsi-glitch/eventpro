<?php 
// shared helper functions used by every page


//start the session once
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

//Escape output before printing it
function e($text) {
    return htmlspecialchars($text ?? '', ENT_QUOTES, 'UTF-8');
}

// if someeone logged in
function is_logged_in() {
    return isset($_SESSION['user_id']);
}

//block a page if the user is not logged in
function require_login() {
    if (!is_logged_in()) {
        header('Location: login.php');
        exit;
    }
} 

//CSRF token helpers
function csrf_token() {
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

function check_csrf($token) {
    return isset($_SESSION['csrf']) && is_string($token) && hash_equals($_SESSION['csrf'], $token);
}

//small set message system 
function set_flash($type, $msg) {
    $_SESSION['flash'] = ['type' => $type, 'msg' => $msg];
}

function get_flash() {
    if (isset($_SESSION['flash'])) {
        $f = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $f;
    }
    return
     null;
}

//get the logged in user data from the database
function current_user($pdo) {
    if (!is_logged_in()) {
        return null;
    }
    $stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
    $stmt->execute([$_SESSION['user_id']]);
    return $stmt->fetch();
} 

//work out the profile picture path 

function profile_picture_path($file) {
    if ($file && file_exists(__DIR__ . '/../uploads/profiles/' . $file)) {
        return 'uploads/profiles/' . rawurlencode($file); 
    }
    return 'https://ui-avatars.com/api/?background=1b2b48&color=e6edf7&name=EventPro';
}

//handle a profile picture upload

function save_profile_picture($file) {
    if (!isset($file) || $file['error'] === UPLOAD_ERR_NO_FILE) {
        return [null, null];
    }

    if ($file['error'] !== UPLOAD_ERR_OK) {
        return [null, "Error uploading file."];
    }

    if ($file['size'] > 2 * 1024 * 1024) {
        return [null, "File size exceeds the limit of 2MB."];
    }

    $allowed = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime = $finfo->file($file['tmp_name']);

    if (!isset($allowed[$mime])) {
        return [null, "Invalid file type. Only JPG, PNG, and WEBP are allowed."];
    }

    $directory = __DIR__ . '/../uploads/profiles';
    if (!is_dir($directory) && !mkdir($directory, 0755, true) && !is_dir($directory)) {
        return [null, "Failed to create the profile picture directory."];
    }

    $newName = 'avatar_' . bin2hex(random_bytes(8)) . '.' . $allowed[$mime];
    $dest = $directory . '/' . $newName;

    if (!move_uploaded_file($file['tmp_name'], $dest)) {
        return [null, "Failed to move uploaded file."];
    }
    return [$newName, null];
    
}