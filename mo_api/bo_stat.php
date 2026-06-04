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
    $date = $_GET['date'] === "null" ? null : $_GET['date'];
    $year = explode("-", $date)[0];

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
        // Проверяем длину строки $regionUser
        //if (strlen($regionUser) == 4) {
            // Отрезаем два последних символа
        //    $regionUser = substr($regionUser, 0, -2);
        //}

        $data = $db->getAll("SELECT 
        count(mo_orgs.inn) as moorgcnt,
        sum(mo_orgs.avr_headcnt) as moempcntall,
        sum(mo_orgs.cnt_debt_emp) as moempdebtall,
        sum(mo_orgs.sum_debt_emp) as moempsaldoall,
        sum(mo_orgs.cnt_debt_emp) / sum(mo_orgs.avr_headcnt) as percentdebt
        from    
        (
        select
            mo.*
            from
                mo_organisations mo
            left join (SELECT * FROM oktmo WHERE period = 4) as o on
            	mo.oktmo_tl = o.code
            WHERE
                region = ?s
            AND 
            	mo.debt_date = ?s
            AND
            	mo.is_budget = 1
        ) mo_orgs", $regionUser, $date);
        if (is_empty($data)) {
            jsonResponse(false, "Нет данных.");
        }
        jsonResponse(true, "", $data);
    } else {
        jsonResponse(false, "Не найден пользователь.");
    };