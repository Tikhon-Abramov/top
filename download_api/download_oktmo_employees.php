<?php
session_start();
require_once '../config.php';
require_once '../k.phar';
require_once('../SimpleXLSXGen.php');

ini_set('display_errors', 1);
error_reporting(E_ALL & ~E_DEPRECATED);

 

use Shuchkin\SimpleXLSXGen;

    $user = $_GET['user'] ?? null;
    $date = $_GET['date'] === "null" ? null : $_GET['date'];
    $oktmo = $_GET['oktmo'] === "null" ? null : $_GET['oktmo'];

    if (is_empty($user)) {
        jsonResponse(false, 'Нет ключа.');
    }

    if (is_empty($oktmo)) {
        jsonResponse(false, 'Нет OKTMO.');
    }
 
    $data = $db->getAll("SELECT
                            mo.oktmo_tl,
                            mo.inn,
                            mo.is_budget,
                            me.emp_inn,
                            me.emp_saldo
                        FROM
                            mo_organisations mo
                        LEFT JOIN
                            (SELECT org_inn, emp_inn, emp_saldo FROM mo_employees WHERE emp_saldo_date = ?s) AS me ON mo.inn = me.org_inn
                        WHERE
                            debt_date = ?s
                        AND
                            mo.oktmo_tl = ?s", $date, $date, $oktmo);
        

    $header = array(
        '№',
        'ОКТМО',
        'ИНН организации',
        'Бюджетная ли организация',
        'ИНН сотрудника',
        'Сумма задолженности'
         
    );

    foreach ($data as $index => $row) {
        $data[$index]['is_budget'] = ($row['is_budget'] == 1) ? 'Да' : 'Нет';
        array_unshift($data[$index], $index + 1);
    }

    $dataWithHeader = array_merge(array($header), $data);


    $xlsx = SimpleXLSXGen::fromArray($dataWithHeader);
    $filename = 'Сотрудники_ОКТМО_' . $oktmo . "_" . date('Y-m-d_H-i-s') . '.xlsx';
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
