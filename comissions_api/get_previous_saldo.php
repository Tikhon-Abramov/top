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

    // Validate the input
    if (empty($user)) {
        jsonResponse(false, 'Нет ключа.');
    }
    if (empty($inn)) {
        jsonResponse(false, 'Не передан ИНН.');
    }


    // Query for the user data
    $userdata = $db->getRow("SELECT id,username,isAdmin,region FROM users WHERE `key`=?s", $user);

    if (empty($userdata)) {
        jsonResponse(false, "Не найден пользователь.");
    }
    $period = $_GET['period'] === "null" ? null : $_GET['period'];
 
    // Query for the region regardless of the user type
    $region = $db->getOne("SELECT region FROM `meta` WHERE inn=?s AND period = ?s", $inn, $period);

    if ($userdata['isAdmin'] == 1 || $region == $userdata['region']) {
        $dataRows = $db->getAll("SELECT
                inn,
                saldo,
                knsum,
                sum_date
            FROM 
                `saldo` 
            WHERE 
                inn = ?s
            AND
                period < ?s
            ORDER BY sum_date desc", $inn, $period);
    } else {
        jsonResponse(false, "Нет доступа.");
    }
    if (empty($dataRows)) {
        jsonResponse(false, "Нет данных.");
    } else {
        jsonResponse(true, "", $dataRows);
    }
