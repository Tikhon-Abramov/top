<?php
session_start();
require_once('../config.php');
require_once('../k.phar');


$screenWidth = isset($_POST['width']) ? $_POST['width'] : 'Неизвестно';
$screenHeight = isset($_POST['height']) ? $_POST['height'] : 'Неизвестно';

/**
 * Пытаемся отловить ошибку
 */
function logMessage($message, $file = null, $width = null, $height = null, $exception = null)
{
    $timeStamp = date('Y-m-d H:i:s');
    $browserInfo = $_SERVER['HTTP_USER_AGENT'];
    $metaInfo = '';

    if (is_array($file) && isset($file['name'], $file['size'], $file['type'])) {
        $metaInfo .= "Оригинальное название файла: " . $file['name'] . ", ";
        $metaInfo .= "Размер файла: " . $file['size'] . " [байты], ";
        $metaInfo .= "Тип файла: " . $file['type'] . ". ";
    }

    $metaInfo .= "Разрешение экрана: {$width}x{$height}, ";
    $metaInfo .= "Браузер: $browserInfo";
    if ($exception) {
        $metaInfo .= "\nException: " . $exception->getMessage();
        $metaInfo .= "\nStack trace:\n" . $exception->getTraceAsString();
    }

    file_put_contents('../uploads.log', "[$timeStamp] $message $metaInfo\n", FILE_APPEND);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $inn = $_POST['inn'];

        $file = $_FILES['file'];

        // Получаем значения текущенго квартала
        $quartal = $db->getRow("SELECT * FROM periods WHERE `is_active` = 1");
        $region = $db->getRow("SELECT region FROM meta WHERE period = (SELECT id FROM periods WHERE is_active = 1) AND inn = ?s", $inn);

        $qurtalDir = $quartal["quartal"] . "-" . $quartal["year"];

        $uploadDirectory = '../uploads/' . $qurtalDir . '/' . $region["region"] . '/';

        if (!file_exists($uploadDirectory)) {
            mkdir($uploadDirectory, 0777, true);
        }

 
        // Получим расширение файла
        $fileExtension = pathinfo($file['name'], PATHINFO_EXTENSION);

        // Генерируем уникальное имя файла
        $randomFileName = uniqid(rand(), true) . "." . $fileExtension;

        $targetPath = $uploadDirectory . $randomFileName;

        $result = move_uploaded_file($file['tmp_name'], $targetPath);

        if ($result) {
            # При успешной загрузке зальем в БД информацию о файле
            logMessage("Файл для $inn загружен, записываем в БД...", $file, $screenWidth, $screenHeight);

            $db->query("INSERT INTO files (original_filename, new_filename, inn) VALUES (?s, ?s, ?s)", $file['name'], $randomFileName, $inn);
            logMessage("Данные записаны в БД для inn: $inn", null, $screenWidth, $screenHeight);
            echo json_encode(['success' => true]);
        } else {
            logMessage("Ошибка загрузки файла {$file['tmp_name']}(новое название:{$randomFileName}) для $inn", $file, $screenWidth, $screenHeight);
            echo json_encode(['success' => false, 'message' => "Filemove error"]);
        }
    } catch (\Throwable $th) {
        logMessage("ОШИБКА: ", null, $screenWidth, $screenHeight, $th);
        echo json_encode(['success' => false, 'message' => "Unexpected error"]);
    }
}
 