<?php
session_start();
require_once '../config.php';
require_once '../k.phar';
require_once('../SimpleXLSXGen.php');

ini_set('display_errors', 1);
error_reporting(E_ALL & ~E_DEPRECATED);



use Shuchkin\SimpleXLSXGen;

    $inn = $_GET['inn'] ?? null;

    // Validate the input
    if (empty($inn)) {
        jsonResponse(false, 'Не передан ИНН.');
    }
    $period = $_GET['period'] === "null" ? null : $_GET['period'];

    // Query for the action data
    $actionData = $db->getAll("SELECT
                                actions.id AS action_id,
                                date,
                                user_id,
                                action,
                                users.username FROM actions 
                                LEFT JOIN users ON actions.user_id = users.id 
                                WHERE inn = ?s AND period = ?s", $inn, $period);


    if (empty($actionData)) {
        jsonResponse(false, "Изменения еще не вносились");
    } else {
        jsonResponse(true, "", $actionData);
    }