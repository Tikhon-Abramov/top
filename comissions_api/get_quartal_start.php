<?php
session_start();
require_once '../config.php';
require_once '../k.phar';
require_once('../SimpleXLSXGen.php');

ini_set('display_errors', 1);
error_reporting(E_ALL & ~E_DEPRECATED);



use Shuchkin\SimpleXLSXGen;

    $user = $_GET['user'] ?? null;

    $period = $_GET['period'] === "period" ? null : $_GET['period'];

    if (empty($user)) {
        jsonResponse(false, 'Нет ключа.');
    }

    $userdata = $db->getRow("SELECT id,username,isAdmin,region from users where `key`=?s", $user);
    if (!empty($userdata)) {

        if (empty($period)) {
            $data = $db->getRow("SELECT
                        quartal_start,
                        quartal_end
                    FROM
                        periods
                    WHERE 
                        is_active = 1");
        } else {
            $data = $db->getRow("SELECT
                        quartal_start,
                        quartal_end
                    FROM
                        periods
                    WHERE 
                        id = ?s", $period);
        }

        if (is_empty($data)) {
            jsonResponse(false, "Нет данных.");
        }
        jsonResponse(true, "", $data);
    }