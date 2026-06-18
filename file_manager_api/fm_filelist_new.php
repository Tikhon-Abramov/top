<?php
session_start();
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../k.phar';
header('Content-Type: application/json; charset=utf-8');

function respond($data, $status = 200) {
    http_response_code($status);
    echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}

function request_value($key, $default = null) {
    if (isset($_POST[$key])) return $_POST[$key];
    if (isset($_GET[$key])) return $_GET[$key];
    return $default;
}

function current_user($db) {
    $user = null;
    if (!empty($_SESSION['user_id'])) {
        $user = $db->getRow('SELECT `id`, `isAdmin`, `region` FROM `users` WHERE `id` = ?i LIMIT 1', (int)$_SESSION['user_id']);
    }
    if (!$user) {
        $key = request_value('user');
        if (!$key && !empty($_SESSION['top-debts']['key'])) $key = $_SESSION['top-debts']['key'];
        if ($key) $user = $db->getRow('SELECT `id`, `isAdmin`, `region` FROM `users` WHERE `key` = ?s LIMIT 1', $key);
    }
    return $user;
}

function same_region($a, $b) {
    return ltrim((string)$a, '0') === ltrim((string)$b, '0');
}

$user = current_user($db);
$inn = isset($_GET['inn']) ? preg_replace('/\D+/', '', $_GET['inn']) : '';
$period = isset($_GET['period']) ? (int)$_GET['period'] : (int)$db->getOne('SELECT `id` FROM `periods` WHERE `is_active` = 1 LIMIT 1');

if (!$inn || !$period || !$user) {
    respond(array('status' => 'error', 'message' => 'Некорректные параметры или сессия не найдена.'), 400);
}
if (empty($user['region'])) {
    respond(array('status' => 'error', 'message' => 'У пользователя не указан регион.'), 403);
}

$meta = $db->getRow('SELECT `region` FROM `new_meta` WHERE `inn` = ?s AND `period` = ?i LIMIT 1', $inn, $period);
if (!$meta) {
    respond(array('status' => 'error', 'message' => 'Запись не найдена в новой таблице.'), 404);
}
if (!same_region($meta['region'], $user['region'])) {
    respond(array('status' => 'error', 'message' => 'Нет доступа.'), 403);
}

$files = $db->getAll('SELECT `id`, `uploaded_at`, `original_filename` FROM `new_files` WHERE `inn` = ?s AND `period` = ?i ORDER BY `uploaded_at` DESC, `id` DESC', $inn, $period);
respond(array('status' => 'success', 'files' => $files, 'data' => $files));
