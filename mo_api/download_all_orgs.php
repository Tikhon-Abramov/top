<?php
session_start();
require_once '../config.php';
require_once '../k.phar';
require_once('../SimpleXLSXGen.php');

ini_set('display_errors', 1);
error_reporting(E_ALL & ~E_DEPRECATED);

 

use Shuchkin\SimpleXLSXGen;

    $orgsData = array();


    $user = $_GET['user'] ?? null;
    $oktmo = $_GET['oktmo'] === "null" ? null : $_GET['oktmo'];
    $date = $_GET['date'] === "null" ? null : $_GET['date'];

    if (is_empty($user)) {
        jsonResponse(false, 'Нет ключа.');
    }
    if (is_empty($oktmo)) {
        jsonResponse(false, 'Нет OKTMO.');
    }
 
    $data = $db->getAll("SELECT
        inn,
        name,
        empsaldoall,
        org.avr_headcnt AS empcntall,
        empdebtall,
        CAST(empdebtall AS FLOAT) / CAST(org.avr_headcnt AS FLOAT) AS percent,
        is_budget,
        is_fssp
    FROM
        (
            SELECT
                mo.inn,
                MAX(mo.name) AS name,
                MAX(mo.avr_headcnt) AS avr_headcnt,
                MAX(mo.is_budget) AS is_budget,
                MAX(mo.is_fssp) AS is_fssp,
                SUM(me.emp_saldo) AS empsaldoall,
                COUNT(me.id) AS empdebtall
            FROM
                (
                    SELECT
                        inn,
                        name,
                        avr_headcnt,
                        is_budget,
                        is_fssp
                    FROM
                        mo_organisations
                    WHERE 
                        oktmo_tl = ?s
                        AND debt_date = ?s
                ) AS mo
            LEFT JOIN (
                SELECT
                    id,
                    org_inn,
                    emp_saldo
                FROM
                    mo_employees
                WHERE
                    emp_saldo_date = ?s
            ) AS me
                ON mo.inn = me.org_inn
            GROUP BY
                mo.inn
        ) AS org", $oktmo, $date, $date);
        

    $header = array(
        'ИНН',
        'Наименование',
        'Общая сумма задолженности по сотрудникам',
        'Количество сотрудников',
        'Количество должников',
        'Доля должников к общему количеству сотрудников, %',
         'Бюджетная ли организация',
         'ФССП'
         
    );

    for ($i = 0; $i < count($data); $i++){
        foreach($data[$i] as $key => $value) {
            if ($key == 'percent') {
                $data[$i][$key] = round($value * 100, 2);
            }
        }
    }
    
foreach ($data as &$row) {
            $row['is_fssp'] = ($row['is_fssp'] == 1) ? 'Да' : 'Нет';
            $row['is_budget'] = ($row['is_budget'] == 1) ? 'Да' : 'Нет';
            

        }
    $dataWithHeader = array_merge(array($header), $data);

    $xlsx = SimpleXLSXGen::fromArray($dataWithHeader);
    $filename = 'Организации-' . $oktmo . "_" . date('Y-m-d_H-i-s') . '.xlsx';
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
