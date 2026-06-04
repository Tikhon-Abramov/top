<?php
session_start();
require_once '../config.php';
require_once '../k.phar';
require_once('../SimpleXLSXGen.php');

ini_set('display_errors', 1);
error_reporting(E_ALL & ~E_DEPRECATED);



use Shuchkin\SimpleXLSXGen;

    $user = $_GET['user'] ?? null;
    $oktmo = $_GET['oktmo'] === "null" ? null : $_GET['oktmo'];
    $date = $_GET['date'] === "null" ? null : $_GET['date'];

    if (is_empty($user)) {
        jsonResponse(false, 'Нет ключа.');
    }
    if (is_empty($oktmo)) {
        jsonResponse(false, 'Нет OKTMO.');
    }

    $userdata = $db->getRow("SELECT id,username,isAdmin,region from users where `key`=?s", $user);
    if (!is_empty($userdata)) {

        $data = $db->getAll("SELECT
        org.region,
        org.inn,
        org.address,
        org.name,
        org.empsaldoall,
        org.is_budget,
        org.is_fssp,
        org.empdebtall,
        org.avr_headcnt AS empcntall
    FROM
        (
            SELECT
                ANY_VALUE(mo.region) AS region,
                mo.inn,
                ANY_VALUE(mo.address) AS address,
                ANY_VALUE(mo.name) AS name,
                ANY_VALUE(mo.is_budget) AS is_budget,
                ANY_VALUE(mo.is_fssp) AS is_fssp,
                ANY_VALUE(mo.avr_headcnt) AS avr_headcnt,
                SUM(me.emp_saldo) AS empsaldoall,
                COUNT(me.id) AS empdebtall
            FROM
                (
                    SELECT
                        *
                    FROM
                        mo_organisations
                    WHERE
                        oktmo_tl = ?s
                        AND debt_date = ?s
                ) AS mo
                LEFT JOIN (
                    SELECT *
                    FROM mo_employees
                    WHERE emp_saldo_date = ?s
                ) AS me
                    ON mo.inn = me.org_inn
            GROUP BY
                mo.inn
        ) AS org", $oktmo, $date, $date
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