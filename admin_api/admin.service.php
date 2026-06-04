<?php
session_start();
require_once '../config.php';
require_once '../k.phar';
require_once('../SimpleXLSXGen.php');

ini_set('display_errors', 1);
error_reporting(E_ALL & ~E_DEPRECATED);



use Shuchkin\SimpleXLSXGen;

    $user = $_GET['user'] ?? null;
    $value = $_GET['value'] ?? null;


    if (!empty($user)) {
        $userdata = $db->getRow("SELECT isAdmin from users where `key`=?s", $user);
        if ($userdata['isAdmin'] == 1) {
            if($value == 1) {
                $db->query("UPDATE settings SET value = 0");
                echo json_encode(['success' => true, 'value' => 0]);   
            } else {
                $db->query("UPDATE settings SET value = 1");
                echo json_encode(['success' => true, 'value' => 1]);        
            }
        } else {
            jsonResponse(false, "Не администратор!");
        }
    } else {
        jsonResponse(false, "Не найден пользователь.");
    }
