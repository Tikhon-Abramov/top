<?php
session_start();
require_once '../config.php';
require_once '../k.phar';
require_once('../SimpleXLSXGen.php');

ini_set('display_errors', 1);
error_reporting(E_ALL & ~E_DEPRECATED);



use Shuchkin\SimpleXLSXGen;

    $user = $_GET['user'] ?? null;

    $region = $_GET['region'] === "null" ? null : $_GET['region'];
    $period = $_GET['period'] === "null" ? null : $_GET['period'];

    if (empty($user)) {
        jsonResponse(false, 'Нет ключа.');
    }

    $userdata = $db->getRow("SELECT id,username,isAdmin,region from users where `key`=?s", $user);
    if (!empty($userdata)) {

        if (empty($region)) {
            $regionUser = $db->getOne("SELECT region FROM users WHERE `key`= ?s", $user);
        } else {
            $regionUser = $region;
        }

        if (empty($period)) {
            $period = $db->getOne("SELECT id FROM periods where is_active = 1");
        } else {
            $period = $period;
        }

        $data = $db->getRow("WITH 
    m_np AS (
        SELECT
            m.inn,
            m.region
        FROM
            meta m
        WHERE
            period = ?s
        AND 
            region = ?s
    ),

    saldo_np AS (
        SELECT
            s.inn,
            s.saldo,
            s.sum_date
        FROM
            saldo s
        WHERE 
            period = ?s
    ),

    emp_stats AS (
        SELECT
            es.inn_org AS inn,
            es.cnt_debt_emp,
            es.sum_debt_emp,
            es.debt_date
        FROM
            emp_stat es
        WHERE 
            period = ?s
    ),

    comm_states AS (
        SELECT 
            inn,
            com_date,
            com_events
        FROM
        (
            SELECT
                *,
                ROW_NUMBER() OVER(PARTITION BY inn ORDER BY action_date DESC) AS r
            FROM
                commissions c
            WHERE
                period = ?s
        ) AS sub1
        WHERE
            r = 1
    )

    SELECT
        MAX(r.regionName) AS regionName,
        COUNT(mnp.inn) AS cnt_np,
        ROUND(SUM(snp2.saldo)/1000000, 2) AS saldo_new,
        ROUND(SUM(snp1.saldo)/1000000, 2) AS saldo_old,
        SUM(CASE WHEN cs.com_events = 'Комиссия проведена' THEN 1 ELSE 0 END) AS cnt_com,
        SUM(es.cnt_debt_emp) AS cnt_debt_emp,
        ROUND(SUM(es.sum_debt_emp)/1000000, 2) AS sum_debt_emp
    FROM
        m_np AS mnp
    LEFT JOIN 
        regions r ON mnp.region = r.regionCode
    LEFT JOIN
        saldo_np snp1 ON mnp.inn = snp1.inn AND snp1.sum_date = (SELECT MIN(sum_date) FROM saldo_np)
    LEFT JOIN
        saldo_np snp2 ON mnp.inn = snp2.inn AND snp2.sum_date = (SELECT MAX(sum_date) FROM saldo_np)
    LEFT JOIN
        emp_stats es ON mnp.inn = es.inn AND es.debt_date = (SELECT MAX(debt_date) FROM emp_stats)
    LEFT JOIN
        comm_states cs ON mnp.inn = cs.inn
    GROUP BY
        mnp.region", $period, $regionUser, $period, $period, $period);


        if (is_empty($data)) {
            jsonResponse(false, "Нет данных.");
        }
        jsonResponse(true, "", $data);
    }