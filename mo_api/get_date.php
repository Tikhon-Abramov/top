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


    $regions = $db->getOne("SELECT MAX(orgs.debt_date) as date FROM mo_organisations as orgs");
    exit(json_encode(['success' => true, 'date' => $regions]));