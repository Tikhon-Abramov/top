<?php
session_start();
set_time_limit(90);
require_once('config.php');
require_once('k.phar');
ini_set('display_errors', 1);
error_reporting(E_ALL & ~E_DEPRECATED);
if ($_SESSION['top-debts']['isAdmin'] != 1) {
    header("Location: ./index.php");
}

if (isset($_FILES['file-input']) && strtolower(pathinfo($_FILES['file-input']['name'], PATHINFO_EXTENSION)) === 'csv') {
    $csv_contents = file_get_contents($_FILES['file-input']['tmp_name']);

    $csv_contents_utf8 = mb_convert_encoding($csv_contents, 'UTF-8', 'Windows-1251');
    $csv_rows = explode("\n", $csv_contents_utf8);

    //$validation_header = ['SYSD', 'KOD_NO', 'VNO', 'NAME_', 'INN', 'SALDO_OBW', 'KNSUM'];
    $validation_header = ['SYSD', 'KNO', 'VNO', 'NAME_FULL', 'INN', 'SALDO_OBW', 'KNSUM',  'OKVED', 'AVR_HEADCNT', 'REVENUE'];
    $isValid = false;
    $data = [];
    $firstRow = str_getcsv($csv_rows[0], ';');
    if (count($firstRow) === 10) {
        $isValid = true;
    }

    foreach ($csv_rows as $index => $row) {
        $columns = str_getcsv($row, ';');

        if ($index === 0) {
            continue; // Skip the first row
        }

        //Замена формата сумм сальдо и выручки
        if ($isValid && count($columns) >= count($validation_header)) {
            $columns[5] = str_replace('-', '', $columns[5]);
            $columns[5] = str_replace(',', '.', $columns[5]);
            $columns[6] = str_replace('-', '', $columns[6]);
            $columns[6] = str_replace(',', '.', $columns[6]);
            $columns[9] = str_replace(',', '.', $columns[9]);
            $data[] = array_combine($validation_header, array_slice($columns, 0, count($validation_header)));
        }
    }



    #Проверяем, создана ли таблица meta
    $existsMetaTable = $db->getOne('SHOW TABLES LIKE ?s', 'meta');
    if (empty($existsMetaTable)) {
        $db->query("CREATE TABLE `saldo` (
            `id` INT AUTO_INCREMENT NOT NULL,
            `inn` CHAR(14) NOT NULL COMMENT 'ИНН',
            `name` VARCHAR(512) NOT NULL COMMENT 'Наименование',
            `region` CHAR(4) NOT NULL COMMENT 'Код СОНО УФНС',
            `kno` CHAR(4) NOT NULL COMMENT 'Код НО',
			`okved` CHAR(12) COMMENT 'КОД ОКВЭД',
			`avr_headcnt` INT COMMENT 'Среднесписочная численность сотрудников организации',
			`revenue` DECIMAL(15,2) COMMENT 'Выручка',
            PRIMARY KEY (`id`),
            INDEX (`inn`),
            INDEX (`region`),
			INDEX (`okved`)
        )");
    }
    foreach ($data as $d) {
        $d['AVR_HEADCNT'] = empty($d['AVR_HEADCNT']) ? null : $d['AVR_HEADCNT'];
        $d['REVENUE'] = empty($d['REVENUE']) ? null : $d['REVENUE'];
        //d($d);
        //exit();
        $inBase = $db->getAll("SELECT * from `meta` where inn=?s", $d['INN']);
        if (empty($inBase)) {
            $db->query("INSERT INTO `meta`(`inn`, `name`, `region`, `kno`, `okved`, `avr_headcnt`, `revenue`) VALUES (?s,?s,?s,?s,?s,?s,?s)", $d['INN'], $d['NAME_FULL'], $d['VNO'], $d['KNO'], $d['OKVED'], $d['AVR_HEADCNT'], $d['REVENUE']);
        }
        $dateObj = DateTime::createFromFormat('d/m/Y', $d['SYSD']);
        try {
            $mysqlDate = $dateObj->format('Y-m-d');
        } catch (\Throwable $th) {
            #Если дата не через /, а через точки
            $dateObj = DateTime::createFromFormat('d.m.Y', $d['SYSD']);
            $mysqlDate = $dateObj->format('Y-m-d');
        }


        #Проверяем, создана ли таблица Saldo
        $existsSaldoTable = $db->getOne('SHOW TABLES LIKE ?s', 'saldo');
        if (empty($existsSaldoTable)) {
            $db->query("CREATE TABLE `saldo` (
                `id` INT AUTO_INCREMENT NOT NULL,
                `inn` CHAR(14) NOT NULL COMMENT 'ИНН',
                `saldo` DECIMAL(15,2) NOT NULL COMMENT 'Общее сальдо',
                `knsum` DECIMAL(15,2) NOT NULL COMMENT 'Региональная задолженность',
                `sum_date` DATE DEFAULT NULL COMMENT 'Дата списка',
                PRIMARY KEY (`id`),
                INDEX (`inn`),
                INDEX (`sum_date`)
            )");
        }
        #Проверяем, есть ли в таблице Saldo запись с данным ИНН и SYSD (для избежания повторной записи тех же данных)
        $existsRow = $db->getAll("SELECT * FROM `saldo` where inn=?s and sum_date=?s", $d['INN'], $mysqlDate);
        if (is_empty($existsRow)) {
            $db->query("INSERT INTO `saldo`(`inn`, `sum_date`,`saldo`, `knsum`) VALUES (?s,?s,?s,?s)", $d['INN'], $mysqlDate, str_replace(',', '.', $d['SALDO_OBW']), str_replace(',', '.', $d['KNSUM']));
        }
    }
    echo $isValid ? 'Данные загружены.' : 'Некорректный CSV файл.';
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Загрузка новых данных - Топ должников</title>
    <link rel="stylesheet" href="./assets/css/compiled.css?v=2">
</head>

<body class="bg-white  h-screen">
    <nav class="bg-gray-800 sticky top-0 inset-x-0 z-10 ">
        <div class="mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex h-16 items-center justify-between">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <img class="h-12 w-12" src="logo.svg" alt="Сервис Комиссии">
                    </div>
                    <div class="hidden md:block">
                        <div class="ml-10 flex items-baseline space-x-4">
                        <a href="./index.php" class="text-gray-300 hover:bg-gray-700 hover:text-white rounded-md rounded-md px-3 py-2 text-sm font-medium ">Комиссии</a>
                        <div class="hs-dropdown [--strategy:static] sm:[--strategy:fixed] [--adaptive:none] sm:[--trigger:hover]">
                                <button type="button" class="flex items-center text-gray-300 hover:bg-gray-700 hover:text-white rounded-md px-3 py-2 text-sm font-medium">
                                    Рейтинги
                                    <svg class="ml-2 w-2.5 h-2.5 text-gray-300" width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M2 5L8.16086 10.6869C8.35239 10.8637 8.64761 10.8637 8.83914 10.6869L15 5" stroke="currentColor" stroke-width="2" stroke-linecap="round"></path>
                                    </svg>
                                </button>

                                <div class="hs-dropdown-menu transition-[opacity,margin] duration-[0.1ms] sm:duration-[150ms] hs-dropdown-open:opacity-100 opacity-0 sm:w-48 hidden z-10 bg-white sm:shadow-md rounded-lg p-2 dark:bg-gray-800 sm:dark:border dark:border-gray-700 dark:divide-gray-700 before:absolute top-full sm:border before:-top-5 before:left-0 before:w-full before:h-5">
                                    <a href="./mo.php" class="flex items-center gap-x-3.5 py-2 px-3 rounded-md text-sm text-gray-800 hover:bg-gray-100 focus:ring-2 focus:ring-blue-500 dark:text-gray-400 dark:hover:bg-gray-700 dark:hover:text-gray-300">
                                        Долг второго уровня
                                    </a>
                                    <a href="./rating.php" class="flex items-center gap-x-3.5 py-2 px-3 rounded-md text-sm text-gray-800 hover:bg-gray-100 focus:ring-2 focus:ring-blue-500 dark:text-gray-400 dark:hover:bg-gray-700 dark:hover:text-gray-300">
                                        Рейтинг МО
                                    </a>
                                </div>
                            </div>                            <div class="border-l border-white">&nbsp;</div>
                            <a href="./feedback.php" class="text-gray-300 hover:bg-gray-700 hover:text-white rounded-md px-3 py-2 text-sm font-medium">Обратная связь</a>
                            <a href="./documents.php" class="text-gray-300 hover:bg-gray-700 hover:text-white rounded-md px-3 py-2 text-sm font-medium">Документы</a>
                            <a href="./history.php" class="text-gray-300 hover:bg-gray-700 hover:text-white rounded-md px-3 py-2 text-sm font-medium">История изменений</a>
                            <?php if ($_SESSION['top-debts']['isAdmin'] == 1) : ?>
                                <!-- Меню администратора -->
                                <div class="hs-dropdown [--strategy:static] sm:[--strategy:fixed] [--adaptive:none] sm:[--trigger:hover]">
                                    <button type="button" class="flex items-center text-gray-300 hover:bg-gray-700 hover:text-white rounded-md px-3 py-2 text-sm font-medium">
                                        Меню администратора
                                        <svg class="ml-2 w-2.5 h-2.5 text-gray-300" width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M2 5L8.16086 10.6869C8.35239 10.8637 8.64761 10.8637 8.83914 10.6869L15 5" stroke="currentColor" stroke-width="2" stroke-linecap="round"></path>
                                        </svg>
                                    </button>

                                    <div class="hs-dropdown-menu transition-[opacity,margin] duration-[0.1ms] sm:duration-[150ms] hs-dropdown-open:opacity-100 opacity-0 sm:w-48 hidden z-10 bg-white sm:shadow-md rounded-lg p-2 dark:bg-gray-800 sm:dark:border dark:border-gray-700 dark:divide-gray-700 before:absolute top-full sm:border before:-top-5 before:left-0 before:w-full before:h-5">
                                        <a class="flex items-center gap-x-3.5 py-2 px-3 rounded-md text-sm text-gray-800 hover:bg-gray-100 focus:ring-2 focus:ring-blue-500 dark:text-gray-400 dark:hover:bg-gray-700 dark:text-gray-300" href="./admin.php">
                                            Админка
                                        </a>
                                        <a class="flex items-center gap-x-3.5 py-2 px-3 rounded-md text-sm text-gray-800 hover:bg-gray-100 focus:ring-2 focus:ring-blue-500 dark:text-gray-400 dark:hover:bg-gray-700 dark:hover:text-gray-300" href="./load.php">
                                            Загрузка данных
                                        </a>
                                        <a class="flex items-center gap-x-3.5 py-2 px-3 rounded-md text-sm text-gray-800 hover:bg-gray-100 focus:ring-2 focus:ring-blue-500 dark:text-gray-400 dark:hover:bg-gray-700 dark:hover:text-gray-300" href="./stats.php">
                                            Статистика [WIP]
                                        </a>
                                        <a href="./stats_regions.php" class="flex items-center gap-x-3.5 py-2 px-3 rounded-md text-sm text-gray-800 hover:bg-gray-100 focus:ring-2 focus:ring-blue-500 dark:text-gray-400 dark:hover:bg-gray-700 dark:hover:text-gray-300" href="./stats.php">
                                            Статистика регионов
                                        </a>

                                        <!-- <div class="hs-dropdown relative [--strategy:static] sm:[--strategy:absolute] [--adaptive:none] sm:[--trigger:hover]">
                                            <button type="button" class="w-full flex justify-between w-full items-center text-sm text-gray-800 rounded-md py-2 px-3 hover:bg-gray-100 focus:ring-2 focus:ring-blue-500 dark:text-gray-400 dark:hover:bg-gray-700 dark:hover:text-gray-300">
                                                Sub Menu
                                                <svg class="sm:-rotate-90 ml-2 w-2.5 h-2.5 text-gray-600" width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                    <path d="M2 5L8.16086 10.6869C8.35239 10.8637 8.64761 10.8637 8.83914 10.6869L15 5" stroke="currentColor" stroke-width="2" stroke-linecap="round"></path>
                                                </svg>
                                            </button>

                                            <div class="hs-dropdown-menu transition-[opacity,margin] duration-[0.1ms] sm:duration-[150ms] hs-dropdown-open:opacity-100 opacity-0 sm:w-48 hidden z-10 sm:mt-2 bg-white sm:shadow-md rounded-lg p-2 dark:bg-gray-800 sm:dark:border dark:border-gray-700 dark:divide-gray-700 before:absolute sm:border before:-right-5 before:top-0 before:h-full before:w-5 top-0 right-full !mx-[10px]">
                                                <a class="flex items-center gap-x-3.5 py-2 px-3 rounded-md text-sm text-gray-800 hover:bg-gray-100 focus:ring-2 focus:ring-blue-500 dark:text-gray-400 dark:hover:bg-gray-700 dark:hover:text-gray-300" href="#">
                                                    About
                                                </a>
                                                <a class="flex items-center gap-x-3.5 py-2 px-3 rounded-md text-sm text-gray-800 hover:bg-gray-100 focus:ring-2 focus:ring-blue-500 dark:text-gray-400 dark:hover:bg-gray-700 dark:hover:text-gray-300" href="#">
                                                    Downloads
                                                </a>
                                                <a class="flex items-center gap-x-3.5 py-2 px-3 rounded-md text-sm text-gray-800 hover:bg-gray-100 focus:ring-2 focus:ring-blue-500 dark:text-gray-400 dark:hover:bg-gray-700 dark:hover:text-gray-300" href="#">
                                                    Team Account
                                                </a>
                                            </div>
                                        </div>

                                        <a class="flex items-center gap-x-3.5 py-2 px-3 rounded-md text-sm text-gray-800 hover:bg-gray-100 focus:ring-2 focus:ring-blue-500 dark:text-gray-400 dark:hover:bg-gray-700 dark:hover:text-gray-300" href="#">
                                            Downloads
                                        </a>
                                        <a class="flex items-center gap-x-3.5 py-2 px-3 rounded-md text-sm text-gray-800 hover:bg-gray-100 focus:ring-2 focus:ring-blue-500 dark:text-gray-400 dark:hover:bg-gray-700 dark:hover:text-gray-300" href="#">
                                            Team Account
                                        </a> -->
                                    </div>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                <div class="hidden md:block">
                    <div class="flex ml-4 items-center md:ml-6">
                        <button type="button" class="flex items-center relative bg-gray-800 rounded-full p-1 hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-white focus:ring-offset-2 focus:ring-offset-gray-800">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-gray-400 hover:text-white" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                                <path d="M10 8v-2a2 2 0 0 1 2 -2h7a2 2 0 0 1 2 2v12a2 2 0 0 1 -2 2h-7a2 2 0 0 1 -2 -2v-2"></path>
                                <path d="M15 12h-12l3 -3"></path>
                                <path d="M6 15l-3 -3"></path>
                            </svg>
                            <a class="ml-2 text-gray-300 hover:text-white rounded-md px-3 py-2 text-sm font-medium whitespace-nowrap" href="logout.php">
                                <?= $_SESSION['top-debts']['surname'] ?> <?= $_SESSION['top-debts']['name'] ?> - Выйти
                            </a>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </nav>

    <header class="bg-white shadow">
        <div class="flex justify-between mx-auto max-w-8xl px-4 py-4 sm:px-6 lg:px-8">
            <div class="flex">
                <h1 class="text-3xl font-bold tracking-tight text-gray-900 ml-36">Загрузка данных</h1>
            </div>
            <h1 class="text-sm font-semibold tracking-tight text-gray-900 text-left">Отдел сопровождения и развития внешних сервисов и <br>внедрения технологических процессов МИ ФНС России по управлению долгом</h1>
        </div>
    </header>

    <body class="flex justify-center items-center">
        <div class="container mx-auto mt-6 w-1/3">
            <div class="flex flex-col bg-white border shadow-sm rounded-xl p-4 md:p-5   dark:shadow-slate-700/[.7]">
                <h3 class="text-lg font-bold text-gray-800 ">Загрузка</h3>
                <p class="mt-1 text-xs font-medium uppercase text-gray-500 ">.csv</p>
                <p class="mt-2 text-gray-800 ">
                <form method="POST" enctype="multipart/form-data" class="flex items-center">
                    <input type="file" name="file-input" id="file-input" class="block w-full border border-gray-200 shadow-sm rounded-md text-sm focus:z-10 focus:border-blue-500 focus:ring-blue-500    file:bg-transparent file:border-0 file:bg-gray-100 file:mr-4 file:py-3 file:px-4 dark:file:bg-gray-700 dark:file:text-gray-400">
                    <button type="submit" name="submit" class="ml-3 py-3 px-4 inline-flex justify-center items-center gap-2 rounded-md border border-transparent font-semibold bg-blue-500 text-white hover:bg-blue-600 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition-all text-sm dark:focus:ring-offset-gray-800">Загрузить</button>
                </form>
                </p>
            </div>
        </div>
    </body>
    <script src="./assets/js/preline.js"></script>
    <script src="./assets/js/darkmode.js"></script>
</body>

</html>