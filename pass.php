<?php
session_start();
$inputFile = 'fixed_sorted_data.csv';

// Открытие файла для чтения
if (($handle = fopen($inputFile, 'r')) !== FALSE) {
    $rows = [];

    // Чтение заголовка файла
    if (($header = fgetcsv($handle, 0, ';')) !== FALSE) {
        $header[] = 'php_hash'; // Добавление нового заголовка для хеша
        $rows[] = $header;
    }

    // Чтение и обработка строк файла
    while (($data = fgetcsv($handle, 0, ';')) !== FALSE) {
        $password = $data[3]; // Получение пароля из четвертого столбца
        $hash = password_hash($password, PASSWORD_DEFAULT); // Генерация хеша
        $data[] = $hash; // Добавление хеша к строке
        $rows[] = $data;
    }
    fclose($handle);

    // Устанавливаем тип содержимого в CSV
    header('Content-Type: text/csv');
    header('Content-Disposition: attachment; filename="output.csv"');

    // Открытие потока вывода PHP
    $output = fopen('php://output', 'w');

    // Запись строк в поток вывода
    foreach ($rows as $row) {
        fputcsv($output, $row, ';');
    }

    fclose($output);
}
