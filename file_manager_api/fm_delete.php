<?php
session_start();
require_once('../config.php');
require_once('../k.phar');

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $fileId = $_GET['id'];
    $period = $_GET['period'];
    try {
        $filename = $db->getRow("SELECT * FROM files WHERE `id` = ?i", $fileId);
        $region = $db->getRow("SELECT region FROM meta WHERE period = (SELECT id FROM periods WHERE is_active = 1) AND inn = ?s", $filename['inn']);

        $db->query("DELETE FROM `files` WHERE `id` = ?i", $fileId);

        // Получаем значения текущенго квартала
        $quartal = $db->getRow("SELECT * FROM periods WHERE `id` = ?s", $period);

        $qurtalDir = $quartal["quartal"] . "-" . $quartal["year"];

        // Удаление файла с сервера
        $filePath = '../uploads/' . $qurtalDir . '/' . $region["region"] . '/' . $filename['new_filename'];
        $filePathUploads = '../uploads/' . $filename['new_filename'];
        if (file_exists($filePath)) {
            unlink($filePath);
        } else {
            if (file_exists($filePathUploads)) {
                unlink($filePathUploads);
                exit;
            }
        }
        jsonResponse(true, '');
    } catch (\Throwable $th) {
        jsonResponse(false, $th->getMessage());
    }
}
