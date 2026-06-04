<?php
session_start();
require_once '../config.php';
require_once '../k.phar';
require_once('../SimpleXLSXGen.php');

ini_set('display_errors', 1);
error_reporting(E_ALL & ~E_DEPRECATED);

 

use Shuchkin\SimpleXLSXGen;

    $user = $_GET['user'] ?? null; 
    $inn = $_GET['inn'] === "null" ? null : $_GET['inn'];
    $date = $_GET['date'] === "null" ? null : $_GET['date'];

    if (is_empty($user)) {
        jsonResponse(false, 'Нет ключа.');
    }
    if (is_empty($inn)) {
        jsonResponse(false, 'Нет OKTMO.');
    }

    $userdata = $db->getRow("SELECT id,username,isAdmin,region from users where `key`=?s", $user);
    if (!is_empty($userdata)) {

        $data = $db->getRow("SELECT 
                                *
                            FROM `mo_organisations` 
                            WHERE `inn`=?s AND `debt_date` = ?s", $inn, $date);
        $data['employees'] = $db->getRow("SELECT
                                            count(*) as counter,
                                            sum(`emp_saldo`) as saldo 
                                        FROM `mo_employees` 
                                        WHERE 
                                            emp_saldo_date = ?s
                                        AND 
                                            `org_inn` = ?s", $date, $inn);

        if (is_empty($data)) {
            jsonResponse(false, "Нет данных.");
        }
        jsonResponse(true, "", $data);
    } else {
        jsonResponse(false, "Не найден пользователь.");
    }