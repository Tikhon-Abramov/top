<?php
session_start();
require_once '../config.php';
require_once '../k.phar';
require_once('../SimpleXLSXGen.php');

ini_set('display_errors', 1);
error_reporting(E_ALL & ~E_DEPRECATED);



use Shuchkin\SimpleXLSXGen;

    $user = $_GET['user'] ?? null;


    if (!empty($user)) {
        $userdata = $db->getRow("SELECT isAdmin from users where `key`=?s", $user);
        if ($userdata['isAdmin'] == 1) {
            $data = $db->getRow("SELECT
                value
            FROM
                news    ");

            if (is_empty($data)) {
                jsonResponse(false, "Нет данных.");
            }
            jsonResponse(true, "", $data);
        } else {
            exit();
        }
    } else {
        jsonResponse(false, "Не найден пользователь.");
    }
