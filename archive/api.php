<?php
require_once '../config.php';
require_once '../k.phar';

ini_set('display_errors', 1);
error_reporting(E_ALL & ~E_DEPRECATED);

function getFolderSize($folderName)
{
    $totalSize = 0;
    $files = glob(rtrim($folderName, '/') . '/*');
    foreach ($files as $file) {
        if (is_file($file)) {
            $totalSize += filesize($file);
        } else if (is_dir($file)) {
            $totalSize += getFolderSize($file);
        }
    }
    return $totalSize;
}

if (!is_empty($_GET['q'])) {
    $task = $_GET['q'];

    if ($task == 'get-json-files') {
        header('Content-Type: application/json');

        $fileDetails = [];
        foreach (glob("*.json") as $filename) {
            $details = [
                'name' => $filename,
                'size' => filesize($filename),
                'haveFolder' => 0  // Default to 0 (no folder)
            ];

            // Проверяем, есть ли у нас протоколы
            $folderName = pathinfo($filename, PATHINFO_FILENAME); // Имя без .json
            $details['name'] = $folderName;
            if (is_dir($folderName)) {
                $details['folderSize'] = getFolderSize($folderName);
                $details['numberOfFiles'] = count(glob($folderName . '/*'));
                $details['haveFolder'] = 1; // Set to 1 if folder exists
            }

            $fileDetails[] = $details;
        }
        echo json_encode($fileDetails);
    }
}
