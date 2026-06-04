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
    $period = $_GET['period'] ?? null;

    // Validate the input
    if (empty($user)) {
        jsonResponse(false, 'Нет ключа.');
    }
    if (empty($inn)) {
        jsonResponse(false, 'Не передан ИНН.');
    }

    $userdata = $db->getRow("SELECT id,username,isAdmin,region FROM users WHERE `key`=?s", $user);

    if (empty($userdata)) {
        jsonResponse(false, "Не найден пользователь.");
    }

    // Query for the region regardless of the user type
    $region = $db->getOne("SELECT region FROM `meta` WHERE inn=?s AND period = ?s", $inn, $period);

    if ($userdata['isAdmin'] == 1 || $region == $userdata['region']) {

        $fileCount = $db->getAll("SELECT count(file_id) as file_count from 
            (SELECT distinct
                t.inn, 
                CASE WHEN f.inn IS NOT NULL THEN 1 ELSE 0 END AS file_exists,
                f.id AS file_id,
                f.uploaded_at 
            FROM 
                ( SELECT inn, saldo, knsum, sum_date, ROW_NUMBER() OVER ( PARTITION BY inn ORDER BY sum_date DESC ) AS row_num FROM `saldo` ) AS t
            LEFT JOIN 
                `files` AS f ON t.inn = f.inn 
            where 
                t.inn = ?s
            AND 
                f.period = ?s) as files_count", $inn, $period);
    } else {
        jsonResponse(false, "Нет доступа.");
    }
    if (empty($fileCount)) {
        jsonResponse(false, "Нет данных.");
    } else {
        jsonResponse(true, "", $fileCount);
    }