<?php
// TOP_ADD_RECORD_API_FIXED_V2: конфликтующее объявление jsonResponse удалено.

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once '../config.php';
require_once '../k.phar';

ini_set('display_errors', 0);
error_reporting(E_ALL & ~E_DEPRECATED);

function topAddRecordJsonResponse($success, $message = '', $data = []) {
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode([
        'success' => $success,
        'message' => $message,
        'data' => $data
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

function topAddRecordCleanString($value) {
    return trim((string)($value ?? ''));
}

function topAddRecordGetUserAndRegion($db, $userKey, $regionFromRequest = null) {
    $userdata = $db->getRow("SELECT id, username, isAdmin, region FROM users WHERE `key`=?s", $userKey);

    if (empty($userdata)) {
        topAddRecordJsonResponse(false, 'Не найден пользователь.');
    }

    if ((int)$userdata['isAdmin'] !== 1) {
        $region = $userdata['region'];
    } else {
        $region = topAddRecordCleanString($regionFromRequest);
        if ($region === '' || $region === 'Выбор региона' || $region === 'null') {
            $region = $userdata['region'] ?? '';
        }
    }

    if ($region === '' || $region === null) {
        topAddRecordJsonResponse(false, 'Не удалось определить регион. Выберите регион в фильтре перед добавлением записи.');
    }

    return [$userdata, $region];
}

function topAddRecordGetAllowedSaldoDates($db, $period) {
    $periodData = $db->getRow("SELECT quartal_start, quartal_end FROM periods WHERE id = ?s", $period);

    if (empty($periodData) || empty($periodData['quartal_start']) || empty($periodData['quartal_end'])) {
        return [];
    }

    try {
        $start = new DateTime($periodData['quartal_start']);
        $end = new DateTime($periodData['quartal_end']);
    } catch (Exception $e) {
        return [];
    }

    $dates = [];
    $monthCursor = new DateTime($start->format('Y-m-01'));
    $lastMonth = new DateTime($end->format('Y-m-01'));

    while ($monthCursor <= $lastMonth) {
        foreach ([1, 26] as $day) {
            $date = DateTime::createFromFormat('Y-m-d', $monthCursor->format('Y-m-') . str_pad((string)$day, 2, '0', STR_PAD_LEFT));

            if ($date && $date >= $start && $date <= $end) {
                $dates[$date->format('Y-m-d')] = $date->format('Y-m-d');
            }
        }

        $monthCursor->modify('+1 month');
    }

    // Дополнительная выгрузка в конце года для IV квартала.
    if ($end->format('m-d') === '12-31') {
        $dates[$end->format('Y-m-d')] = $end->format('Y-m-d');
    }

    rsort($dates);
    return array_values($dates);
}

$user = $_GET['user'] ?? '';
$period = $_GET['period'] ?? '';
$region = $_GET['region'] ?? null;

if ($user === '') {
    topAddRecordJsonResponse(false, 'Нет ключа.');
}

if ($period === '' || $period === 'null' || $period === 'Выбор квартала') {
    topAddRecordJsonResponse(false, 'Выберите квартал.');
}

topAddRecordGetUserAndRegion($db, $user, $region);

$dates = topAddRecordGetAllowedSaldoDates($db, $period);

if (empty($dates)) {
    topAddRecordJsonResponse(false, 'Для выбранного квартала не найдены даты начала и окончания.');
}

topAddRecordJsonResponse(true, '', $dates);
