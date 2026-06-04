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

    if (!empty($_GET['period'])) {
        $period = $_GET['period'];
    } else {
        $period = $db->getOne("
            SELECT periods.id
            FROM periods
            WHERE periods.is_active = 1
        ");
    }

    if (empty($period)) {
        throw new Exception('Не удалось определить период.');
    }

    if (!empty($_GET['date'])) {
        $saldo_sum_date = $_GET['date'];
    } else {
        $saldo_sum_date = $db->getOne("
            SELECT MAX(saldo.sum_date) AS saldo_date
            FROM saldo
            WHERE saldo.sum_date IN (
                SELECT MIN(saldo.sum_date)
                FROM saldo
                WHERE saldo.period = (
                    SELECT periods.id
                    FROM periods
                    WHERE periods.is_active = 1
                )
                GROUP BY MONTH(saldo.sum_date)
            )
            AND saldo.period = (
                SELECT periods.id
                FROM periods
                WHERE periods.is_active = 1
            )
        ");
    }

    if (empty($saldo_sum_date)) {
        throw new Exception('Не удалось определить дату отчета.');
    }

    $date_parts = explode('-', $saldo_sum_date);
    if (count($date_parts) !== 3) {
        throw new Exception('Некорректная дата отчета.');
    }

    $com_action_date = $date_parts[0] . '-' . $date_parts[1] . '-03';

    $period_start = $db->getOne("SELECT quartal_start FROM periods WHERE id = ?s", $period);
    if (empty($period_start)) {
        throw new Exception('Не удалось определить начало периода.');
    }

    $first_day_month_action_date = $com_action_date;
    $selected_month = $date_parts[1];
    $period_start_month = explode('-', $period_start)[1] ?? null;

    $debt_date_selected_month = $db->getOne(
        "SELECT MIN(DISTINCT debt_date) FROM emp_stat WHERE MONTH(debt_date) = ?s AND period = ?s",
        $selected_month,
        $period
    );

    $debt_date_start_period_month = $db->getOne(
        "SELECT MIN(DISTINCT debt_date) FROM emp_stat WHERE MONTH(debt_date) = ?s AND period = ?s",
        $period_start_month,
        $period
    );

    $data = $db->getAll(
        "WITH m_np AS (
            SELECT
                m.inn,
                m.region
            FROM meta m
            WHERE period = ?s
        ),
        saldo_np AS (
            SELECT
                s.inn,
                s.saldo,
                s.sum_date
            FROM saldo s
            WHERE period = ?s
        ),
        min_sum_date AS (
            SELECT MIN(sum_date) AS min_dt
            FROM saldo_np
        ),
        emp_stats AS (
            SELECT
                es.inn_org AS inn,
                es.cnt_debt_emp,
                es.sum_debt_emp,
                es.debt_date
            FROM emp_stat es
            WHERE period = ?s
        ),
        comm_states AS (
            SELECT
                inn,
                com_date,
                com_events
            FROM (
                SELECT
                    *,
                    ROW_NUMBER() OVER (PARTITION BY inn ORDER BY action_date DESC) AS r
                FROM commissions c
                WHERE period = ?s
                  AND action_date < ?s
            ) AS sub1
            WHERE r = 1
        ),
        events_satus AS (
            SELECT
                inn,
                events,
                measures,
                administration
            FROM (
                SELECT
                    *,
                    ROW_NUMBER() OVER (PARTITION BY inn ORDER BY action_date DESC) AS r
                FROM events e
                WHERE period = ?s
                  AND action_date < ?s
            ) AS sub1
            WHERE r = 1
        ),
        files_stats AS (
            SELECT
                inn,
                MAX(original_filename) AS original_filename
            FROM top_debtors.files
            WHERE period = ?s
              AND uploaded_at < ?s
            GROUP BY inn
        )
        SELECT
            ggg.g1,
            ggg.g2,
            ggg.g3,
            ggg.g4,
            ggg.g3_1,
            ggg.g4_1,
            ggg.g5,
            ggg.g6,
            ggg.g9 + ggg.g13 AS g7,
            ggg.g10 + ggg.g14 AS g8,
            ggg.g9,
            ggg.g10,
            ggg.g11,
            ggg.g12,
            ggg.g13,
            ggg.g14,
            ggg.g15,
            ggg.g16,
            ggg.g17,
            ggg.g18,
            ggg.g19,
            ggg.g20,
            ggg.g19_1,
            ggg.g20_1,
            ROUND(IFNULL((ggg.g9 + ggg.g15) / NULLIF((ggg.g3 - ggg.g5), 0) * 100, 0), 2) AS g21,
            ROUND(IFNULL((ggg.g10 + ggg.g16) / NULLIF((ggg.g4 - ggg.g6), 0) * 100, 0), 2) AS g22,
            ROUND(IFNULL((ggg.g19) / NULLIF((ggg.g3 - ggg.g5), 0) * 100, 0), 2) AS g23,
            ROUND(IFNULL((ggg.g20) / NULLIF((ggg.g4 - ggg.g6), 0) * 100, 0), 2) AS g24,
            ROUND(IFNULL((ggg.g17) / NULLIF((ggg.g9 + ggg.g13), 0), 0), 2) AS g25,
            ROUND(IFNULL((ggg.g18) / NULLIF((ggg.g10 + ggg.g14), 0), 0), 2) AS g26,
            ROUND(IFNULL((ggg.g19_1) / NULLIF((ggg.g3_1), 0), 0), 2) AS g27,
            ROUND(IFNULL((ggg.g20_1) / NULLIF((ggg.g4_1), 0), 0), 2) AS g28
        FROM (
            SELECT
                region AS g1,
                sonoName AS g2,
                COUNT(inn) AS g3,
                SUM(saldo_q) AS g4,
                SUM(cnt_debt_emp_q) AS g3_1,
                SUM(sum_debt_emp_q) AS g4_1,
                SUM(CASE WHEN com_events = 'Не требуется проведение комиссии' AND saldo_current = 0.00 THEN 1 ELSE 0 END) AS g5,
                SUM(CASE WHEN com_events = 'Не требуется проведение комиссии' AND saldo_current = 0.00 THEN saldo_q ELSE 0.00 END) AS g6,
                SUM(CASE WHEN com_events = 'Комиссия проведена' AND com_date BETWEEN ?s AND ?s THEN 1 ELSE 0 END) AS g9,
                SUM(CASE WHEN com_events = 'Комиссия проведена' AND com_date BETWEEN ?s AND ?s THEN saldo_current ELSE 0.00 END) AS g10,
                SUM(CASE WHEN com_events = 'Комиссия проведена' AND com_date BETWEEN ?s AND ?s AND saldo_current = 0.00 THEN 1 ELSE 0 END) AS g11,
                SUM(CASE WHEN com_events = 'Комиссия проведена' AND com_date BETWEEN ?s AND ?s AND saldo_current = 0.00 THEN saldo_q ELSE 0.00 END) AS g12,
                SUM(CASE WHEN com_events = 'Неявка на комиссию' AND com_date BETWEEN ?s AND ?s THEN 1 ELSE 0 END) AS g13,
                SUM(CASE WHEN com_events = 'Неявка на комиссию' AND com_date BETWEEN ?s AND ?s THEN saldo_current ELSE 0.00 END) AS g14,
                SUM(CASE WHEN com_events = 'Неявка на комиссию' AND com_date BETWEEN ?s AND ?s AND saldo_current = 0.00 THEN 1 ELSE 0 END) AS g15,
                SUM(CASE WHEN com_events = 'Неявка на комиссию' AND com_date BETWEEN ?s AND ?s AND saldo_current = 0.00 THEN saldo_q ELSE 0.00 END) AS g16,
                SUM(CASE WHEN com_events = 'Комиссия проведена' AND com_date BETWEEN ?s AND ?s AND ofl IS NULL THEN 1 ELSE 0 END) AS g17,
                SUM(CASE WHEN com_events = 'Комиссия проведена' AND com_date BETWEEN ?s AND ?s AND ofl IS NULL THEN saldo_current ELSE 0.00 END) AS g18,
                SUM(CASE WHEN saldo_current > 0.00 THEN 1 ELSE 0 END) AS g19,
                SUM(CASE WHEN saldo_current > 0.00 THEN saldo_current ELSE 0.00 END) AS g20,
                SUM(cnt_debt_emp_cur) AS g20_1,
                SUM(sum_debt_emp_cur) AS g19_1
            FROM (
                SELECT
                    r.sonoName,
                    mnp.*,
                    snp.saldo AS saldo_current,
                    snp2.saldo AS saldo_q,
                    es.sum_debt_emp AS cnt_debt_emp_cur,
                    es.cnt_debt_emp AS sum_debt_emp_cur,
                    es2.cnt_debt_emp AS cnt_debt_emp_q,
                    es2.sum_debt_emp AS sum_debt_emp_q,
                    cs.com_events,
                    cs.com_date,
                    f.original_filename AS ofl
                FROM m_np mnp
                LEFT JOIN saldo_np snp
                    ON mnp.inn = snp.inn
                   AND snp.sum_date = ?s
                LEFT JOIN saldo_np snp2
                    ON mnp.inn = snp2.inn
                   AND snp2.sum_date = (SELECT min_dt FROM min_sum_date)
                LEFT JOIN emp_stats es
                    ON mnp.inn = es.inn
                   AND es.debt_date = ?s
                LEFT JOIN emp_stats es2
                    ON mnp.inn = es2.inn
                   AND es2.debt_date = ?s
                LEFT JOIN comm_states cs
                    ON mnp.inn = cs.inn
                LEFT JOIN files_stats f
                    ON mnp.inn = f.inn
                LEFT JOIN regions r
                    ON mnp.region = r.regionCode
            ) AS sub1
            GROUP BY region, sonoName
            ORDER BY region
        ) AS ggg",
        $period,
        $period,
        $period,
        $period,
        $com_action_date,
        $period,
        $com_action_date,
        $period,
        $com_action_date,
        $period_start,
        $first_day_month_action_date,
        $period_start,
        $first_day_month_action_date,
        $period_start,
        $first_day_month_action_date,
        $period_start,
        $first_day_month_action_date,
        $period_start,
        $first_day_month_action_date,
        $period_start,
        $first_day_month_action_date,
        $period_start,
        $first_day_month_action_date,
        $period_start,
        $first_day_month_action_date,
        $period_start,
        $first_day_month_action_date,
        $period_start,
        $first_day_month_action_date,
        $saldo_sum_date,
        $debt_date_selected_month,
        $debt_date_start_period_month
    );

    $header = [
        '1',
        '2',
        '3',
        '4',
        '3_1',
        '4_1',
        '5',
        '6',
        '7',
        '8',
        '9',
        '10',
        '11',
        '12',
        '13',
        '14',
        '15',
        '16',
        '17',
        '18',
        '19',
        '20',
        '19_1',
        '20_1',
        '21',
        '22',
        '23',
        '24',
        '25',
        '26',
        '27',
        '28'
    ];

    $dataWithHeader = array_merge([$header], $data);

    $xlsx = SimpleXLSXGen::fromArray($dataWithHeader);

    $filename = 'commissions_stats_all_regions_' . date('Y-m-d_H-i-s') . '.xlsx';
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