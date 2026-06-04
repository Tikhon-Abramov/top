<?php
session_start();
require_once '../config.php';
require_once '../k.phar';
require_once('../SimpleXLSXGen.php');

ini_set('display_errors', 1);
error_reporting(E_ALL & ~E_DEPRECATED);

use Shuchkin\SimpleXLSXGen;

if (!is_empty($_GET['user'])) {
    $user = $_GET['user'] ?? null;
    $userdata = $db->getRow("SELECT id,username,isAdmin,region from users where `key`=?s", $user);
    if (!empty($userdata)) {
        if ($userdata['isAdmin'] == 1) {
            #
        } else {
            exit();
        }
    } else {
        jsonResponse(false, "Не найден пользователь.");
    }

    $dataAll = $db->getAll("WITH
        sel_reg AS
            (
                SELECT
                    mo.*,
                    okt.name AS oktmo_name
                FROM 
                    mo_organisations mo
                LEFT JOIN (
                    SELECT 
                        *
                    FROM
                        oktmo
                    WHERE 
                        period = 3
                ) AS okt ON mo.oktmo_tl = okt.code
                WHERE 
                    debt_date = (
                        SELECT 
                            max(debt_date) 
                        FROM
                            mo_organisations
                    )       
            )
        SELECT 
            sel_reg.region,
            count(distinct sel_reg.oktmo_tl),
            count(sel_reg.inn) AS moorgcnt,
            sum(sel_reg.avr_headcnt) AS moempcntall,
            sum(sel_reg.cnt_debt_emp) AS moempdebtall,
            sum(sel_reg.cnt_debt_emp) / sum(sel_reg.avr_headcnt) AS percentdebt,
            sum(sel_reg.sum_debt_emp) AS moempsaldoall,
            sum(sel_reg.sum_debt_emp) / sum(sel_reg.cnt_debt_emp) AS averagecheck
        FROM    
            sel_reg
        GROUP BY
            sel_reg.region
        ORDER BY 
            region");
 
    $dataBo = $db->getAll("WITH
        sel_reg AS
            (
                SELECT
                    mo.*,
                    okt.name AS oktmo_name
                FROM 
                    mo_organisations mo
                LEFT JOIN (
                    SELECT 
                        *
                    FROM
                        oktmo
                    WHERE 
                        period = 3
                ) AS okt ON mo.oktmo_tl = okt.code
                WHERE 
                    debt_date = (
                        SELECT 
                            max(debt_date) 
                        FROM
                            mo_organisations
                    )
                AND
                    is_budget = 1     
            )
        SELECT 
            sel_reg.region,
            count(distinct sel_reg.oktmo_tl),
            count(sel_reg.inn) AS moorgcnt,
            sum(sel_reg.avr_headcnt) AS moempcntall,
            sum(sel_reg.cnt_debt_emp) AS moempdebtall,
            sum(sel_reg.cnt_debt_emp) / sum(sel_reg.avr_headcnt) AS percentdebt,
            sum(sel_reg.sum_debt_emp) AS moempsaldoall,
            sum(sel_reg.sum_debt_emp) / sum(sel_reg.cnt_debt_emp) AS averagecheck
        FROM    
            sel_reg
        GROUP BY
            sel_reg.region
        ORDER BY 
            region");

    $dataBo100 = $db->getAll("WITH
        sel_reg AS
            (
                SELECT
                    mo.*,
                    okt.name AS oktmo_name
                FROM 
                    mo_organisations mo
                LEFT JOIN (
                    SELECT 
                        *
                    FROM
                        oktmo
                    WHERE 
                        period = 3
                ) AS okt ON mo.oktmo_tl = okt.code
                WHERE 
                    debt_date = (
                        SELECT 
                            max(debt_date) 
                        FROM
                            mo_organisations
                    ) 
                AND
                    is_budget = 1
                AND 
                    avr_headcnt >= 100     
            )
        SELECT 
            sel_reg.region,
            count(distinct sel_reg.oktmo_tl),
            count(sel_reg.inn) AS moorgcnt,
            sum(sel_reg.avr_headcnt) AS moempcntall,
            sum(sel_reg.cnt_debt_emp) AS moempdebtall,
            sum(sel_reg.cnt_debt_emp) / sum(sel_reg.avr_headcnt) AS percentdebt,
            sum(sel_reg.sum_debt_emp) AS moempsaldoall,
            sum(sel_reg.sum_debt_emp) / sum(sel_reg.cnt_debt_emp) AS averagecheck
        FROM    
            sel_reg
        GROUP BY
            sel_reg.region
        ORDER BY 
            region");

    $dataAll100 = $db->getAll("WITH
        sel_reg AS
            (
                SELECT
                    mo.*,
                    okt.name AS oktmo_name
                FROM 
                    mo_organisations mo
                LEFT JOIN (
                    SELECT 
                        *
                    FROM
                        oktmo
                    WHERE 
                        period = 3
                ) AS okt ON mo.oktmo_tl = okt.code
                WHERE 
                    debt_date = (
                        SELECT 
                            max(debt_date) 
                        FROM
                            mo_organisations
                    )
                AND
                    avr_headcnt >= 100    
            )
        SELECT 
            sel_reg.region,
            count(distinct sel_reg.oktmo_tl),
            count(sel_reg.inn) AS moorgcnt,
            sum(sel_reg.avr_headcnt) AS moempcntall,
            sum(sel_reg.cnt_debt_emp) AS moempdebtall,
            sum(sel_reg.cnt_debt_emp) / sum(sel_reg.avr_headcnt) AS percentdebt,
            sum(sel_reg.sum_debt_emp) AS moempsaldoall,
            sum(sel_reg.sum_debt_emp) / sum(sel_reg.cnt_debt_emp) AS averagecheck
        FROM    
            sel_reg
        GROUP BY
            sel_reg.region
        ORDER BY 
            region");

    $dataNotBo = $db->getAll("WITH
        sel_reg AS
            (
                SELECT
                    mo.*,
                    okt.name AS oktmo_name
                FROM 
                    mo_organisations mo
                LEFT JOIN (
                    SELECT 
                        *
                    FROM
                        oktmo
                    WHERE 
                        period = 3
                ) AS okt ON mo.oktmo_tl = okt.code
                WHERE 
                    debt_date = (
                        SELECT 
                            max(debt_date) 
                        FROM
                            mo_organisations
                    )
                AND
                    is_budget = 0    
            )
        SELECT 
            sel_reg.region,
            count(distinct sel_reg.oktmo_tl),
            count(sel_reg.inn) AS moorgcnt,
            sum(sel_reg.avr_headcnt) AS moempcntall,
            sum(sel_reg.cnt_debt_emp) AS moempdebtall,
            sum(sel_reg.cnt_debt_emp) / sum(sel_reg.avr_headcnt) AS percentdebt,
            sum(sel_reg.sum_debt_emp) AS moempsaldoall,
            sum(sel_reg.sum_debt_emp) / sum(sel_reg.cnt_debt_emp) AS averagecheck
        FROM    
            sel_reg
        GROUP BY
            sel_reg.region
        ORDER BY 
            region");

    $header = array(
        'Регион',
        'кол-во ОКТМО',
        'Кол-во организаций',
        'Кол-во сотрудников',
        'Кол-во должников',
        'Соотношение, %',
        'Отриацательное сальдо ЕНС',
        'Средний чек'

    );

    for ($i = 0; $i < count($dataAll); $i++){
        foreach($dataAll[$i] as $key => $value) {
            if ($key == 'percentdebt') {
                $dataAll[$i][$key] = round($value * 100, 2);
            }

            if ($key == 'averagecheck') {
                $dataAll[$i][$key] = round($value, 2);
            }
        }
    }

    for ($i = 0; $i < count($dataBo); $i++){
        foreach($dataBo[$i] as $key => $value) {
            if ($key == 'percentdebt') {
                $dataBo[$i][$key] = round($value * 100, 2);
            }
            if ($key == 'averagecheck') {
                $dataBo[$i][$key] = round($value, 2);
            }
        }
    }

    for ($i = 0; $i < count($dataBo100); $i++){
        foreach($dataBo100[$i] as $key => $value) {
            if ($key == 'percentdebt') {
                $dataBo100[$i][$key] = round($value * 100, 2);
            }
            if ($key == 'averagecheck') {
                $dataBo100[$i][$key] = round($value, 2);
            }
        }
    }

    for ($i = 0; $i < count($dataAll100); $i++){
        foreach($dataAll100[$i] as $key => $value) {
            if ($key == 'percentdebt') {
                $dataAll100[$i][$key] = round($value * 100, 2);
            }
            if ($key == 'averagecheck') {
                $dataBo100[$i][$key] = round($value, 2);
            }
        }
    }

    for ($i = 0; $i < count($dataNotBo); $i++){
        foreach($dataNotBo[$i] as $key => $value) {
            if ($key == 'percentdebt') {
                $dataNotBo[$i][$key] = round($value * 100, 2);
            }
            if ($key == 'averagecheck') {
                $dataBo100[$i][$key] = round($value, 2);
            }
        }
    }

    $dataWithHeaderAll= array_merge(array($header), $dataAll);
    $dataWithHeaderBo = array_merge(array($header), $dataBo);
    $dataWithHeaderBo100 = array_merge(array($header), $dataBo100);
    $dataWithHeaderAll100 = array_merge(array($header), $dataAll100);
    $dataWithHeaderNotBo = array_merge(array($header), $dataNotBo);


    $xlsx = new SimpleXLSXGen();
    $xlsx->addSheet($dataWithHeaderAll, "Все");
    $xlsx->addSheet($dataWithHeaderBo, "Все БО");
    $xlsx->addSheet($dataWithHeaderBo100, "БО > 100");
    $xlsx->addSheet($dataWithHeaderAll100, "Все > 100");
    $xlsx->addSheet($dataWithHeaderNotBo, "Не БО");

    $filename = 'Выгрузка_по_октмо_' . "_" . date('Y-m-d_H-i-s') . '.xlsx';
    $filepath = __DIR__ . '/' . $filename;
    $xlsx->saveAs($filepath);

    header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
    header('Content-Disposition: attachment; filename="' . $filename . '"');
    header('Content-Length: ' . filesize($filepath));
    header('Content-Transfer-Encoding: binary');
    header('Cache-Control: must-revalidate');
    header('Pragma: public');

    readfile($filepath);
    unlink($filepath);
}
