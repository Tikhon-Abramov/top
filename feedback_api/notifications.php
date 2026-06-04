<?php
session_start();
require_once '../config.php';
require_once '../k.phar';
require_once('../SimpleXLSXGen.php');

ini_set('display_errors', 1);
error_reporting(E_ALL & ~E_DEPRECATED);



use Shuchkin\SimpleXLSXGen;

    $user = $_GET['user'] ?? null;

    if (empty($user)) {
        jsonResponse(false, 'Нет ключа.');
    }

    $userdata = $db->getRow("SELECT id,username,isAdmin,region from users where `key`=?s", $user);
    if (!empty($userdata)) {

        if ($userdata['isAdmin'] == '0') {
            $data = $db->getRow("SELECT count(id) AS ticketCnt FROM tickets WHERE is_read = 2 AND user_id = ?s", $userdata['id']);
        } else {
            $data = $db->getRow("SELECT count(id) AS ticketCnt FROM tickets WHERE is_read = 1");
        }


        if (empty($data)) {
            jsonResponse(false, "Нет данных.");
        }

        jsonResponse(true, "", $data['ticketCnt']);
    } else {
        jsonResponse(false, "Не найден пользователь.");
    }
