<?php
session_start();
require_once '../config.php';
require_once '../k.phar';
require_once('../SimpleXLSXGen.php');

ini_set('display_errors', 1);
error_reporting(E_ALL & ~E_DEPRECATED);



use Shuchkin\SimpleXLSXGen;

    $user = $_GET['user'] ?? null;
    $period = $_GET['period'] ?? null;

    // Validate the input
    if (empty($user)) {
        jsonResponse(false, 'Нет ключа.');
    }
    // Query for the user data
    $userdata = $db->getRow("SELECT id,username,isAdmin,region FROM users WHERE `key`=?s", $user);

    if (empty($userdata)) {
        jsonResponse(false, "Не найден пользователь.");
    }

    if (empty($period)) {
        $period = $db->getOne("SELECT
                periods.id
            FROM
                periods
            WHERE
                periods.is_active = 1
        ");
    }

    if ($userdata['isAdmin'] == 1) {
        $data = $db->getAll("SELECT
                distinct saldo.sum_date as saldo_date
            FROM 
                saldo
            WHERE
                saldo.sum_date in (SELECT
                                        MIN(saldo.sum_date)
                                    FROM
                                        saldo
                                    WHERE
                                        saldo.period = ?s
                                    GROUP BY
                                        MONTH(saldo.sum_date)
                                    )
            AND
                saldo.period = ?s
        ", $period, $period);
    } else {
        jsonResponse(false, "Нет доступа.");
    }
    if (empty($data)) {
        jsonResponse(false, "Нет данных.");
    } else {
        jsonResponse(true, "", $data);
    }
