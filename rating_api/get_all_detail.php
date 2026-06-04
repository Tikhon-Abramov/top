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
            rd.oktmo,
            ok.name,
            rd.dti_value,
            rd.dti_place,
            rd.debtors_ratio_value,
            rd.debtors_ratio_place,
            rd.budj_ratio_value,
            rd.budj_ratio_place,
            rd.overpaid_ratio_value,
            rd.overpaid_ratio_place,
            rd.overpaid_budj_ratio_value,
            rd.overpaid_budj_ratio_place,
            rd.dynamics_value,
            rd.dynamics_place,     
            rd.budj_dynamics_value,
            rd.budj_dynamics_place,
            rd.debtors_ratio_100_value,
            rd.debtors_ratio_100_place,
            rd.budj_ratio_100_value,
            rd.budj_ratio_100_place,
            rd.comissions_value,
            rd.comissions_place,
            rd.total_place
        FROM 
            rating_oktmo AS rd
        LEFT JOIN (SELECT * FROM oktmo WHERE period = 8) AS ok ON rd.oktmo = ok.code
        WHERE
            region = ?s
        AND
            rd.date = ?s", $regionUser, $date);
        if (is_empty($data)) {
            jsonResponse(false, "Нет данных.");
        }
        jsonResponse(true, "", $data);
    }