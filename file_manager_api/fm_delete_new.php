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
$id = isset($_POST['id']) ? (int)$_POST['id'] : (isset($_GET['id']) ? (int)$_GET['id'] : 0);
if (!$id || !$user) {
    respond(array('status' => 'error', 'message' => 'ID файла не указан или сессия не найдена.'), 401);
}
if (empty($user['region'])) {
    respond(array('status' => 'error', 'message' => 'У пользователя не указан регион.'), 403);
}

$file = $db->getRow('SELECT f.*, m.`region`, p.`quartal`, p.`year` FROM `new_files` f LEFT JOIN `new_meta` m ON m.`inn` = f.`inn` AND m.`period` = f.`period` LEFT JOIN `periods` p ON p.`id` = f.`period` WHERE f.`id` = ?i LIMIT 1', $id);
if (!$file) {
    respond(array('status' => 'error', 'message' => 'Файл не найден.'), 404);
}
if (!same_region($file['region'], $user['region'])) {
    respond(array('status' => 'error', 'message' => 'Нет доступа.'), 403);
}

$folder = $file['quartal'] ? ($file['quartal'] . '-' . $file['year']) : ('period-' . (int)$file['period']);
$path = __DIR__ . '/../uploads/' . $folder . '/' . (string)$file['region'] . '/' . $file['new_filename'];
if (is_file($path)) {
    unlink($path);
}
$db->query('DELETE FROM `new_files` WHERE `id` = ?i', $id);
respond(array('status' => 'success', 'success' => true, 'message' => 'Файл удалён.'));
