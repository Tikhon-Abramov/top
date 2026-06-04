<?php
session_start();
require_once('../config.php');
require_once('../k.phar');

if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['id'])) {
    $fileId = $_GET['id'];
    $period = $_GET['period'];
    try {
        $row = $db->getRow("SELECT new_filename, original_filename FROM files WHERE id = ?i", $fileId);
        
        if ($row) {
            $filename = $row['new_filename'];
            $original_filename = $row['original_filename'];
            // Получаем значения текущенго квартала
            $quartal = $db->getRow("SELECT * FROM periods WHERE `id` = ?s", $period);

            $qurtalDir = $quartal["quartal"] . "-" . $quartal["year"];

            $filePath = '../uploads/' . $qurtalDir . '/' . $filename;
            $filePathUploads = '../uploads/' . $filename;
            if (file_exists($filePath)) {
                header('Content-Type: application/pdf');
                header('Content-Disposition: attachment; filename="' . $original_filename . '"');
                readfile($filePath);
                exit;
            } else {
                if (file_exists($filePathUploads)) {
                    header('Content-Type: application/pdf');
                    header('Content-Disposition: attachment; filename="' . $original_filename . '"');
                    readfile($filePathUploads);
                    exit;
                } else {
                    die('Файл не найден 1.');
                }
            }
        } else {
            die('Файл не найден 2.');
        }
    } catch (\Throwable $th) {
        // TODO: Обработка ошибок
        die('Ошибка запроса к базе данных.');
    }
}
