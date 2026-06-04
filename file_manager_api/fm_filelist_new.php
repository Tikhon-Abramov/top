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

$user = $db->getRow('SELECT `id`, `isAdmin`, `region` FROM `users` WHERE `id` = ?i LIMIT 1', (int)$_SESSION['user_id']);
$inn = isset($_GET['inn']) ? preg_replace('/\D+/', '', $_GET['inn']) : '';
$period = isset($_GET['period']) ? (int)$_GET['period'] : (int)$db->getOne('SELECT `id` FROM `periods` WHERE `is_active` = 1 LIMIT 1');

if (!$inn || !$period || !$user) {
    respond(array('status' => 'error', 'message' => 'Некорректные параметры.'), 400);
}

$meta = $db->getRow('SELECT `region` FROM `new_meta` WHERE `inn` = ?s AND `period` = ?i LIMIT 1', $inn, $period);
if (!$meta) {
    respond(array('status' => 'error', 'message' => 'Запись не найдена в новой таблице.'), 404);
}
if ((int)$user['isAdmin'] !== 1 && (int)$meta['region'] !== (int)$user['region']) {
    respond(array('status' => 'error', 'message' => 'Нет доступа.'), 403);
}

$files = $db->getAll('SELECT `id`, `uploaded_at`, `original_filename` FROM `new_files` WHERE `inn` = ?s AND `period` = ?i ORDER BY `uploaded_at` DESC, `id` DESC', $inn, $period);
respond(array('status' => 'success', 'files' => $files));
