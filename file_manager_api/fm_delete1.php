<?php
session_start();
require_once('../config.php');
require_once('../k.phar');

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $fileId = $_GET['id'];
    $period = $_GET['period'];
    try {
        $filename = $db->getRow("SELECT * FROM files WHERE `id` = ?i", $fileId);
        $db->query("DELETE FROM `files` WHERE `id` = ?i", $fileId);

        // Получаем значения текущенго квартала
        $quartal = $db->getRow("SELECT * FROM periods WHERE `id` = ?s", $period);

        $qurtalDir = $quartal["quartal"] . "-" . $quartal["year"];

        // Удаление файла с сервера
        $filePath = '../uploads/' . $qurtalDir . '/' . $filename['new_filename'];
        if (file_exists($filePath)) {
            unlink($filePath);
        }
        jsonResponse(true, '');
    } catch (\Throwable $th) {
        jsonResponse(false, $th->getMessage());
    }
}
