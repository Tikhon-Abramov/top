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
        exit(json_encode(['success' => false, 'message' => 'Нет ключа.']));
    }

    $userdata = $db->getRow("SELECT id,username,isAdmin,region from users where `key`=?s", $user);
    if (!is_empty($userdata)) {
        if ($userdata['isAdmin'] == 1) {
            $regions = $db->getAll("SELECT DISTINCT region FROM mo_organisations order by region ASC");
            exit(json_encode(['success' => true, 'data' => $regions]));
        } else {
            exit(json_encode(['success' => false, 'message' => 'Нет возможности выбрать регион.']));
        }
    } else {
        exit(json_encode(['success' => false, 'message' => "Не найден пользователь."]));
    }