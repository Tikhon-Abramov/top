<?php
session_start();
require_once '../config.php';
require_once '../k.phar';
require_once('../SimpleXLSXGen.php');

ini_set('display_errors', 1);
error_reporting(E_ALL & ~E_DEPRECATED);



use Shuchkin\SimpleXLSXGen;

    $user = $_GET['user'] ?? null;
    $inn = $_GET['inn'] ?? null;

    // Validate the input
    if (empty($user)) {
        jsonResponse(false, 'Нет ключа.');
    }
    if (empty($inn)) {
        jsonResponse(false, 'Не передан ИНН.');
    }


    // Query for the user data
    $userdata = $db->getRow("SELECT id,username,isAdmin,region FROM users WHERE `key`=?s", $user);

    if (empty($userdata)) {
        jsonResponse(false, "Не найден пользователь.");
    }
    $period = $_GET['period'] === "null" ? null : $_GET['period'];
 
    // Query for the region regardless of the user type
    $region = $db->getOne("SELECT region FROM `meta` WHERE inn=?s AND period = ?s", $inn, $period);

    if ($userdata['isAdmin'] == 1 || $region == $userdata['region']) {
        if ($period == "3") { 
            $dataRows = $db->getRow("SELECT
    t.inn,
    MAX(m.name) AS name,
    MAX(m.oktmo) AS oktmo,
    MAX(m.region) AS region,
    MAX(m.kno) AS kno,
    MAX(Concat(ok.code, ' - ', ok.name)) AS okved,
    MAX(m.avr_headcnt) AS avr_headcnt,
    MAX(m.avr_headcnt_prev_year) AS avr_headcnt_prev_year,
    MAX(m.avr_headcnt_prev_prev_year) AS avr_headcnt_prev_prev_year,
    MAX(m.revenue) AS revenue,
    MAX(m.revenue_prev_year) AS revenue_prev_year,
    MAX(m.revenue_prev_prev_year) AS revenue_prev_prev_year,
    MAX(m.address) AS address,
    MAX(t.period) AS period,
    MAX(per.is_active) AS is_active,

    MAX(CASE WHEN t.row_num = 1 THEN saldo END) AS saldo_1,
    MAX(CASE WHEN t.row_num = 1 THEN sum_date END) AS sum_date_1,
    MAX(CASE WHEN t.row_num = 2 THEN saldo END) AS saldo_2,
    MAX(CASE WHEN t.row_num = 2 THEN sum_date END) AS sum_date_2,
    MAX(CASE WHEN t.row_num = 3 THEN saldo END) AS saldo_3,
    MAX(CASE WHEN t.row_num = 3 THEN sum_date END) AS sum_date_3,
    MAX(CASE WHEN t.row_num = 4 THEN saldo END) AS saldo_4,
    MAX(CASE WHEN t.row_num = 4 THEN sum_date END) AS sum_date_4,
    MAX(CASE WHEN t.row_num = 5 THEN saldo END) AS saldo_5,
    MAX(CASE WHEN t.row_num = 5 THEN sum_date END) AS sum_date_5,
    MAX(CASE WHEN t.row_num = 6 THEN saldo END) AS saldo_6,
    MAX(CASE WHEN t.row_num = 6 THEN sum_date END) AS sum_date_6,
    MAX(CASE WHEN t.row_num = 7 THEN saldo END) AS saldo_7,
    MAX(CASE WHEN t.row_num = 7 THEN sum_date END) AS sum_date_7,

    MAX(c.com_date) AS com_date,
    MAX(c.com_events) AS com_events,
    MAX(c.action_date) AS action_date,
    MAX(e.events) AS events,
    MAX(e.measures) AS measures,
    MAX(e.administration) AS administration,
    MAX(e.action_date) AS event_action_date

FROM (
    SELECT inn, saldo, knsum, sum_date, period,
           ROW_NUMBER() OVER (PARTITION BY inn ORDER BY sum_date DESC) AS row_num
    FROM `saldo`
    WHERE inn = ?s AND period = ?s
) AS t
LEFT JOIN (SELECT id, is_active FROM periods) AS per ON t.period = per.id
LEFT JOIN (SELECT * FROM meta WHERE period = ?s) AS m ON t.inn = m.inn
LEFT JOIN (
    SELECT id, inn, events, measures, administration, action_date,
           ROW_NUMBER() OVER (PARTITION BY inn ORDER BY action_date DESC) AS rne
    FROM events
    WHERE period = ?s
) AS e ON t.inn = e.inn AND e.rne = 1
LEFT JOIN (
    SELECT id, inn, com_date, com_events, action_date,
           ROW_NUMBER() OVER (PARTITION BY inn ORDER BY action_date DESC) AS rnc
    FROM commissions
    WHERE period = ?s
) AS c ON t.inn = c.inn AND c.rnc = 1
LEFT JOIN okved AS ok ON m.okved = ok.code
WHERE t.row_num <= 7
GROUP BY t.inn", $inn, $period, $period, $period, $period);
        } else {
            $dataRows = $db->getRow("SELECT
    t.inn,
    MAX(m.name) AS name,
    MAX(m.oktmo) AS oktmo,
    MAX(m.region) AS region,
    MAX(m.kno) AS kno,
    MAX(Concat(ok.code, ' - ', ok.name)) AS okved,
    MAX(m.avr_headcnt) AS avr_headcnt,
    MAX(m.avr_headcnt_2024) AS avr_headcnt_2024,
    MAX(m.avr_headcnt_prev_year) AS avr_headcnt_prev_year,
    MAX(m.avr_headcnt_prev_prev_year) AS avr_headcnt_prev_prev_year,
    MAX(m.revenue_current_2024) AS revenue_current_2024,
    MAX(m.revenue) AS revenue,
    MAX(m.revenue_prev_year) AS revenue_prev_year,
    MAX(m.revenue_prev_prev_year) AS revenue_prev_prev_year,
    MAX(m.address) AS address,
    MAX(t.period) AS period,
    MAX(per.is_active) AS is_active,

    MAX(CASE WHEN t.row_num = 1 THEN saldo END) AS saldo_1,
    MAX(CASE WHEN t.row_num = 1 THEN knsum END) AS knsum_1,
    MAX(CASE WHEN t.row_num = 1 THEN sum_date END) AS sum_date_1,

    MAX(CASE WHEN t.row_num = 2 THEN saldo END) AS saldo_2,
    MAX(CASE WHEN t.row_num = 2 THEN knsum END) AS knsum_2,
    MAX(CASE WHEN t.row_num = 2 THEN sum_date END) AS sum_date_2,

    MAX(CASE WHEN t.row_num = 3 THEN saldo END) AS saldo_3,
    MAX(CASE WHEN t.row_num = 3 THEN knsum END) AS knsum_3,
    MAX(CASE WHEN t.row_num = 3 THEN sum_date END) AS sum_date_3,

    MAX(CASE WHEN t.row_num = 4 THEN saldo END) AS saldo_4,
    MAX(CASE WHEN t.row_num = 4 THEN knsum END) AS knsum_4,
    MAX(CASE WHEN t.row_num = 4 THEN sum_date END) AS sum_date_4,

    MAX(CASE WHEN t.row_num = 5 THEN saldo END) AS saldo_5,
    MAX(CASE WHEN t.row_num = 5 THEN knsum END) AS knsum_5,
    MAX(CASE WHEN t.row_num = 5 THEN sum_date END) AS sum_date_5,

    MAX(CASE WHEN t.row_num = 6 THEN saldo END) AS saldo_6,
    MAX(CASE WHEN t.row_num = 6 THEN knsum END) AS knsum_6,
    MAX(CASE WHEN t.row_num = 6 THEN sum_date END) AS sum_date_6,

    MAX(c.com_date) AS com_date,
    MAX(c.com_events) AS com_events,
    MAX(c.action_date) AS action_date,
    MAX(c.comment) AS comment,
    MAX(e.events) AS events,
    MAX(e.measures) AS measures,
    MAX(e.administration) AS administration,
    MAX(e.action_date) AS event_action_date

FROM (
    SELECT inn, saldo, knsum, sum_date, period,
           ROW_NUMBER() OVER (PARTITION BY inn ORDER BY sum_date DESC) AS row_num
    FROM `saldo`
    WHERE inn = ?s AND period = ?s
) AS t
LEFT JOIN (SELECT id, is_active FROM periods) AS per ON t.period = per.id
LEFT JOIN (SELECT * FROM meta WHERE period = ?s) AS m ON t.inn = m.inn
LEFT JOIN (
    SELECT id, inn, events, measures, administration, action_date,
           ROW_NUMBER() OVER (PARTITION BY inn ORDER BY action_date DESC) AS rne
    FROM events
    WHERE period = ?s
) AS e ON t.inn = e.inn AND e.rne = 1
LEFT JOIN (
    SELECT id, inn, com_date, com_events, action_date, comment,
           ROW_NUMBER() OVER (PARTITION BY inn ORDER BY action_date DESC) AS rnc
    FROM commissions
    WHERE period = ?s
) AS c ON t.inn = c.inn AND c.rnc = 1
LEFT JOIN okved AS ok ON m.okved = ok.code
WHERE t.row_num <= 6
GROUP BY t.inn", $inn, $period, $period, $period, $period);
        }
        # Получим сумму долгов сотрудников
        $workersDebt = $db->getRow("SELECT count(id) as workersWithDebt,org_inn, SUM(emp_saldo) AS total_emp_saldo FROM `employees` where org_inn = ?s", $inn);
        $property = $db->getRow("SELECT count_transport, count_ground, count_nedvizh FROM `property` where inn = ?s and period = ?s", $inn, $period);
        $measures = $db->getRow("SELECT is_requirement, is_result_46, resolution_47_count, resolution_47_debt, zvsp_count, zvsp_debt FROM measures WHERE inn = ?s and period = ?s", $inn, $period);
        // d($property);
        $dataRows['workersWithDebt'] = $workersDebt['workersWithDebt'];
        $dataRows['workersDebt'] = $workersDebt['total_emp_saldo'];
        $dataRows['property'] = $property;
        $dataRows['measure'] = $measures;

    } else {
        jsonResponse(false, "Нет доступа.");
    }
    if (empty($dataRows)) {
        jsonResponse(false, "Нет данных.");
    } else {
        jsonResponse(true, "", $dataRows);
    }
