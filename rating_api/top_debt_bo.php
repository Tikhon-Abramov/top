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

    $date = $_GET['date'] ?? null;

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

        $data = $db->getAll("SELECT * FROM (SELECT 
                ro.oktmo,
                ro.name,
                ro.debt_sum,
                row_number() over (PARTITION BY ro.region ORDER BY ro.debt_sum desc) as num
            FROM 
                rating_organisations AS ro
            WHERE
                ro.region = ?s
            AND
                ro.date = ?s
            AND
                ro.is_budget = 1
            order by
                ro.debt_sum) as res
            WHERE
                res.num < 6
            order by
                res.num", $regionUser, $date);
        if (is_empty($data)) {
            jsonResponse(false, "Нет данных.");
        }
        jsonResponse(true, "", $data);
    }