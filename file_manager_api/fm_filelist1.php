<?php
session_start();
require_once('../config.php');
require_once('../k.phar');
if (is_empty($_SESSION['top-debts'])) {
    exit;
}
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $inn = $_GET['inn'];
    $period = $_GET['period'];

    try {
        $files = $db->getAll("SELECT * FROM files WHERE inn = ?s AND period = ?s", $inn, $period);
        if (!is_empty($files)) {
            jsonResponse(true, "", $files);
        } else {
            jsonResponse(true, "No files.", $files);
        }
    } catch (\Throwable $th) {
        # TODO
        # Обработка ошибок
    }
}
 