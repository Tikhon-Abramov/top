<?php
session_start();
require_once '../config.php';
require_once '../k.phar';
require_once('../SimpleXLSXGen.php');

ini_set('display_errors', 1);
error_reporting(E_ALL & ~E_DEPRECATED);



use Shuchkin\SimpleXLSXGen;

    $user = $_GET['user'] ?? null;

    $region = $_GET['region'] === "null" ? null : $_GET['region'];
    $date = $_GET['date'] === "null" ? null : $_GET['date'];

    if (empty($user)) {
        jsonResponse(false, 'Нет ключа.');
    }

    $userdata = $db->getRow("SELECT id,username,isAdmin,region from users where `key`=?s", $user);
    if (!empty($userdata)) {

        if (empty($region)) {
            $regionUser = $db->getOne("Select region from users where `key`= ?s", $user);
        } else {
            $regionUser = $region;
        }

        $data = $db->getAll("SELECT
                count(ro.oktmo) as mocnt,
                stat.total_org orgscnt,
                stat.total_debt debtsum,
                stat.bo_org bocnt,
                stat.bo_debt bosum
            FROM 
                rating_oktmo as ro
            LEFT JOIN (SELECT total_org, total_debt, bo_org, bo_debt, region FROM rating_stat as stat WHERE stat.region = ?s AND stat.date = ?s) as stat ON stat.region = ro.region
            WHERE
                ro.region = ?s
            AND
                ro.date = ?s", $regionUser, $date, $regionUser, $date);
        if (is_empty($data)) {
            jsonResponse(false, "Нет данных.");
        }
        jsonResponse(true, "", $data);
    } else {
        jsonResponse(false, "Не найден пользователь.");
    };