<?php
session_start();
require_once '../config.php';
require_once '../k.phar';
require_once('../SimpleXLSXGen.php');

ini_set('display_errors', 1);
error_reporting(E_ALL & ~E_DEPRECATED);

use Shuchkin\SimpleXLSXGen;

    $user = $_GET['user'] ?? null;

    if (empty($user)) {
        exit(json_encode(['success' => false, 'message' => 'Нет ключа.']));
    }

    $userdata = $db->getRow("SELECT id,username,isAdmin,region from users where `key`=?s", $user);
    if (!is_empty($userdata)) {
        // $periods = $db->getAll("SELECT * FROM periods order by is_active DESC");
        $periods = $db->getAll("SELECT DISTINCT
                                    (m.period), p.*
                                FROM
                                    meta AS m
                                JOIN
                                    periods AS p ON m.period = p.id
                                ORDER BY p.is_active DESC,
                                m.period desc");
        exit(json_encode(['success' => true, 'data' => $periods]));
    } else {
        exit(json_encode(['success' => false, 'message' => "Не найден пользователь."]));
    }
