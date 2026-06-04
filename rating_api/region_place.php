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

        $data = $db->getAll("SELECT 
            place 
        FROM 
            rating 
        WHERE
            region_code = ?s
        AND
            date = ?s", $regionUser, $date);
        if (is_empty($data)) {
            jsonResponse(false, "Нет данных.");
        }
        jsonResponse(true, "", $data);
    }