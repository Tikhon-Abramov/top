<?php
session_start();
require_once '../config.php';
require_once '../k.phar';
require_once('../SimpleXLSXGen.php');

ini_set('display_errors', 1);
error_reporting(E_ALL & ~E_DEPRECATED);

 

use Shuchkin\SimpleXLSXGen;

$employeesData = array();

$innArray = explode(',', $_GET['inn']);


if (!is_empty($_GET['user'])) {
    $user = $_GET['user'] ?? null;

    foreach($innArray as &$orgInn) {

        $userdata = $db->getRow("SELECT id,username,isAdmin,region from users where `key`=?s", $user);

        //Необходимо дописать проверку возможности просматривать информацию по ИНН в зависимости от userkey 
        //Нужно проверить какой регион у данного userkey и в таблице meta соотнести данный инн и регион. 
        if (!empty($userdata)) {
            $filenameINN = $orgInn;

            if (empty($orgInn)) {
                jsonResponse(false, "Не выбран ИНН.");
            }
        } else {
            jsonResponse(false, "Не найден пользователь.");
        }
        // $query = "WITH ranked_data AS ( SELECT ROW_NUMBER() OVER (PARTITION BY r.inn ORDER BY listdate) as num, r.inn, im.name, listdate as start, saldo, knsum, COUNT(commission) COM, COUNT(commission_completed) COMCOM, COUNT(commission_appeared) COMAP, COUNT(repay_week) RW, COUNT(repay_month) RM, COUNT(repay_completed) RC, COUNT(repay_refusal) RF, COUNT(measures) ME FROM $regionTable r LEFT JOIN inns_meta im ON r.inn = im.inn WHERE DATE_SUB(CURDATE(), INTERVAL 1 MONTH) <= DATE(listdate) GROUP BY r.inn, listdate ) SELECT t2.start, t2.inn, t2.name, t2.saldo, t2.knsum, t2.COM, t2.COMCOM, t2.COMAP, t2.RW, t2.RM, t2.RC, t2.RF, t2.ME, DATE_ADD(t2.start, INTERVAL 7 DAY) date7days, IFNULL(t3.saldo, 0) ifsaldo7, IFNULL(t3.knsum, 0) ifnsum7, DATE_ADD(t2.start, INTERVAL 14 DAY) date14days, IFNULL(t4.saldo, 0) ifsaldo14, IFNULL(t4.knsum, 0) ifnsum14, DATE_ADD(t2.start, INTERVAL 21 DAY) date21days, IFNULL(t5.saldo, 0) ifsaldo21, IFNULL(t5.knsum, 0) ifnsum21, DATE_ADD(t2.start, INTERVAL 28 DAY) date28days, IFNULL(t6.saldo, 0) ifsaldo28, IFNULL(t6.knsum, 0) ifnsum28 FROM (SELECT * FROM ranked_data WHERE num = 1) t2 LEFT JOIN (SELECT inn, saldo, knsum FROM ranked_data WHERE num = 2) t3 ON t2.inn = t3.inn LEFT JOIN (SELECT inn, saldo, knsum FROM ranked_data WHERE num = 3) t4 ON t2.inn = t4.inn LEFT JOIN (SELECT inn, saldo, knsum FROM ranked_data WHERE num = 4) t5 ON t2.inn = t5.inn LEFT JOIN (SELECT inn, saldo, knsum FROM ranked_data WHERE num = 5) t6 ON t2.inn = t6.inn; ";
        $data = $db->getAll("SELECT
                                e.org_inn,
                                e.org_kpp,
                                e.emp_inn,
                                e.emp_name,
                                e.emp_kno,
                                e.emp_saldo,
                                e.emp_saldo_date
                            FROM `mo_employees` as e 
                            WHERE
                                e.emp_saldo_date in (SELECT MAX(orgs.debt_date) FROM mo_organisations as orgs) = 1
                            AND
                                `org_inn` = ?s", $orgInn);
        // d($data);
        // exit();
        //$data =  $db->getAll($query);
        foreach ($data as $index => $row) {
            array_unshift($data[$index], $index + 1);
        }
        // d($data);
        // exit();

        $employeesData = array_merge($employeesData, $data);
    }

    $header = array(
        '№',
        'Инн организации',
        'КПП подразделения',
        'Инн сотрудника',
        'ФИО сотрудника',
        'Код НО по месту учета сотрудника',
        "Совокупная задолженность",
        "Дата задолженности"

    );

    // d($data, $header);
    // exit();
    $dataWithHeader = array_merge(array($header), $employeesData);

    $xlsx = SimpleXLSXGen::fromArray($dataWithHeader, $filenameINN);
    //$xlsx->setSheetName(0, $filenameINN);
    $filename = 'Cотрудники_ИНН-' . $filenameINN . "_" . date('Y-m-d_H-i-s') . '.xlsx';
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
