<?php
session_start();
require_once '../config.php';
require_once '../k.phar';
require_once('../SimpleXLSXGen.php');

ini_set('display_errors', 1);
error_reporting(E_ALL & ~E_DEPRECATED);



use Shuchkin\SimpleXLSXGen;
$user = $_GET['user'] ?? null;

$regionRaw = $_GET['region'] ?? null;
$dateRaw = $_GET['date'] ?? null;

$region = ($regionRaw === "null" || $regionRaw === "undefined" || $regionRaw === "") ? null : $regionRaw;
$date = ($dateRaw === "null" || $dateRaw === "undefined" || $dateRaw === "") ? null : $dateRaw;

$year = !empty($date) ? explode("-", $date)[0] : null;

if (empty($user)) {
    jsonResponse(false, 'Нет ключа.');
}

if (empty($date)) {
    jsonResponse(false, 'Не указана дата.');
}

    $userdata = $db->getRow("SELECT id,username,isAdmin,region from users where `key`=?s", $user);
    if (!empty($userdata)) {

        if (empty($region)) {
            $regionUser = $db->getOne("Select region from users where `key`= ?s", $user);
        } else {
            $regionUser = $region;
        }
        // Проверяем длину строки $regionUser
        //if (strlen($regionUser) == 4) {
            // Отрезаем два последних символа
        //    $regionUser = substr($regionUser, 0, -2);
        //}

        $isOktmoStat = $db->getRow("SELECT id from mo_oktmo WHERE date = ?s AND region = ?s", $date, $regionUser);

        // if (empty($isOktmoStat)) {
            $data = $db->getAll("SELECT 
    mo_orgs.oktm,
    o.name,
    COUNT(mo_orgs.inn) AS moorgcnt,
    SUM(mo_orgs.avr_headcnt) AS moempcntall,
    SUM(mo_orgs.cnt_debt_emp) AS moempdebtall,
    SUM(mo_orgs.cnt_debt_emp) / SUM(mo_orgs.avr_headcnt) AS percentdebt,
    SUM(mo_orgs.sum_debt_emp) AS moempsaldoall
FROM
(
    SELECT
        mo.inn,
        ANY_VALUE(mo.oktmo_tl) AS oktm,
        ANY_VALUE(mo.avr_headcnt) AS avr_headcnt,
        ANY_VALUE(mo.cnt_debt_emp) AS cnt_debt_emp,
        ANY_VALUE(mo.sum_debt_emp) AS sum_debt_emp
    FROM mo_organisations mo
    WHERE
        mo.region = ?s
        AND mo.debt_date = ?s
    GROUP BY
        mo.inn
) AS mo_orgs
LEFT JOIN (SELECT * FROM oktmo WHERE period = 8) AS o
    ON mo_orgs.oktm = o.code
GROUP BY
    mo_orgs.oktm, o.name", $regionUser, $date);
        // } else {
        //     $data = $db->getAll("SELECT 
        //     mo_stat.oktmo as oktm,
        //     o.name,
        //     mo_stat.org_count as moorgcnt,
        //     mo_stat.emp_count as moempcntall,
        //     mo_stat.dolg_count as moempdebtall,
        //     mo_stat.dolg_count / mo_stat.emp_count as percentdebt,
        //     mo_stat.saldo as moempsaldoall
        //     from
        //     mo_oktmo AS mo_stat
        //     left join (SELECT * FROM oktmo WHERE period = 3) as o on
        //     mo_stat.oktmo = o.code
        //     WHERE
        //         mo_stat.region = ?s
        //     AND 
        //         mo_stat.date = ?s
        //     ", $regionUser, $date);
        // }

       
        if (is_empty($data)) {
            jsonResponse(false, "Нет данных.");
        }
        jsonResponse(true, "", $data);
    } else {
        jsonResponse(false, "Не найден пользователь.");
    }