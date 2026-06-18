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
$inn = isset($_POST['inn']) ? preg_replace('/\D+/', '', $_POST['inn']) : '';
$period = isset($_POST['period']) ? (int)$_POST['period'] : (int)$db->getOne('SELECT `id` FROM `periods` WHERE `is_active` = 1 LIMIT 1');

if (!$inn || !$period || !$user || empty($_FILES['file'])) {
    respond(array('status' => 'error', 'message' => 'Некорректные параметры или сессия не найдена.'), 400);
}
if (empty($user['region'])) {
    respond(array('status' => 'error', 'message' => 'У пользователя не указан регион.'), 403);
}

$meta = $db->getRow('SELECT `region` FROM `new_meta` WHERE `inn` = ?s AND `period` = ?i LIMIT 1', $inn, $period);
if (!$meta) {
    respond(array('status' => 'error', 'message' => 'Сначала сохраните новую запись.'), 404);
}
if (!same_region($meta['region'], $user['region'])) {
    respond(array('status' => 'error', 'message' => 'Нет доступа.'), 403);
}

$file = $_FILES['file'];
if (!empty($file['error'])) {
    respond(array('status' => 'error', 'message' => 'Ошибка загрузки файла. Код: ' . (int)$file['error']), 400);
}
if ((int)$file['size'] > 10 * 1024 * 1024) {
    respond(array('status' => 'error', 'message' => 'Файл больше 10 МБ.'), 400);
}

$originalName = basename($file['name']);
if (strtolower(pathinfo($originalName, PATHINFO_EXTENSION)) !== 'pdf') {
    respond(array('status' => 'error', 'message' => 'Можно загрузить только PDF.'), 400);
}

$periodRow = $db->getRow('SELECT `quartal`, `year` FROM `periods` WHERE `id` = ?i LIMIT 1', $period);
$folder = $periodRow ? ($periodRow['quartal'] . '-' . $periodRow['year']) : ('period-' . $period);
$dir = __DIR__ . '/../uploads/' . $folder . '/' . (string)$meta['region'];
if (!is_dir($dir) && !mkdir($dir, 0775, true)) {
    respond(array('status' => 'error', 'message' => 'Не удалось создать папку загрузки.'), 500);
}

$newName = 'new_' . $inn . '_' . date('YmdHis') . '_' . bin2hex(random_bytes(4)) . '.pdf';
if (!move_uploaded_file($file['tmp_name'], $dir . '/' . $newName)) {
    respond(array('status' => 'error', 'message' => 'Не удалось сохранить файл.'), 500);
}

$db->query('INSERT INTO `new_files` (`uploaded_at`, `original_filename`, `new_filename`, `inn`, `period`) VALUES (NOW(), ?s, ?s, ?s, ?i)', $originalName, $newName, $inn, $period);
respond(array('status' => 'success', 'success' => true, 'message' => 'Файл загружен.'));
