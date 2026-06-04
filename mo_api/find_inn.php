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
    $region = $_GET['region'] === "null" ? null : $_GET['region'];

    if (is_empty($user)) {
        jsonResponse(false, 'Нет ключа.');
    }
    if (is_empty($inn)) {
        jsonResponse(false, 'Нет ИНН.');
    }
    if (empty($region)) {
        $regionUser = $db->getOne("Select region from users where `key`= ?s", $user);
    } else {
        $regionUser = $region;
    }


    $userdata = $db->getRow("SELECT id,username,isAdmin,region from users where `key`=?s", $user);
    if (!is_empty($userdata)) {

        $data = $db->getAll("SELECT
                region,
                inn,
                address,
                name,
                empsaldoall,
                is_budget,
                is_fssp,
                empdebtall,
                org.avr_headcnt AS empcntall
            FROM
                ( SELECT
                    mo.*,
                    sum(me.emp_saldo) AS empsaldoall,
                    count(me.id) AS empdebtall 
                    FROM
                    (SELECT
                        *
                    FROM
                        mo_organisations
                        WHERE inn = ?s
                        AND 
            	        debt_date = ?s
                        AND region = ?s) AS mo 
                        LEFT JOIN (SELECT * from mo_employees where emp_saldo_date = ?s) me ON mo.inn = me.org_inn
                    GROUP BY
                        mo.inn
                ) AS org", $inn, $date, $regionUser, $date
            );           
		    
        if (is_empty($data)) {
            jsonResponse(false, "Нет данных.");
        }
        foreach ($data as &$row) {
            $row['is_fssp'] = ($row['is_fssp'] == 1) ? '<span class="text-blue-600">Да</span>' : 'Нет';
            $row['is_budget'] = ($row['is_budget'] == 1) ? '<span class="text-orange-400">Да</span>' : 'Нет';
            

        }
            jsonResponse(true, "", $data);
    } else {
        jsonResponse(false, "Не найден пользователь.");
    } 