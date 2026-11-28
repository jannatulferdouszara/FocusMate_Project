<?php
session_start();
define('DATA_DIR', __DIR__ . '/data');
define('USERS_FILE', DATA_DIR . '/users.json');
define('TASKS_FILE', DATA_DIR . '/tasks.json');

function read_json($file) {
    if (!file_exists($file)) return [];
    $content = file_get_contents($file);
    $data = json_decode($content, true);
    return is_array($data) ? $data : [];
}
function write_json($file, $data) {
    // LOCK_EX helps prevent two writes at the same moment.
    return file_put_contents($file, json_encode($data, JSON_PRETTY_PRINT), LOCK_EX) !== false;
}
function e($value) { return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8'); }
function require_login() {
    if (empty($_SESSION['user_id'])) { header('Location: login.php'); exit; }
}
function current_user() {
    $users = read_json(USERS_FILE);
    foreach ($users as $user) if (($user['id'] ?? '') == ($_SESSION['user_id'] ?? '')) return $user;
    return null;
}
