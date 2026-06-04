<?php
session_start();

require_once '../config.php';
require_once '../k.phar';
require_once '../SimpleXLSXGen.php';

use Shuchkin\SimpleXLSXGen;

ini_set('display_errors', 0);
ini_set('log_errors', 1);
ini_set('error_log', __DIR__ . '/php_errors.log');
error_reporting(E_ALL);
ini_set('memory_limit', '1024M');
ini_set('max_execution_time', '300');
set_time_limit(300);

ob_start();

try {
    if (empty($_GET['user'])) {
        throw new Exception("Не передан пользователь.");
    }

    if (!class_exists('ZipArchive')) {
        throw new Exception('PHP extension zip не подключен.');
    }



    $user = $_GET['user'] ?? null;
    $period = (($_GET['period'] ?? null) === "null") ? null : ($_GET['period'] ?? null);

    $regionSelect = $_GET['region'] ?? null;
    $regionSelect = is_string($regionSelect) ? trim($regionSelect) : null;

    if ($regionSelect === '' || $regionSelect === 'Выбор региона' || $regionSelect === 'null') {
        $regionSelect = null;
    }

    if (empty($period)) {
        throw new Exception("Не выбран период.");
    }

    $userdata = $db->getRow("SELECT id, username, isAdmin, region FROM users WHERE `key` = ?s", $user);

    if (empty($userdata)) {
        throw new Exception("Не найден пользователь.");
    }

    if ((int)$userdata['isAdmin'] === 0) {
        // Обычный пользователь всегда выгружает только свой регион
        $region = $userdata['region'];
        $filenameRegion = $userdata['region'];
    } else {
        // Админ: если регион не выбран, выгружать все регионы
        $region = $regionSelect;
        $filenameRegion = $regionSelect ?: 'Все_регионы';
    }

    $whereRegion = $region ? " AND m.region = ?s " : "";

    if ($period != "2") {
        $sql = "
            WITH LatestCommissions AS (
                SELECT inn, com_date, com_events, comment
                FROM (
                    SELECT
                        inn,
                        com_date,
                        com_events,
                        comment,
                        ROW_NUMBER() OVER (PARTITION BY inn ORDER BY id DESC) AS rn
                    FROM `commissions`
                    WHERE period = ?s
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
                    WHERE period = ?s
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
                WHERE period = ?s
                GROUP BY e.org_inn
            ),
            fls AS (
                SELECT
                    f.inn,
                    COUNT(f.id) AS cntfiles
                FROM top_debtors.files AS f
                WHERE period = ?s
                GROUP BY f.inn
            ),
            prop AS (
                SELECT
                    p.inn,
                    MAX(p.count_transport) AS count_transport,
                    MAX(p.count_ground) AS count_ground,
                    MAX(p.count_nedvizh) AS count_nedvizh
                FROM top_debtors.property AS p
                WHERE period = ?s
                GROUP BY p.inn
            )

            SELECT
                t.inn,
                MAX(m.name) AS name,
                MAX(m.region) AS region,
                MAX(m.kno) AS kno,
                MAX(m.oktmo) AS oktmo,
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
                MAX(prop.count_transport) AS count_transport,
                MAX(prop.count_ground) AS count_ground,
                MAX(prop.count_nedvizh) AS count_nedvizh,

                MAX(CASE WHEN t.row_num = 1 THEN t.saldo END) AS saldo_1,
                MAX(CASE WHEN t.row_num = 1 THEN t.sum_date END) AS sum_date_1,
                MAX(CASE WHEN t.row_num = 2 THEN t.saldo END) AS saldo_2,
                MAX(CASE WHEN t.row_num = 2 THEN t.sum_date END) AS sum_date_2,
                MAX(CASE WHEN t.row_num = 3 THEN t.saldo END) AS saldo_3,
                MAX(CASE WHEN t.row_num = 3 THEN t.sum_date END) AS sum_date_3,
                MAX(CASE WHEN t.row_num = 4 THEN t.saldo END) AS saldo_4,
                MAX(CASE WHEN t.row_num = 4 THEN t.sum_date END) AS sum_date_4,
                MAX(CASE WHEN t.row_num = 5 THEN t.saldo END) AS saldo_5,
                MAX(CASE WHEN t.row_num = 5 THEN t.sum_date END) AS sum_date_5,
                MAX(CASE WHEN t.row_num = 6 THEN t.saldo END) AS saldo_6,
                MAX(CASE WHEN t.row_num = 6 THEN t.sum_date END) AS sum_date_6,
                MAX(CASE WHEN t.row_num = 7 THEN t.saldo END) AS saldo_7,
                MAX(CASE WHEN t.row_num = 7 THEN t.sum_date END) AS sum_date_7,

                MAX(lc.com_date) AS com_date,
                MAX(lc.com_events) AS com_events,
                MAX(le.events) AS events,
                MAX(le.measures) AS measures,
                MAX(le.administration) AS administration,
                MAX(fls.cntfiles) AS cntfiles,
                MAX(lc.comment) AS comment

            FROM (
                SELECT
                    inn,
                    saldo,
                    knsum,
                    sum_date,
                    ROW_NUMBER() OVER (PARTITION BY inn ORDER BY sum_date DESC) AS row_num
                FROM `saldo`
                WHERE period = ?s
            ) AS t
            LEFT JOIN `meta` AS m ON t.inn = m.inn
            LEFT JOIN LatestCommissions lc ON t.inn = lc.inn
            LEFT JOIN LatestEvents le ON t.inn = le.inn
            LEFT JOIN (SELECT code, name FROM oktmo WHERE period = 4) AS oktmo ON m.oktmo = oktmo.code
            LEFT JOIN okved AS ok ON m.okved = ok.code
            LEFT JOIN fls ON t.inn = fls.inn
            LEFT JOIN emp ON t.inn = emp.org_inn
            LEFT JOIN prop ON t.inn = prop.inn
            WHERE t.row_num <= 7
              {$whereRegion}
              AND m.period = ?s
            GROUP BY t.inn
            ORDER BY saldo_1 DESC
        ";

        $params = [$period, $period, $period, $period, $period, $period];
        if ($region) {
            $params[] = $region;
        }
        $params[] = $period;

        $data = $db->getAll($sql, ...$params);

        if (empty($data)) {
            throw new Exception("Нет данных для выгрузки.");
        }

        $dateDisplay1 = !empty($data[0]['sum_date_1']) ? date("d.m.Y", strtotime($data[0]['sum_date_1'])) : 'дату';
        $dateDisplay2 = !empty($data[0]['sum_date_2']) ? date("d.m.Y", strtotime($data[0]['sum_date_2'])) : 'дату';
        $dateDisplay3 = !empty($data[0]['sum_date_3']) ? date("d.m.Y", strtotime($data[0]['sum_date_3'])) : 'дату';
        $dateDisplay4 = !empty($data[0]['sum_date_4']) ? date("d.m.Y", strtotime($data[0]['sum_date_4'])) : 'дату';
        $dateDisplay5 = !empty($data[0]['sum_date_5']) ? date("d.m.Y", strtotime($data[0]['sum_date_5'])) : 'дату';
        $dateDisplay6 = !empty($data[0]['sum_date_6']) ? date("d.m.Y", strtotime($data[0]['sum_date_6'])) : 'дату';
        $dateDisplay7 = !empty($data[0]['sum_date_7']) ? date("d.m.Y", strtotime($data[0]['sum_date_7'])) : 'дату';
        $dateDisplay8 = !empty($data[0]['saldodate']) ? date("d.m.Y", strtotime($data[0]['saldodate'])) : 'дату';

        $header = array(
            'ИНН',
            'Наименование НП',
            'Регион',
            'Код НО',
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
            'Кол-во ТС',
            'Кол-во ЗУ',
            'Кол-во ОН',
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
            'Кол-во файлов протоколов',
            'Комментарий'
        );
    } else {
        $sql = "
            WITH LatestCommissions AS (
                SELECT inn, com_date, com_events
                FROM (
                    SELECT
                        inn,
                        com_date,
                        com_events,
                        ROW_NUMBER() OVER (PARTITION BY inn ORDER BY id DESC) AS rn
                    FROM `commissions`
                    WHERE period = ?s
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
                    WHERE period = ?s
                ) b
                WHERE rn = 1
            ),
            emp AS (
                SELECT
                    e.org_inn,
                    COUNT(e.id) AS empwithdebt,
                    SUM(e.emp_saldo) AS empdebtbyorg,
                    MAX(e.emp_saldo_date) AS saldodate
                FROM employees AS e
                WHERE period = ?s
                GROUP BY e.org_inn
            ),
            fls AS (
                SELECT
                    f.inn,
                    COUNT(f.id) AS cntfiles
                FROM top_debtors.files AS f
                WHERE period = ?s
                GROUP BY f.inn
            )

            SELECT
                t.inn,
                MAX(m.name) AS name,
                MAX(m.region) AS region,
                MAX(m.kno) AS kno,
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

                MAX(CASE WHEN t.row_num = 1 THEN t.saldo END) AS saldo_1,
                MAX(CASE WHEN t.row_num = 1 THEN t.knsum END) AS knsum_1,
                MAX(CASE WHEN t.row_num = 1 THEN t.sum_date END) AS sum_date_1,
                MAX(CASE WHEN t.row_num = 2 THEN t.saldo END) AS saldo_2,
                MAX(CASE WHEN t.row_num = 2 THEN t.knsum END) AS knsum_2,
                MAX(CASE WHEN t.row_num = 2 THEN t.sum_date END) AS sum_date_2,
                MAX(CASE WHEN t.row_num = 3 THEN t.saldo END) AS saldo_3,
                MAX(CASE WHEN t.row_num = 3 THEN t.knsum END) AS knsum_3,
                MAX(CASE WHEN t.row_num = 3 THEN t.sum_date END) AS sum_date_3,
                MAX(CASE WHEN t.row_num = 4 THEN t.saldo END) AS saldo_4,
                MAX(CASE WHEN t.row_num = 4 THEN t.knsum END) AS knsum_4,
                MAX(CASE WHEN t.row_num = 4 THEN t.sum_date END) AS sum_date_4,
                MAX(CASE WHEN t.row_num = 5 THEN t.saldo END) AS saldo_5,
                MAX(CASE WHEN t.row_num = 5 THEN t.knsum END) AS knsum_5,
                MAX(CASE WHEN t.row_num = 5 THEN t.sum_date END) AS sum_date_5,
                MAX(CASE WHEN t.row_num = 6 THEN t.saldo END) AS saldo_6,
                MAX(CASE WHEN t.row_num = 6 THEN t.knsum END) AS knsum_6,
                MAX(CASE WHEN t.row_num = 6 THEN t.sum_date END) AS sum_date_6,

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
                WHERE period = ?s
            ) AS t
            LEFT JOIN `meta` AS m ON t.inn = m.inn
            LEFT JOIN LatestCommissions lc ON t.inn = lc.inn
            LEFT JOIN LatestEvents le ON t.inn = le.inn
            LEFT JOIN (SELECT code, name FROM oktmo WHERE period = 4) AS oktmo ON m.oktmo = oktmo.code
            LEFT JOIN okved AS ok ON m.okved = ok.code
            LEFT JOIN fls ON t.inn = fls.inn
            LEFT JOIN emp ON t.inn = emp.org_inn
            WHERE t.row_num <= 6
              {$whereRegion}
              AND m.period = ?s
            GROUP BY t.inn
            ORDER BY saldo_1 DESC
        ";

        $params = [$period, $period, $period, $period, $period];
        if ($region) {
            $params[] = $region;
        }
        $params[] = $period;

        $data = $db->getAll($sql, ...$params);

        if (empty($data)) {
            throw new Exception("Нет данных для выгрузки.");
        }

        $dateDisplay1 = !empty($data[0]['sum_date_1']) ? date("d.m.Y", strtotime($data[0]['sum_date_1'])) : 'дату';
        $dateDisplay2 = !empty($data[0]['sum_date_2']) ? date("d.m.Y", strtotime($data[0]['sum_date_2'])) : 'дату';
        $dateDisplay3 = !empty($data[0]['sum_date_3']) ? date("d.m.Y", strtotime($data[0]['sum_date_3'])) : 'дату';
        $dateDisplay4 = !empty($data[0]['sum_date_4']) ? date("d.m.Y", strtotime($data[0]['sum_date_4'])) : 'дату';
        $dateDisplay5 = !empty($data[0]['sum_date_5']) ? date("d.m.Y", strtotime($data[0]['sum_date_5'])) : 'дату';
        $dateDisplay6 = !empty($data[0]['sum_date_6']) ? date("d.m.Y", strtotime($data[0]['sum_date_6'])) : 'дату';
        $dateDisplay7 = !empty($data[0]['saldodate']) ? date("d.m.Y", strtotime($data[0]['saldodate'])) : 'дату';

        $header = array(
            'ИНН',
            'Наименование НП',
            'Регион',
            'Код НО',
            'ОКТМО',
            'ОКВЭД',
            'Количество сотрудников-должников на ' . $dateDisplay7,
            'Численность сотрудников за 2023 год',
            'Численность сотрудников за 2022 год',
            'Численность сотрудников за 2021 год',
            'Общая задолженность сотрудников на ' . $dateDisplay7 . ' , руб.',
            'Выручка за 2023 г., руб',
            'Выручка за 2022 г., руб',
            'Выручка за 2021 г., руб',
            'Адрес регистрации',
            'Сальдо ЕНС на ' . $dateDisplay1 . ' , руб.',
            'Региональная/местная задолженность на ' . $dateDisplay1 . ' , руб.',
            'Сальдо ЕНС на ' . $dateDisplay2 . ' , руб.',
            'Региональная/местная задолженность на ' . $dateDisplay2 . ' , руб.',
            'Сальдо ЕНС на ' . $dateDisplay3 . ' , руб.',
            'Региональная/местная задолженность на ' . $dateDisplay3 . ' , руб.',
            'Сальдо ЕНС на ' . $dateDisplay4 . ' , руб.',
            'Региональная/местная задолженность на ' . $dateDisplay4 . ' , руб.',
            'Сальдо ЕНС на ' . $dateDisplay5 . ' , руб.',
            'Региональная/местная задолженность на ' . $dateDisplay5 . ' , руб.',
            'Сальдо ЕНС на ' . $dateDisplay6 . ' , руб.',
            'Региональная/местная задолженность на ' . $dateDisplay6 . ' , руб.',
            'Дата комиссии',
            'Проведение комиссии',
            'Результат взаимодействия с НП',
            'Меры воздействия',
            'Участие ОГВ и ОМСУ',
            'Кол-во файлов протоколов'
        );
    }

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

        $cntfilesValue = $row['cntfiles'] ?? null;
        if ($cntfilesValue === null) {
            $row['cntfiles'] = 0;
        }
    }
    unset($row);

    $dataWithHeader = array_merge(array($header), $data);

    $xlsx = SimpleXLSXGen::fromArray($dataWithHeader);

    $safeFilenameRegion = preg_replace('/[^\w\-а-яА-ЯёЁ]/u', '_', (string)$filenameRegion);
    $filename = 'Выгрузка_' . $safeFilenameRegion . '_' . date('Y-m-d_H-i-s') . '.xlsx';
    $filepath = __DIR__ . '/' . $filename;

    $xlsx->saveAs($filepath);

    if (!file_exists($filepath) || filesize($filepath) === 0) {
        throw new Exception('Не удалось сформировать Excel-файл.');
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
    unlink($filepath);
    exit;

} catch (Throwable $e) {
    error_log('download.php error: ' . $e->getMessage());
    error_log('File: ' . $e->getFile() . ' Line: ' . $e->getLine());

    if (ob_get_length()) {
        ob_end_clean();
    }

    header('Content-Type: application/json; charset=utf-8');
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ], JSON_UNESCAPED_UNICODE);
    exit;
}