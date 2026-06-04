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

    $dataAll = $db->getAll("
        WITH sel_reg AS (
            SELECT
                mo.*,
                okt.name AS oktmo_name
            FROM mo_organisations mo
            LEFT JOIN (
                SELECT *
                FROM oktmo
                WHERE period = 3
            ) AS okt ON mo.oktmo_tl = okt.code
            WHERE debt_date = (
                SELECT MAX(debt_date)
                FROM mo_organisations
            )
        )
        SELECT
            MAX(sel_reg.region) AS region,
            sel_reg.oktmo_tl,
            MAX(sel_reg.oktmo_name) AS oktmo_name,
            COUNT(sel_reg.inn) AS moorgcnt,
            SUM(sel_reg.avr_headcnt) AS moempcntall,
            SUM(sel_reg.cnt_debt_emp) AS moempdebtall,
            SUM(sel_reg.cnt_debt_emp) / NULLIF(SUM(sel_reg.avr_headcnt), 0) AS percentdebt,
            SUM(sel_reg.sum_debt_emp) AS moempsaldoall,
            SUM(sel_reg.sum_debt_emp) / NULLIF(SUM(sel_reg.cnt_debt_emp), 0) AS averagecheck
        FROM sel_reg
        GROUP BY sel_reg.oktmo_tl
        ORDER BY region
    ");

    $dataBo = $db->getAll("
        WITH sel_reg AS (
            SELECT
                mo.*,
                okt.name AS oktmo_name
            FROM mo_organisations mo
            LEFT JOIN (
                SELECT *
                FROM oktmo
                WHERE period = 3
            ) AS okt ON mo.oktmo_tl = okt.code
            WHERE debt_date = (
                SELECT MAX(debt_date)
                FROM mo_organisations
            )
            AND is_budget = 1
        )
        SELECT
            MAX(sel_reg.region) AS region,
            sel_reg.oktmo_tl,
            MAX(sel_reg.oktmo_name) AS oktmo_name,
            COUNT(sel_reg.inn) AS moorgcnt,
            SUM(sel_reg.avr_headcnt) AS moempcntall,
            SUM(sel_reg.cnt_debt_emp) AS moempdebtall,
            SUM(sel_reg.cnt_debt_emp) / NULLIF(SUM(sel_reg.avr_headcnt), 0) AS percentdebt,
            SUM(sel_reg.sum_debt_emp) AS moempsaldoall,
            SUM(sel_reg.sum_debt_emp) / NULLIF(SUM(sel_reg.cnt_debt_emp), 0) AS averagecheck
        FROM sel_reg
        GROUP BY sel_reg.oktmo_tl
        ORDER BY region
    ");

    $dataBo100 = $db->getAll("
        WITH sel_reg AS (
            SELECT
                mo.*,
                okt.name AS oktmo_name
            FROM mo_organisations mo
            LEFT JOIN (
                SELECT *
                FROM oktmo
                WHERE period = 3
            ) AS okt ON mo.oktmo_tl = okt.code
            WHERE debt_date = (
                SELECT MAX(debt_date)
                FROM mo_organisations
            )
            AND is_budget = 1
            AND avr_headcnt >= 100
        )
        SELECT
            MAX(sel_reg.region) AS region,
            sel_reg.oktmo_tl,
            MAX(sel_reg.oktmo_name) AS oktmo_name,
            COUNT(sel_reg.inn) AS moorgcnt,
            SUM(sel_reg.avr_headcnt) AS moempcntall,
            SUM(sel_reg.cnt_debt_emp) AS moempdebtall,
            SUM(sel_reg.cnt_debt_emp) / NULLIF(SUM(sel_reg.avr_headcnt), 0) AS percentdebt,
            SUM(sel_reg.sum_debt_emp) AS moempsaldoall,
            SUM(sel_reg.sum_debt_emp) / NULLIF(SUM(sel_reg.cnt_debt_emp), 0) AS averagecheck
        FROM sel_reg
        GROUP BY sel_reg.oktmo_tl
        ORDER BY region
    ");

    $dataAll100 = $db->getAll("
        WITH sel_reg AS (
            SELECT
                mo.*,
                okt.name AS oktmo_name
            FROM mo_organisations mo
            LEFT JOIN (
                SELECT *
                FROM oktmo
                WHERE period = 3
            ) AS okt ON mo.oktmo_tl = okt.code
            WHERE debt_date = (
                SELECT MAX(debt_date)
                FROM mo_organisations
            )
            AND avr_headcnt >= 100
        )
        SELECT
            MAX(sel_reg.region) AS region,
            sel_reg.oktmo_tl,
            MAX(sel_reg.oktmo_name) AS oktmo_name,
            COUNT(sel_reg.inn) AS moorgcnt,
            SUM(sel_reg.avr_headcnt) AS moempcntall,
            SUM(sel_reg.cnt_debt_emp) AS moempdebtall,
            SUM(sel_reg.cnt_debt_emp) / NULLIF(SUM(sel_reg.avr_headcnt), 0) AS percentdebt,
            SUM(sel_reg.sum_debt_emp) AS moempsaldoall,
            SUM(sel_reg.sum_debt_emp) / NULLIF(SUM(sel_reg.cnt_debt_emp), 0) AS averagecheck
        FROM sel_reg
        GROUP BY sel_reg.oktmo_tl
        ORDER BY region
    ");

    $dataNotBo = $db->getAll("
        WITH sel_reg AS (
            SELECT
                mo.*,
                okt.name AS oktmo_name
            FROM mo_organisations mo
            LEFT JOIN (
                SELECT *
                FROM oktmo
                WHERE period = 3
            ) AS okt ON mo.oktmo_tl = okt.code
            WHERE debt_date = (
                SELECT MAX(debt_date)
                FROM mo_organisations
            )
            AND is_budget = 0
        )
        SELECT
            MAX(sel_reg.region) AS region,
            sel_reg.oktmo_tl,
            MAX(sel_reg.oktmo_name) AS oktmo_name,
            COUNT(sel_reg.inn) AS moorgcnt,
            SUM(sel_reg.avr_headcnt) AS moempcntall,
            SUM(sel_reg.cnt_debt_emp) AS moempdebtall,
            SUM(sel_reg.cnt_debt_emp) / NULLIF(SUM(sel_reg.avr_headcnt), 0) AS percentdebt,
            SUM(sel_reg.sum_debt_emp) AS moempsaldoall,
            SUM(sel_reg.sum_debt_emp) / NULLIF(SUM(sel_reg.cnt_debt_emp), 0) AS averagecheck
        FROM sel_reg
        GROUP BY sel_reg.oktmo_tl
        ORDER BY region
    ");

    $header = [
        'Регион',
        'ОКТМО',
        'Наименвоание ОКТМО',
        'Кол-во организаций',
        'Кол-во сотрудников',
        'Кол-во должников',
        'Соотношение, %',
        'Отриацательное сальдо ЕНС',
        'Средний чек'
    ];

    for ($i = 0; $i < count($dataAll); $i++) {
        foreach ($dataAll[$i] as $key => $value) {
            if ($key === 'percentdebt' && $value !== null) {
                $dataAll[$i][$key] = round($value * 100, 2);
            }

            if ($key === 'averagecheck' && $value !== null) {
                $dataAll[$i][$key] = round($value, 2);
            }
        }
    }

    for ($i = 0; $i < count($dataBo); $i++) {
        foreach ($dataBo[$i] as $key => $value) {
            if ($key === 'percentdebt' && $value !== null) {
                $dataBo[$i][$key] = round($value * 100, 2);
            }

            if ($key === 'averagecheck' && $value !== null) {
                $dataBo[$i][$key] = round($value, 2);
            }
        }
    }

    for ($i = 0; $i < count($dataBo100); $i++) {
        foreach ($dataBo100[$i] as $key => $value) {
            if ($key === 'percentdebt' && $value !== null) {
                $dataBo100[$i][$key] = round($value * 100, 2);
            }

            if ($key === 'averagecheck' && $value !== null) {
                $dataBo100[$i][$key] = round($value, 2);
            }
        }
    }

    for ($i = 0; $i < count($dataAll100); $i++) {
        foreach ($dataAll100[$i] as $key => $value) {
            if ($key === 'percentdebt' && $value !== null) {
                $dataAll100[$i][$key] = round($value * 100, 2);
            }

            if ($key === 'averagecheck' && $value !== null) {
                $dataAll100[$i][$key] = round($value, 2);
            }
        }
    }

    for ($i = 0; $i < count($dataNotBo); $i++) {
        foreach ($dataNotBo[$i] as $key => $value) {
            if ($key === 'percentdebt' && $value !== null) {
                $dataNotBo[$i][$key] = round($value * 100, 2);
            }

            if ($key === 'averagecheck' && $value !== null) {
                $dataNotBo[$i][$key] = round($value, 2);
            }
        }
    }

    $dataWithHeaderAll = array_merge([$header], $dataAll);
    $dataWithHeaderBo = array_merge([$header], $dataBo);
    $dataWithHeaderBo100 = array_merge([$header], $dataBo100);
    $dataWithHeaderAll100 = array_merge([$header], $dataAll100);
    $dataWithHeaderNotBo = array_merge([$header], $dataNotBo);

    $xlsx = new SimpleXLSXGen();
    $xlsx->addSheet($dataWithHeaderAll, 'Все');
    $xlsx->addSheet($dataWithHeaderBo, 'Все БО');
    $xlsx->addSheet($dataWithHeaderBo100, 'БО > 100');
    $xlsx->addSheet($dataWithHeaderAll100, 'Все > 100');
    $xlsx->addSheet($dataWithHeaderNotBo, 'Не БО');

    $filename = 'report_by_oktmo_' . date('Y-m-d_H-i-s') . '.xlsx';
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