<?php
session_start();

require_once '../config.php';
require_once '../k.phar';
require_once '../SimpleXLSXGen.php';

use Shuchkin\SimpleXLSXGen;

ini_set('display_errors', 1);
error_reporting(E_ALL & ~E_DEPRECATED);
ini_set('memory_limit', '1024M');
set_time_limit(300);

ob_start();

try {
    if (empty($_GET['user'])) {
        throw new Exception('Не передан пользователь.');
    }

    $user = $_GET['user'];

    $userdata = $db->getRow(
        "SELECT id, username, isAdmin, region FROM users WHERE `key` = ?s",
        $user
    );

    if (empty($userdata)) {
        throw new Exception('Не найден пользователь.');
    }

    if ((int)$userdata['isAdmin'] !== 1) {
        throw new Exception('Недостаточно прав для выгрузки.');
    }

    $data = $db->getAll("
        WITH LatestCommissions AS (
            SELECT inn, com_date, com_events
            FROM (
                SELECT
                    inn,
                    com_date,
                    com_events,
                    ROW_NUMBER() OVER (PARTITION BY inn ORDER BY id DESC) AS rn
                FROM `commissions`
                WHERE period = (SELECT id FROM periods WHERE is_active = 1)
            ) a
            WHERE rn = 1
        ),
        LatestEvents AS (
            SELECT inn, events, measures, administration
            FROM (
                SELECT
                    inn,
                    events,
                    measures,
                    administration,
                    ROW_NUMBER() OVER (PARTITION BY inn ORDER BY id DESC) AS rn
                FROM `events`
                WHERE period = (SELECT id FROM periods WHERE is_active = 1)
            ) b
            WHERE rn = 1
        ),
        emp AS (
            SELECT
                e.org_inn,
                COUNT(e.id) AS empwithdebt,
                SUM(e.emp_saldo) AS empdebtbyorg,
                MAX(e.emp_saldo_date) AS saldodate
            FROM `employees` AS e
            WHERE e.period = (SELECT id FROM periods WHERE is_active = 1)
            GROUP BY e.org_inn
        ),
        fls AS (
            SELECT
                f.inn,
                COUNT(f.id) AS cntfiles
            FROM top_debtors.files AS f
            WHERE period = (SELECT id FROM periods WHERE is_active = 1)
            GROUP BY f.inn
        )

        SELECT
            t.inn,
            MAX(m.name) AS name,
            MAX(m.region) AS region,
            MAX(m.kno) AS kno,
            MAX(m.oktmo) AS oktmo_code,
            MAX(CONCAT(oktmo.code, ' - ', oktmo.name)) AS oktmo,
            MAX(CONCAT(ok.code, ' - ', ok.name)) AS okved,
            MAX(emp.empwithdebt) AS empwithdebt,
            MAX(m.avr_headcnt) AS avr_headcnt,
            MAX(m.avr_headcnt_prev_year) AS avr_headcnt_prev_year,
            MAX(m.avr_headcnt_prev_prev_year) AS avr_headcnt_prev_prev_year,
            MAX(emp.empdebtbyorg) AS empdebtbyorg,
            MAX(m.revenue) AS revenue,
            MAX(m.revenue_prev_year) AS revenue_prev_year,
            MAX(m.revenue_prev_prev_year) AS revenue_prev_prev_year,
            MAX(m.address) AS address,
            MAX(emp.saldodate) AS saldodate,

            MAX(CASE WHEN row_num = 1 THEN saldo END) AS saldo_1,
            MAX(CASE WHEN row_num = 1 THEN sum_date END) AS sum_date_1,
            MAX(CASE WHEN row_num = 2 THEN saldo END) AS saldo_2,
            MAX(CASE WHEN row_num = 2 THEN sum_date END) AS sum_date_2,
            MAX(CASE WHEN row_num = 3 THEN saldo END) AS saldo_3,
            MAX(CASE WHEN row_num = 3 THEN sum_date END) AS sum_date_3,
            MAX(CASE WHEN row_num = 4 THEN saldo END) AS saldo_4,
            MAX(CASE WHEN row_num = 4 THEN sum_date END) AS sum_date_4,
            MAX(CASE WHEN row_num = 5 THEN saldo END) AS saldo_5,
            MAX(CASE WHEN row_num = 5 THEN sum_date END) AS sum_date_5,
            MAX(CASE WHEN row_num = 6 THEN saldo END) AS saldo_6,
            MAX(CASE WHEN row_num = 6 THEN sum_date END) AS sum_date_6,
            MAX(CASE WHEN row_num = 7 THEN saldo END) AS saldo_7,
            MAX(CASE WHEN row_num = 7 THEN sum_date END) AS sum_date_7,

            MAX(lc.com_date) AS com_date,
            MAX(lc.com_events) AS com_events,
            MAX(le.events) AS events,
            MAX(le.measures) AS measures,
            MAX(le.administration) AS administration,
            MAX(fls.cntfiles) AS cntfiles

        FROM (
            SELECT
                inn,
                saldo,
                knsum,
                sum_date,
                ROW_NUMBER() OVER (PARTITION BY inn ORDER BY sum_date DESC) AS row_num
            FROM `saldo`
            WHERE period = (SELECT id FROM periods WHERE is_active = 1)
        ) AS t
        LEFT JOIN (
            SELECT *
            FROM meta
            WHERE period = (SELECT id FROM periods WHERE is_active = 1)
        ) AS m ON t.inn = m.inn
        LEFT JOIN LatestCommissions lc ON t.inn = lc.inn
        LEFT JOIN LatestEvents le ON t.inn = le.inn
        LEFT JOIN (
            SELECT code, name
            FROM oktmo
            WHERE period = 3
        ) AS oktmo ON m.oktmo = oktmo.code
        LEFT JOIN okved AS ok ON m.okved = ok.code
        LEFT JOIN fls ON t.inn = fls.inn
        LEFT JOIN emp ON m.inn = emp.org_inn
        WHERE row_num <= 7
          AND m.period = (SELECT id FROM periods WHERE is_active = 1)
        GROUP BY t.inn
        ORDER BY saldo_1 DESC
    ");

    if (empty($data)) {
        throw new Exception('Нет данных для выгрузки.');
    }

    $dateDisplay1 = !empty($data[0]['sum_date_1']) ? date('d.m.Y', strtotime($data[0]['sum_date_1'])) : 'дату';
    $dateDisplay2 = !empty($data[0]['sum_date_2']) ? date('d.m.Y', strtotime($data[0]['sum_date_2'])) : 'дату';
    $dateDisplay3 = !empty($data[0]['sum_date_3']) ? date('d.m.Y', strtotime($data[0]['sum_date_3'])) : 'дату';
    $dateDisplay4 = !empty($data[0]['sum_date_4']) ? date('d.m.Y', strtotime($data[0]['sum_date_4'])) : 'дату';
    $dateDisplay5 = !empty($data[0]['sum_date_5']) ? date('d.m.Y', strtotime($data[0]['sum_date_5'])) : 'дату';
    $dateDisplay6 = !empty($data[0]['sum_date_6']) ? date('d.m.Y', strtotime($data[0]['sum_date_6'])) : 'дату';
    $dateDisplay7 = !empty($data[0]['sum_date_7']) ? date('d.m.Y', strtotime($data[0]['sum_date_7'])) : 'дату';
    $dateDisplay8 = !empty($data[0]['saldodate']) ? date('d.m.Y', strtotime($data[0]['saldodate'])) : 'дату';

    $header = [
        'ИНН',
        'Наименование НП',
        'Регион',
        'Код НО',
        'ОКТМО код',
        'ОКТМО',
        'ОКВЭД',
        'Количество сотрудников-должников на ' . $dateDisplay8,
        'Численность сотрудников за 2023 год',
        'Численность сотрудников за 2022 год',
        'Численность сотрудников за 2021 год',
        'Общая задолженность сотрудников на ' . $dateDisplay8 . ' , руб.',
        'Выручка за 2023 г., руб',
        'Выручка за 2022 г., руб',
        'Выручка за 2021 г., руб',
        'Адрес регистрации',
        'Сальдо ЕНС на ' . $dateDisplay1 . ' , руб.',
        'Сальдо ЕНС на ' . $dateDisplay2 . ' , руб.',
        'Сальдо ЕНС на ' . $dateDisplay3 . ' , руб.',
        'Сальдо ЕНС на ' . $dateDisplay4 . ' , руб.',
        'Сальдо ЕНС на ' . $dateDisplay5 . ' , руб.',
        'Сальдо ЕНС на ' . $dateDisplay6 . ' , руб.',
        'Сальдо ЕНС на ' . $dateDisplay7 . ' , руб.',
        'Дата комиссии',
        'Проведение комиссии',
        'Результат взаимодействия с НП',
        'Меры воздействия',
        'Участие ОГВ и ОМСУ',
        'Кол-во файлов протоколов'
    ];

    for ($i = 0, $length = count($data); $i < $length; ++$i) {
        unset($data[$i]['sum_date_1']);
        unset($data[$i]['sum_date_2']);
        unset($data[$i]['sum_date_3']);
        unset($data[$i]['sum_date_4']);
        unset($data[$i]['sum_date_5']);
        unset($data[$i]['sum_date_6']);
        unset($data[$i]['sum_date_7']);
        unset($data[$i]['saldodate']);
    }

    foreach ($data as &$row) {
        $measuresValue = $row['measures'] ?? null;
        if ($measuresValue === '1' || $measuresValue === 1) {
            $row['measures'] = 'Да';
        } elseif ($measuresValue === '0' || $measuresValue === 0) {
            $row['measures'] = 'Нет';
        } elseif ($measuresValue === null) {
            $row['measures'] = '';
        }

        $administrationValue = $row['administration'] ?? null;
        if ($administrationValue === '1' || $administrationValue === 1) {
            $row['administration'] = 'Да';
        } elseif ($administrationValue === '0' || $administrationValue === 0) {
            $row['administration'] = 'Нет';
        } elseif ($administrationValue === null) {
            $row['administration'] = '';
        }

        if (($row['cntfiles'] ?? null) === null) {
            $row['cntfiles'] = 0;
        }
    }
    unset($row);

    $dataWithHeader = array_merge([$header], $data);

    $xlsx = SimpleXLSXGen::fromArray($dataWithHeader);

    $filename = 'report_all_regions_' . date('Y-m-d_H-i-s') . '.xlsx';
    $filepath = sys_get_temp_dir() . DIRECTORY_SEPARATOR . $filename;

    $xlsx->saveAs($filepath);

    clearstatcache();

    if (!file_exists($filepath)) {
        throw new Exception('Не удалось создать Excel-файл.');
    }

    if (filesize($filepath) === 0) {
        @unlink($filepath);
        throw new Exception('Excel-файл создан пустым.');
    }

    if (ob_get_length()) {
        ob_end_clean();
    }

    header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
    header('Content-Disposition: attachment; filename="' . $filename . '"');
    header('Content-Length: ' . filesize($filepath));
    header('Content-Transfer-Encoding: binary');
    header('Cache-Control: must-revalidate');
    header('Pragma: public');

    readfile($filepath);
    @unlink($filepath);
    exit;

} catch (Throwable $e) {
    if (ob_get_length()) {
        ob_end_clean();
    }

    http_response_code(500);
    header('Content-Type: application/json; charset=utf-8');

    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ], JSON_UNESCAPED_UNICODE);

    exit;
}