<?php
session_start();
ini_set('display_errors', 1);
error_reporting(E_ALL & ~E_DEPRECATED);
require_once('../config.php');
require_once('../k.phar');

    function isValid($value)
    {
        return !empty($value);
    }

    function getUserData($db, $userKey)
    {
        return $db->getRow("SELECT id,username,isAdmin,region FROM users WHERE `key` = ?s", $userKey);
    }

    $userKey = $_GET['apikey'] ?? null;

    if (!isValid($userKey)) {
        jsonResponse(false, 'Нет ключа.');
    }

    $userData = getUserData($db, $userKey);

    if (empty($userData)) {
        jsonResponse(false, "Не найден пользователь.");
    }

    if ($userData['isAdmin'] == 1) {
        if (!is_empty($_GET['ticket'])) {
            try {
                $db->query("UPDATE `tickets` SET `status`='closed',closed_by=?i WHERE id=?i", $userData['id'], $_GET['ticket']);
                jsonResponse(true, "Успешно.");
            } catch (\Throwable $th) {
                //throw $th;
            }
        } else {
            jsonResponse(false, "Не передан ticket.");
        }
    }