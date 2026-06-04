<?php
session_start();
require_once('../config.php');
require_once('../k.phar');
ini_set('display_errors', 1);
error_reporting(E_ALL & ~E_DEPRECATED);
$session = $_SESSION['top-debts'];
if (isset($session['isAdmin'], $session['id']) && !$session['isAdmin'] && in_array($session['user_id'], [1, 4])) {
    header("Location: ../404.php");
    exit();
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Управление пользователями - Топ должников</title>
    <link rel="stylesheet" href="./assets/css/compiled.css?v=2">
</head>

<body class="bg-white  md:container md:mx-auto">
    <header class="flex flex-wrap md:justify-start md:flex-nowrap z-50 w-full text-sm">
        <nav class="mt-6 relative max-w-7xl w-full bg-white border border-gray-200 rounded-[36px] mx-2 py-3 px-4 md:flex md:items-center md:justify-between md:py-0 md:px-6 lg:px-8 xl:mx-auto  " aria-label="Global">
            <div class="flex items-center justify-between">
                <a class="flex-none text-xl font-semibold " href="./" aria-label="Brand">Топ должников</a>
                <div class="md:hidden">
                    <button type="button" class="hs-collapse-toggle p-2 inline-flex justify-center items-center gap-2 rounded-full border font-medium bg-white text-gray-700 shadow-sm align-middle hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-offset-white focus:ring-blue-600 transition-all text-sm " data-hs-collapse="#navbar-collapse-with-animation" aria-controls="navbar-collapse-with-animation" aria-label="Toggle navigation">
                        <svg class="hs-collapse-open:hidden w-4 h-4" width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
                            <path fill-rule="evenodd" d="M2.5 12a.5.5 0 0 1 .5-.5h10a.5.5 0 0 1 0 1H3a.5.5 0 0 1-.5-.5zm0-4a.5.5 0 0 1 .5-.5h10a.5.5 0 0 1 0 1H3a.5.5 0 0 1-.5-.5zm0-4a.5.5 0 0 1 .5-.5h10a.5.5 0 0 1 0 1H3a.5.5 0 0 1-.5-.5z" />
                        </svg>
                        <svg class="hs-collapse-open:block hidden w-4 h-4" width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
                            <path d="M4.646 4.646a.5.5 0 0 1 .708 0L8 7.293l2.646-2.647a.5.5 0 0 1 .708.708L8.707 8l2.647 2.646a.5.5 0 0 1-.708.708L8 8.707l-2.646 2.647a.5.5 0 0 1-.708-.708L7.293 8 4.646 5.354a.5.5 0 0 1 0-.708z" />
                        </svg>
                    </button>
                </div>
            </div>
            <div id="navbar-collapse-with-animation" class="hs-collapse hidden overflow-hidden transition-all duration-300 basis-full grow md:block">
                <div class="flex flex-col gap-y-4 gap-x-0 mt-5 md:flex-row md:items-center md:justify-end md:gap-y-0 md:gap-x-7 md:mt-0 md:pl-7">
                    <a class="font-medium text-gray-500 hover:text-gray-400 md:py-6  " href="./" aria-current="page">Главная</a>
                    <a class="font-medium text-gray-500 hover:text-gray-400 md:py-6  " href="#">Статистика</a>
                    <a class="font-medium text-gray-500 hover:text-gray-400 md:py-6  " href="./feedback.php">Обратная связь</a>
                    <a class="font-medium text-gray-500 hover:text-gray-400 md:py-6  " href="./load.php">Загрузка данных</a>
                    <a class="hs-dark-mode-active:hidden block hs-dark-mode group flex items-center text-gray-600 hover:text-blue-600 font-medium  " href="#!" data-hs-theme-click-value="dark">
                        <svg class="w-4 h-4" xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
                            <path d="M6 .278a.768.768 0 0 1 .08.858 7.208 7.208 0 0 0-.878 3.46c0 4.021 3.278 7.277 7.318 7.277.527 0 1.04-.055 1.533-.16a.787.787 0 0 1 .81.316.733.733 0 0 1-.031.893A8.349 8.349 0 0 1 8.344 16C3.734 16 0 12.286 0 7.71 0 4.266 2.114 1.312 5.124.06A.752.752 0 0 1 6 .278zM4.858 1.311A7.269 7.269 0 0 0 1.025 7.71c0 4.02 3.279 7.276 7.319 7.276a7.316 7.316 0 0 0 5.205-2.162c-.337.042-.68.063-1.029.063-4.61 0-8.343-3.714-8.343-8.29 0-1.167.242-2.278.681-3.286z" />
                        </svg>
                    </a>
                    <a class="hs-dark-mode-active:block hidden hs-dark-mode group flex items-center text-gray-600 hover:text-blue-600 font-medium  " href="#!" data-hs-theme-click-value="light">
                        <svg class="w-4 h-4" xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
                            <path d="M8 11a3 3 0 1 1 0-6 3 3 0 0 1 0 6zm0 1a4 4 0 1 0 0-8 4 4 0 0 0 0 8zM8 0a.5.5 0 0 1 .5.5v2a.5.5 0 0 1-1 0v-2A.5.5 0 0 1 8 0zm0 13a.5.5 0 0 1 .5.5v2a.5.5 0 0 1-1 0v-2A.5.5 0 0 1 8 13zm8-5a.5.5 0 0 1-.5.5h-2a.5.5 0 0 1 0-1h2a.5.5 0 0 1 .5.5zM3 8a.5.5 0 0 1-.5.5h-2a.5.5 0 0 1 0-1h2A.5.5 0 0 1 3 8zm10.657-5.657a.5.5 0 0 1 0 .707l-1.414 1.415a.5.5 0 1 1-.707-.708l1.414-1.414a.5.5 0 0 1 .707 0zm-9.193 9.193a.5.5 0 0 1 0 .707L3.05 13.657a.5.5 0 0 1-.707-.707l1.414-1.414a.5.5 0 0 1 .707 0zm9.193 2.121a.5.5 0 0 1-.707 0l-1.414-1.414a.5.5 0 0 1 .707-.707l1.414 1.414a.5.5 0 0 1 0 .707zM4.464 4.465a.5.5 0 0 1-.707 0L2.343 3.05a.5.5 0 1 1 .707-.707l1.414 1.414a.5.5 0 0 1 0 .708z" />
                        </svg>
                    </a>
                    <?php
                    if (in_array($_SESSION['top-debts']['user_id'], [1, 4])) {
                        echo '<a class="font-medium text-blue-600 md:py-6 " href="admin.php">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"> <path stroke="none" d="M0 0h24v24H0z" fill="none"></path> <path d="M10.325 4.317c.426 -1.756 2.924 -1.756 3.35 0a1.724 1.724 0 0 0 2.573 1.066c1.543 -.94 3.31 .826 2.37 2.37a1.724 1.724 0 0 0 1.065 2.572c1.756 .426 1.756 2.924 0 3.35a1.724 1.724 0 0 0 -1.066 2.573c.94 1.543 -.826 3.31 -2.37 2.37a1.724 1.724 0 0 0 -2.572 1.065c-.426 1.756 -2.924 1.756 -3.35 0a1.724 1.724 0 0 0 -2.573 -1.066c-1.543 .94 -3.31 -.826 -2.37 -2.37a1.724 1.724 0 0 0 -1.065 -2.572c-1.756 -.426 -1.756 -2.924 0 -3.35a1.724 1.724 0 0 0 1.066 -2.573c-.94 -1.543 .826 -3.31 2.37 -2.37c1 .608 2.296 .07 2.572 -1.065z"></path> <path d="M9 12a3 3 0 1 0 6 0a3 3 0 0 0 -6 0"></path> </svg>
                    </a>';
                    }
                    ?>
                    <a class="flex items-center gap-x-2 font-medium text-gray-500 hover:text-blue-600 md:border-l md:border-gray-300 md:my-6 md:pl-6   " href="logout.php">
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-logout-2" width="16" height="16" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                            <path d="M10 8v-2a2 2 0 0 1 2 -2h7a2 2 0 0 1 2 2v12a2 2 0 0 1 -2 2h-7a2 2 0 0 1 -2 -2v-2"></path>
                            <path d="M15 12h-12l3 -3"></path>
                            <path d="M6 15l-3 -3"></path>
                        </svg>
                        Выйти
                    </a>
                </div>
            </div>
        </nav>
    </header>

    <div class="mb-6 mt-8 mx-auto px-8">
        <?php
        $data = $db->getAll("WITH LatestCommissions AS ( SELECT inn, com_date, com_events FROM ( SELECT inn, com_date, com_events, ROW_NUMBER() OVER(PARTITION BY inn ORDER BY id DESC) as rn FROM `commissions` ) a WHERE rn = 1 ), LatestEvents AS ( SELECT inn, events, measures FROM ( SELECT inn, events, measures, ROW_NUMBER() OVER(PARTITION BY inn ORDER BY id DESC) as rn FROM `events` ) b WHERE rn = 1 ) SELECT t.inn, m.name, m.region, m.kno, CONCAT(ok.code, ' - ', ok.name) as okved, m.avr_headcnt, m.revenue, MAX(CASE WHEN row_num = 1 THEN saldo END) AS saldo_1, MAX(CASE WHEN row_num = 1 THEN knsum END) AS knsum_1, MAX(CASE WHEN row_num = 1 THEN sum_date END) AS sum_date_1, MAX(CASE WHEN row_num = 2 THEN saldo END) AS saldo_2, MAX(CASE WHEN row_num = 2 THEN knsum END) AS knsum_2, MAX(CASE WHEN row_num = 2 THEN sum_date END) AS sum_date_2, MAX(CASE WHEN row_num = 3 THEN saldo END) AS saldo_3, MAX(CASE WHEN row_num = 3 THEN knsum END) AS knsum_3, MAX(CASE WHEN row_num = 3 THEN sum_date END) AS sum_date_3, lc.com_date, lc.com_events, le.events, le.measures FROM ( SELECT inn, saldo, knsum, sum_date, ROW_NUMBER() OVER (PARTITION BY inn ORDER BY sum_date DESC) AS row_num FROM `saldo` ) AS t LEFT JOIN `meta` AS m ON t.inn = m.inn LEFT JOIN LatestCommissions lc ON t.inn = lc.inn LEFT JOIN LatestEvents le ON t.inn = le.inn LEFT JOIN okved AS ok ON m.okved = ok.code WHERE row_num <= 3 GROUP BY t.inn, lc.com_date, lc.com_events, le.events, le.measures ORDER BY sum_date_1 DESC, sum_date_2 DESC, sum_date_3 DESC, knsum_1 DESC");

        //Формат дат yyyy-mm-dd -> dd.mm.yyyy (либо текст при пустом значении)

        $dateDisplay1 = !empty($data[0]['sum_date_1']) ? date("d.m.Y", strtotime($data[0]['sum_date_1'])) : 'дату';
        $dateDisplay2 = !empty($data[0]['sum_date_2']) ? date("d.m.Y", strtotime($data[0]['sum_date_2'])) : 'дату';
        $dateDisplay3 = !empty($data[0]['sum_date_3']) ? date("d.m.Y", strtotime($data[0]['sum_date_3'])) : 'дату';

        // d($data);
        // exit();
        //Формируем заголовки с учетом дат
        $header = array(
            'ИНН',
            'Наименование НП',
            'Регион',
            'Код НО',
            'ОКВЭД',
            //'Наименование ОКВЭД',
            'Численность работников организации',
            'Выручка, руб.',
            'Совокупная сумма недоимки на ' . $dateDisplay1 .  ' , руб. ',
            'Сумма недоимки по налогам, отчисляемым в региональный и местный бюджеты, на ' . $dateDisplay1 . ' руб.',
            'Совокупная сумма недоимки на ' . $dateDisplay2 . ' , руб. ',
            'Сумма недоимки по налогам, отчисляемым в региональный и местный бюджеты, на ' . $dateDisplay2 . ' руб.',
            'Совокупная сумма недоимки на ' . $dateDisplay3 . ' , руб. ',
            'Сумма недоимки по налогам, отчисляемым в региональный и местный бюджеты, на ' . $dateDisplay3 . ' руб.',
            'Дата комиссии',
            'Проведение комиссии',
            'Результат взаимодействия с НП',
            'Меры воздействия',
        );

        //Удаляем столбцы с датами
        for ($i = 0, $length = count($data); $i < $length; ++$i) {
            unset($data[$i]['sum_date_1']);
            unset($data[$i]['sum_date_2']);
            unset($data[$i]['sum_date_3']);
        }
        //Добавляем текст для Мер поддержки (Да/Нет)
        foreach ($data as &$row) {
            $measuresValue = $row['measures'];
            if ($measuresValue === '1') {
                $row['measures'] = 'Да';
            } elseif ($measuresValue === '0') {
                $row['measures'] = 'Нет';
            } elseif ($measuresValue === null) {
                $row['measures'] = '';
            }
        }
        unset($row);
        #####

        $associativeData = [];
        foreach ($data as $row) {
            $associativeData[] = array_combine($header, $row);
        }

        #Метаданные
        $currentDatetime = date('Y-m-d H:i:s');
        $domain = $_SERVER['HTTP_HOST'];
        $numberOfObjects = count($data);
        $month = (int) date('m');
        $quarter = ceil($month / 3);
        $year = date('Y');
        $meta = [
            'created_datetime' => $currentDatetime,
            'domain'           => $domain,
            'number_of_objects' => $numberOfObjects,
            'quarter'          => $quarter,
            'year'             => $year,
        ];
        $final_results = [
            'metadata' => $meta,
            'data'     => $associativeData,
        ];

        $json_results = json_encode($final_results, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
        #Делаем название, которое потом можно будет распарсить
        //[domain]_created[yyyy-mm-ddTHH:ii:SS]_objs[number_of_objects]_Q[quarter]Y[year].json

        $datetime = str_replace(' ', 'T', $currentDatetime);
        // $file_name = sprintf(
        //     '%s_created%s_objs%d_Q%dY%d.json',
        //     $domain,
        //     str_replace(':', '-', $datetime),
        //     $numberOfObjects,
        //     $quarter,
        //     $year
        // );
        $file_path = "../archive/".$domain."_created".str_replace(':', '-', $datetime)."_objs".$numberOfObjects."_Q".$quarter."_Y".$year.".json";
        $fd = fopen($file_path, 'w+');
        fwrite($fd, $json_results);
        fclose($fd);
        // $result = file_put_contents($file_path, $json_results);

        // if ($result !== false) {
        //     echo "Data successfully saved to $file_path";
        // } else {
        //     echo "Error writing to $file_path";
        // }


        ?>
    </div>

    <script src="./assets/js/preline.js"></script>
    <script src="./assets/js/darkmode.js"></script>
    <script src="./assets/js/toasts.js"></script>

    <script>
        toastInit();
        var userKey = '<?= $_SESSION['top-debts']['key'] ?>'
    </script>
</body>

</html>