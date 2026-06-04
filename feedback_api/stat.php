<?php
session_start();
require_once '../config.php';
require_once '../k.phar';
require_once('../SimpleXLSXGen.php');

ini_set('display_errors', 1);
error_reporting(E_ALL & ~E_DEPRECATED);

use Shuchkin\SimpleXLSXGen;

// Параметры из запроса
$user   = $_GET['user'] ?? null;

header('Content-Type: application/json; charset=utf-8');




// Получаем статистику по тикетам
$query = "
    SELECT
        SUM(status='new')    AS newCnt,
        SUM(status='closed') AS closedCnt,
        SUM(status='solved') AS solvedCnt,
        SUM(status='wip')    AS wipCnt
    FROM tickets
";
$data = $db->getRow($query);

// Если данных нет
if (empty($data)) {
    echo json_encode(['success' => false, 'message' => 'no data']);
    exit;
}

// Успешный ответ
echo json_encode([
    'success'   => true,
    'newCnt'    => (int)$data['newCnt'],
    'closedCnt' => (int)$data['closedCnt'],
    'solvedCnt' => (int)$data['solvedCnt'],
    'wipCnt'    => (int)$data['wipCnt']
]);
