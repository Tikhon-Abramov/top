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
            try {
                $db->query("DELETE FROM tickets t WHERE not EXISTS (SELECT * from tickets_messages tm where tm.ticket_id = t.id)");
            } catch (Exception $e){
                echo json_encode(['success' => false, 'value' => 1]); 
            }
            echo json_encode(['success' => true, 'value' => 0]);    
        } else {
            jsonResponse(false, "Не администратор!");
        }
    } else {
        jsonResponse(false, "Не найден пользователь.");
    }
