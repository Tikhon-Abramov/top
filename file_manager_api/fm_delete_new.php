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

if (empty($_SESSION['user_id'])) {
    respond(array('status' => 'error', 'message' => 'Сессия не найдена.'), 401);
}

$id = isset($_POST['id']) ? (int)$_POST['id'] : (isset($_GET['id']) ? (int)$_GET['id'] : 0);
if (!$id) {
    respond(array('status' => 'error', 'message' => 'ID файла не указан.'), 400);
}

$user = $db->getRow('SELECT `id`, `isAdmin`, `region` FROM `users` WHERE `id` = ?i LIMIT 1', (int)$_SESSION['user_id']);
$file = $db->getRow('SELECT f.*, m.`region`, p.`quartal`, p.`year` FROM `new_files` f LEFT JOIN `new_meta` m ON m.`inn` = f.`inn` AND m.`period` = f.`period` LEFT JOIN `periods` p ON p.`id` = f.`period` WHERE f.`id` = ?i LIMIT 1', $id);
if (!$file || !$user) {
    respond(array('status' => 'error', 'message' => 'Файл не найден.'), 404);
}
if ((int)$user['isAdmin'] !== 1 && (int)$file['region'] !== (int)$user['region']) {
    respond(array('status' => 'error', 'message' => 'Нет доступа.'), 403);
}

$folder = $file['quartal'] ? ($file['quartal'] . '-' . $file['year']) : ('period-' . (int)$file['period']);
$path = __DIR__ . '/../uploads/' . $folder . '/' . (int)$file['region'] . '/' . $file['new_filename'];
if (is_file($path)) {
    unlink($path);
}
$db->query('DELETE FROM `new_files` WHERE `id` = ?i', $id);
respond(array('status' => 'success', 'message' => 'Файл удалён.'));
