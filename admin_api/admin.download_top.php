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
 
    
    $data = $db->getAll("SELECT
            *
        FROM (
            SELECT
                org.region AS reg,
                org.inn AS inn,
                org.name AS name,
                org.avr_headcnt AS all_emps,
                org.cnt_debt_emp AS debt_emps,
                round(((org.cnt_debt_emp / org.avr_headcnt)), 4) AS percent,
                org.sum_debt_emp AS sum,
                row_number() OVER (PARTITION BY org.region ORDER BY org.sum_debt_emp DESC) as num
            FROM 
                mo_organisations AS org
            WHERE 
                debt_date = (SELECT max(debt_date) FROM mo_organisations) 
        ) AS sub
    WHERE 
        sub.num < 6");

    for ($i = 0; $i < count($data); $i++){
        foreach($data[$i] as $key => $value) {
            if ($key == 'percent') {
                $data[$i][$key] = round($value * 100, 2);
            }
        }
    }

    

    //Формируем заголовки с учетом дат
    $header = array(
        'Регион',
        'ИНН',
        'Наименование организации',
        'Численность сотрудников',
        'Кол-во должников',
        'Доля должников к общему кол-ву сотрудников',
        'Сумма задолженности',
        'Место'
    );

    $dataWithHeader = array_merge(array($header), $data);
    // d($dataWithHeader);
    // exit();
    $xlsx = SimpleXLSXGen::fromArray($dataWithHeader);
    $filename = 'Выгрузка_топ_5_' . date('Y-m-d_H-i-s') . '.xlsx';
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
