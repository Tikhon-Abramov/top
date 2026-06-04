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
    $regionSelect = $_GET['region'] ?? null;
    if (empty($regionSelect)) {
        $region = $db->getOne("SELECT region from `users` where `key`=?s", $user);
    } else {
        $region = $regionSelect;
    }
    $date = $_GET['date'] === "null" ? null : $_GET['date'];
    $year = explode("-", $date)[0];
    //d($regionUser);
    $userdata = $db->getRow("SELECT id,username,isAdmin,region from users where `key`=?s", $user);
    if (!empty($userdata)) {
        if ($userdata['isAdmin'] == 0) {
            $region = $userdata['region'];
            $filenameRegion = $userdata['region'];
        } else {
            $region = $regionSelect;
            $filenameRegion = $regionSelect;
        }

        if (empty($region)) {
            jsonResponse(false, "Не выбран регион.");
        }
    } else {
        jsonResponse(false, "Не найден пользователь.");
    }

    $isOktmoStat = $db->getRow("SELECT id from mo_oktmo WHERE date = ?s AND region = ?s", $date, $region);

    // if (empty($isOktmoStat)) {
        $data = $db->getAll("SELECT 
        mo_orgs.oktm,
        o.name,
        count(mo_orgs.inn) as moorgcnt,
        sum(avr_headcnt) as moempcntall,
        sum(mo_orgs.cnt_debt_emp) as moempdebtall,
        sum(mo_orgs.cnt_debt_emp) / sum(avr_headcnt) as percentdebt,
        sum(mo_orgs.sum_debt_emp) as moempsaldoall
        from    
        (
        select
            mo.*,
            oktmo_tl as oktm
            from
                mo_organisations mo
            WHERE
                region = ?s
            AND 
                mo.debt_date = ?s
            group by
                mo.inn
                ) as mo_orgs
            left join (SELECT * FROM oktmo WHERE period = 3) as o on
            mo_orgs.oktm = o.code
            group by
            mo_orgs.oktm
            order by sum(mo_orgs.cnt_debt_emp) / sum(avr_headcnt)", $region, $date);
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
    //     order by mo_stat.dolg_count / mo_stat.emp_count
    //     ", $region, $date);
    // }


        
    
    $header = array(
        'ОКТМО',
        'Наименование МО',
        'Кол-во предприятий с численностью >100',
        'Количество сотрудников',   
        'Количество должников',
        'Доля должников к общему количеству сотрудников',
        'Общая сумма задолженности по сотрудникам',
        'Рейтинг'
    );

    for ($i = 0; $i < count($data); $i++){
        foreach($data[$i] as $key => $value) {
            if ($key == 'percentdebt') {
                $data[$i][$key] = round($value * 100, 2);
            }
            $data[$i]["rating"] = $i + 1;
        }
    }

    //Выгрузка статистики по ИНН в разрезе региона
    //     $dataMO = $db->getRow("select
    //     oktmo_tl,
    //     oktmo_name,
    //     inn,
    //     org.name as org_name,
    //     address,
    //     empsaldoall,
    //     org.avr_headcnt as empcntall,
    //     empdebtall,
    //     cast(empdebtall as FLOAT) / cast(org.avr_headcnt as FLOAT) as percent
    // from
    //     ( select
    //         ok.name as oktmo_name,
    //         mo.*,
    //         sum(me.emp_saldo) as empsaldoall,
    //         count(me.id) as empdebtall 
    //         from
    //         (select
    //             *
    //         from
    //             mo_organisations as m
    //             where region = ?s
    //             ) as mo 
    //             left join oktmo as ok on mo.oktmo_tl = ok.code
    //             left join mo_employees me on mo.inn = me.org_inn
    //         group by
    //             mo.inn
    //     ) as org
    //      order by oktmo_tl", $region);
    // // 
     
    $dataWithHeader = array_merge(array($header), $data);
    $xlsx = SimpleXLSXGen::fromArray($dataWithHeader);
    $filename = 'Выгрузка_МО_' . $filenameRegion . "_" . date('Y-m-d_H-i-s') . '.xlsx';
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