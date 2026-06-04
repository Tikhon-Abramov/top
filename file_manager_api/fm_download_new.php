<?php
session_start();
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../k.phar';

function fail($message, $status = 400) {
    http_response_code($status);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode(array('status' => 'error', 'message' => $message), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}

if (empty($_SESSION['user_id'])) {
    fail('Сессия не найдена.', 401);
}

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if (!$id) {
    fail('ID файла не указан.');
}

$user = $db->getRow('SELECT `id`, `isAdmin`, `region` FROM `users` WHERE `id` = ?i LIMIT 1', (int)$_SESSION['user_id']);
$file = $db->getRow('SELECT f.*, m.`region`, p.`quartal`, p.`year` FROM `new_files` f LEFT JOIN `new_meta` m ON m.`inn` = f.`inn` AND m.`period` = f.`period` LEFT JOIN `periods` p ON p.`id` = f.`period` WHERE f.`id` = ?i LIMIT 1', $id);
if (!$file || !$user) {
    fail('Файл не найден.', 404);
}
if ((int)$user['isAdmin'] !== 1 && (int)$file['region'] !== (int)$user['region']) {
    fail('Нет доступа.', 403);
}

$folder = $file['quartal'] ? ($file['quartal'] . '-' . $file['year']) : ('period-' . (int)$file['period']);
$path = __DIR__ . '/../uploads/' . $folder . '/' . (int)$file['region'] . '/' . $file['new_filename'];
if (!is_file($path)) {
    fail('Файл отсутствует на сервере.', 404);
}

header('Content-Type: application/pdf');
header('Content-Disposition: attachment; filename="' . rawurlencode($file['original_filename']) . '"');
header('Content-Length: ' . filesize($path));
readfile($path);
exit;
