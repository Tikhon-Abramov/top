<?php
session_start();
require_once '../config.php';
require_once '../k.phar';
require_once('../SimpleXLSXGen.php');

ini_set('display_errors', 1);
error_reporting(E_ALL & ~E_DEPRECATED);



use Shuchkin\SimpleXLSXGen;

    $user = $_GET['user'] ?? null;
    $filter = $_GET['filter'] === "null" ? null : $_GET['filter'];
    $date = $_GET['date'] === "null" ? null : $_GET['date'];
    $region = $_GET['region'] === "null" ? null : $_GET['region'];
    $lastId = $_GET['id'] === "null" ? null : (int)$_GET['id'];

    if (is_empty($user)) {
        jsonResponse(false, 'Нет ключа.');
    }
    if (is_empty($filter)) {
        jsonResponse(false, 'Не выбран параметр фильтра.');
    }
    if (is_empty($lastId)) {
        jsonResponse(false, 'Не задан последний элемент.');
    }       
    if (empty($region)) {
        $regionUser = $db->getOne("Select region from users where `key`= ?s", $user);
    } else {
        $regionUser = $region;
    }

    $userdata = $db->getRow("SELECT id,username,isAdmin,region from users where `key`=?s", $user);
    if (!is_empty($userdata)) {

        if($filter == "all") {
            $data = $db->getAll("SELECT
                org.id as id, 
                region,
                inn,
                address,
                name,
                #okt.name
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
                        WHERE debt_date = ?s
                        AND region = ?s
                        AND id > ?s
                    LIMIT 500
                        ) AS mo 
                        LEFT JOIN (select * from mo_employees where emp_saldo_date = ?s) as me ON mo.inn = me.org_inn
                    GROUP BY
                        mo.inn
                ) AS org", $date, $regionUser, $lastId, $date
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
            if ($filter == "bo") {
                $is_bo = 1;
            } else {
                $is_bo = 0;
            };

            $data = $db->getAll("SELECT
            org.id,
            region,
            inn,
            address,
            name,
            #okt.name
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
                        WHERE debt_date = ?s
                        AND region = ?s
                        AND is_budget = ?s
                     	AND id > ?s
                    LIMIT 500
                        ) AS mo 
                        LEFT JOIN (select * from mo_employees where emp_saldo_date = ?s) as me ON mo.inn = me.org_inn
                    GROUP BY
                        mo.inn
                ) AS org", $date, $regionUser, $is_bo, $lastId, $date
            );           
            if (is_empty($data)) {
                jsonResponse(false, "Нет данных.");
            }
            foreach ($data as &$row) {
                $row['is_fssp'] = ($row['is_fssp'] == 1) ? '<span class="text-blue-600">Да</span>' : 'Нет';
                $row['is_budget'] = ($row['is_budget'] == 1) ? '<span class="text-orange-400">Да</span>' : 'Нет';
                

            }
                jsonResponse(true, "", $data);

        }
    } else {
        jsonResponse(false, "Не найден пользователь.");
    } 