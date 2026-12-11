<?php
// Connect to MySQL using PDO.
session_start();

$host = 'localhost';
$db   = 'news_basic';
$user = 'root';     // change if needed
$pass = '';         // change if needed

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8mb4", $user, $pass, [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,  // show errors as exceptions
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,        // rows as arrays
    ]);
} catch (PDOException $e) {
    die('Database connection failed.');
}

// Escape text before printing it (stops HTML/JS injection).
function e($text) {
    return htmlspecialchars($text ?? '', ENT_QUOTES, 'UTF-8');
}

// Is someone logged in?
function is_logged_in() {
    return !empty($_SESSION['user_id']);
}

// Put at the top of pages that need login.
function require_login() {
    if (!is_logged_in()) {
        header('Location: login.php');
        exit;
    }
}

// Check and save an uploaded image. Returns the new file name, or null.
// Problems are added to the $errors array.
function save_image($file, &$errors) {
    if ($file['error'] === UPLOAD_ERR_NO_FILE) {
        return null;                                   // no file chosen, that is fine
    }
    if ($file['error'] !== UPLOAD_ERR_OK) {
        $errors[] = 'Image upload failed.';
        return null;
    }
    $allowed = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/gif' => 'gif'];
    $type = mime_content_type($file['tmp_name']);      // real file type
    if (!isset($allowed[$type])) {
        $errors[] = 'Only JPG, PNG or GIF images are allowed.';
    }
    if ($file['size'] > 2 * 1024 * 1024) {
        $errors[] = 'Image must be 2 MB or smaller.';
    }
    if ($errors) {
        return null;
    }
    $name = uniqid('img_', true) . '.' . $allowed[$type];   // unique file name
    if (!move_uploaded_file($file['tmp_name'], __DIR__ . '/../uploads/' . $name)) {
        $errors[] = 'Could not save the image.';
        return null;
    }
    return $name;
}
