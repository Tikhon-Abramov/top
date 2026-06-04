<?php
session_start();
require_once '../config.php';
require_once '../k.phar';
require_once('../SimpleXLSXGen.php');

ini_set('display_errors', 1);
error_reporting(E_ALL & ~E_DEPRECATED);



use Shuchkin\SimpleXLSXGen;

    $user = $_GET['user'] ?? null;
    $inn = $_GET['inn'] ?? null;
    $interactionDate = $_GET['interactionDate'] === "null" ? null : $_GET['interactionDate'];
    $region = $_GET['region'] ?? null;
    $commissonValue = $_GET['commissonValue'] ?? null;
    $commissionResult = $_GET['commissionResult'] ?? null;
    $measures = isset($_GET['measures']) ? (int)$_GET['measures'] : null;
    $administration = isset($_GET['administration']) ? (int)$_GET['administration'] : null;
    $period = isset($_GET['period']) ? $_GET['period'] : null;
    $comment = $_GET['commissionComment'] === "" ? null : $_GET['commissionComment'];



    // Validate the input
    if (empty($user)) {
        jsonResponse(false, 'Нет ключа.');
    }
    if (empty($inn)) {
        jsonResponse(false, 'Не передан ИНН.');
    }



    $userdata = $db->getRow("SELECT id,username,isAdmin,region from users where `key`=?s", $user);
    $npdata = $db->getone("Select region from `meta` where `inn` = ?s AND `period` = ?s", $inn, $period);
    if (!empty($userdata)) {
        if (($userdata['isAdmin'] == 1) or ($userdata['region'] == $npdata)) {
            $currentTimestamp = date('Y-m-d H:i:s');
            $db->query("INSERT INTO `commissions`(`inn`, `com_date`, `com_events`, `action_date`, `comment`) VALUES (?s, ?s, ?s, ?s, ?s)", $inn, $interactionDate, $commissonValue, $currentTimestamp, $comment);
            $db->query("INSERT INTO `events`(`inn`, `events`, `measures`, `administration`, `action_date`) VALUES (?s, ?s, ?s, ?s, ?s)", $inn, $commissionResult, $measures, $administration, $currentTimestamp);
            $db->query("INSERT INTO `actions`(`user_id`, `action`, `inn`) VALUES (?i,'saveChanges',?s)", $userdata['id'], $inn);

            jsonResponse(true, 'Сохранено.');
        } else {
            jsonResponse(false, 'Неверный НП');
        }
    } else {
        jsonResponse(false, 'Не найден пользователь');
    }