<?php
session_start();
require_once('config.php');
require_once('k.phar');

?>
<!DOCTYPE html>
<html lang="en" class="h-full bg-gray-100">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Комиссии</title>
    <link rel="apple-touch-icon" sizes="180x180" href="/apple-touch-icon.png">
    <link rel="icon" type="image/png" sizes="32x32" href="/favicon-32x32.png">
    <link rel="icon" type="image/png" sizes="16x16" href="/favicon-16x16.png">
    <link rel="manifest" href="/site.webmanifest">
    <link rel="mask-icon" href="/safari-pinned-tab.svg" color="#5bbad5">
    <meta name="msapplication-TileColor" content="#da532c">
    <meta name="theme-color" content="#ffffff">
    <link rel="stylesheet" href="./assets/css/compiled.css">
    <link rel="stylesheet" href="./assets/css/tooltip.scss">
    <script src="./assets/js/toasts.js"></script>
    <style>
        .left-240 {
            left: 240px;
        }

        .right-120 {
            right: 0em;
        }

        #notification {
            z-index: 9999;
            /* Установите большее значение z-index */
            color: #fff;
            /* Цвет текста */
            padding: 10px;
            transform: translateY(-100%);
            transition: transform 1.6s ease-in-out;
        }

        #notification.active {
            transform: translateY(0);
        }

        /* Стили для всплывающей информации */
        .absolute>div {
            z-index: 999;
        }

        #infoIcon:hover+#infoTooltip {
            opacity: 100;
        }


        /* Добавленная кнопка и модальное окно создания записи: стили без зависимости от пересборки Tailwind */
        #openAddRecordModal {
            background-color: #2563eb !important;
            color: #ffffff !important;
            border: 1px solid #2563eb !important;
            box-shadow: 0 2px 6px rgba(37, 99, 235, 0.25);
        }

        #openAddRecordModal:hover {
            background-color: #1d4ed8 !important;
            border-color: #1d4ed8 !important;
        }

        #addRecordModal {
            z-index: 99990 !important;
        }

        #addRecordModal:not(.hidden) {
            display: block !important;
            pointer-events: auto !important;
        }

        #addRecordModal:not(.hidden) > div {
            opacity: 1 !important;
            margin-top: 1.75rem !important;
            position: relative !important;
            z-index: 99991 !important;
            pointer-events: auto !important;
        }

        #addRecordModal form {
            position: relative !important;
            z-index: 99992 !important;
            pointer-events: auto !important;
        }

        .add-record-backdrop {
            position: fixed;
            inset: 0;
            z-index: 99980 !important;
            background: rgba(17, 24, 39, 0.5);
        }
    </style>

</head>

<body class="">

    <div id="loadingmodal" class="hidden w-full object-center fixed inset-0 z-[60] overflow-x-hidden overflow-y-auto">
        <div class="hs-overlay-open:mt-7 hs-overlay-open:opacity-100 hs-overlay-open:duration-500 mt-0 opacity-0 ease-out transition-all lg:max-w-4xl lg:w-full m-3 lg:mx-auto">
            <div class="flex flex-col shadow-sm rounded-xl ">
                <div id="chat-messages-form" class="flex justify-center mt-96">
                    <img src="./assets/loading-gif.gif" class="self-center" >
                </div>
            </div>
        </div>
    </div>

    <nav class="bg-gray-800 sticky top-0 inset-x-0 z-10 ">
        <div class="mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex h-16 items-center justify-between">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <img class="h-12 w-12" src="logo.svg" alt="Сервис Комиссии">
                    </div>
                    <div class="hidden md:block">
                        <div class="ml-10 flex items-baseline space-x-4">
                            <a href="./index.php" class="bg-gray-900 text-white rounded-md px-3 py-2 text-sm font-medium" aria-current="page">Комиссии</a>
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
                                </div>
                            <div class="border-l border-white">&nbsp;</div>
                            <a href="./feedback.php" class="text-gray-300 hover:bg-gray-700 hover:text-white rounded-md px-3 py-2 text-sm font-medium">Обратная связь<span id="feedbackNotification" class="top-0 right-0 px-2 py-1 translate-x-1/2 bg-red-500 border border-white rounded-full text-xs text-white ml-2"></span></a>
                            
                            <?php if ($_SESSION['top-debts']['isAdmin'] == 1) : ?>
                                <!-- Меню администратора -->
                                <div class="hs-dropdown [--strategy:static] sm:[--strategy:fixed] [--adaptive:none] sm:[--trigger:hover]">
                                    <button type="button" class="flex items-center text-gray-300 hover:bg-gray-700 hover:text-white rounded-md px-3 py-2 text-sm font-medium">
                                        Часто задаваемые вопросы
                                        <svg class="ml-2 w-2.5 h-2.5 text-gray-300" width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M2 5L8.16086 10.6869C8.35239 10.8637 8.64761 10.8637 8.83914 10.6869L15 5" stroke="currentColor" stroke-width="2" stroke-linecap="round"></path>
                                        </svg>
                                    </button>

                                    <div class="hs-dropdown-menu transition-[opacity,margin] duration-[0.1ms] sm:duration-[150ms] hs-dropdown-open:opacity-100 opacity-0 sm:w-48 hidden z-10 bg-white sm:shadow-md rounded-lg p-2  sm:border   before:absolute top-full sm:border before:-top-5 before:left-0 before:w-full before:h-5">
                                        <a class="flex items-center gap-x-3.5 py-2 px-3 rounded-md text-sm text-gray-800 hover:bg-gray-100 focus:ring-2 focus:ring-blue-500 dark:text-gray-400 dark:hover:bg-gray-700 dark:hover:text-gray-300" href="./questions-top.php">
                                            Комиссии
                                        </a>
                                        <a class="flex items-center gap-x-3.5 py-2 px-3 rounded-md text-sm text-gray-800 hover:bg-gray-100 focus:ring-2 focus:ring-blue-500 dark:text-gray-400 dark:hover:bg-gray-700 dark:hover:text-gray-300" href="./questions-mo.php">
                                            Долг второго уровня
                                        </a>
                                        <a href="./questions-rating.php" class="flex items-center gap-x-3.5 py-2 px-3 rounded-md text-sm text-gray-800 hover:bg-gray-100 focus:ring-2 focus:ring-blue-500 dark:text-gray-400 dark:hover:bg-gray-700 dark:hover:text-gray-300">
                                            Рейтинг МО
                                        </a>
                                    </div>
                                </div>
                            <?php endif; ?>
                            <a href="./documents.php" class="text-gray-300 hover:bg-gray-700 hover:text-white rounded-md px-3 py-2 text-sm font-medium">Документы</a>
                            <a href="./history.php" class="text-gray-300 hover:bg-gray-700 hover:text-white rounded-md px-3 py-2 text-sm font-medium">История изменений<span id="newsNotification" class="top-0 right-0 px-2 py-1 translate-x-1/2 bg-red-500 border border-white rounded-full text-xs text-white ml-2">!</span></a>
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
                <h1 class="text-3xl font-bold tracking-tight text-gray-900 ml-36">Комиссии</h1>
                <a href="#" id="download_excel" class="ml-4 text-white bg-blue-500 hover:bg-blue-600 rounded-md px-3 py-2 text-base font-medium">Скачать статистику</a>
                <select style="display: none;" id="regions_select" class="ml-4 block border-gray-200 rounded-full text-sm focus:border-blue-500 focus:ring-blue-500">
                    <option disabled selected>Выбор региона</option>
                </select>
                <select id="quartal_select" class="ml-4 block border-gray-200 rounded-full text-sm focus:border-blue-500 focus:ring-blue-500">
                    <option selected>Выбор квартала</option>
                </select>
            </div>
            <h1 class="text-sm font-semibold tracking-tight text-gray-900 text-left">Отдел сопровождения и развития внешних сервисов и <br>внедрения технологических процессов МИ ФНС России по управлению долгом</h1>
        </div>
    </header>

    <div class="container mx-auto mt-2" id=>

        <div class="summary-card p-4 mb-4 bg-white rounded-lg">
            <h3 class="text-lg font-semibold mb-2">Сводная информация по региону <span id='regionText'></span></h3>
            <div class="flex justify-between space-x-8 text-gray-800">
                <div class="text-center">
                    <p class="text-gray-600 font-bold">Количество НП</p>
                    <p class="font-bold" id="totalNP">0</p>
                </div>
                <div class="text-center">
                    <p class="text-gray-600 font-bold">Сальдо ЕНС (млн.руб.)</p>
                    <p class="font-bold" id="totalDebt">0</p>
                </div>
                <div class="text-center">
                    <p class="text-gray-600 font-bold">Проведённых комиссий</p>
                    <p class="font-bold" id="totalComissions">0</p>
                </div>
                <div class="text-center">
                    <p class="text-gray-600 font-bold">Сотрудников-должников</p>
                    <p class="font-bold" id="totalEmp">0</p>
                </div>
                <div class="text-center">
                    <p class="text-gray-600 font-bold">Задолженность сотрудников (млн.руб.)</p>
                    <p class="font-bold" id="totalEmpDebt">0</p>
                </div>
            </div>
        </div>

        <div class="mt-2 mb-4 flex justify-center">
            <div class="relative w-3/4 max-w-2xl">
                <input id="searchInput" type="text" placeholder="Введите ИНН, наименование НП или код НО" class="bg-white shadow-md rounded-full border-2 border-gray-200 py-2 px-4 w-full" />
                <!-- Flex container for the buttons -->
                <div class="absolute right-0 top-1/2 transform -translate-y-1/2 flex space-x-2">
                    <!-- Reset Button -->
                    <button id="resetButton" class="bg-gray-100 hover:bg-gray-200 text-gray-800 font-bold py-2 px-4 rounded-full focus:outline-none focus:ring focus:border-blue-300" style="display: none;">
                        Сброс
                    </button>
                    <!-- Search Button -->
                    <button id="searchButton" class="bg-blue-500 hover:bg-blue-600 text-white font-bold py-2 px-4 rounded-full focus:outline-none focus:ring focus:border-blue-300">
                        Поиск
                    </button>
                </div>
            </div>
        </div>

        <div class="mt-2 mb-4 flex justify-center">
            <button id="openAddRecordModal" type="button" class="bg-blue-500 hover:bg-blue-600 text-white font-bold py-2 px-5 rounded-full focus:outline-none focus:ring focus:border-blue-300" style="background-color:#2563eb!important;color:#fff!important;border:1px solid #2563eb!important;">
                Добавить запись
            </button>
        </div>
    </div>




    <div class="container mx-auto mt-2 ">
        <div class="table-container">
            <table id="table" class="border-collapse w-full block">
                <thead class="">
                    <tr class="sticky top-50 bg-white">
                        <th class="border border-gray-200 dark:border-gray-700 p-2 text-center text-gray-800 dark:text-gray-400">№</th>
                        <th class="border border-gray-200 dark:border-gray-700 p-2 text-center text-gray-800 dark:text-gray-400">ИНН</th>
                        <th class="border border-gray-200 dark:border-gray-700 p-2 text-center text-gray-800 dark:text-gray-400">Наименование</th>
                        <th id="kno" class="border border-gray-200 dark:border-gray-700 p-2 text-center text-gray-800 dark:text-gray-400" style="display: none;">KNO</th>

                        <th id="sum1" class="border border-gray-200 dark:border-gray-700 p-2 text-center text-gray-800 dark:text-gray-400">Совокупная задолженность на дату (тыс. руб.)</th>
                        <th id="sum2" class="border border-gray-200 dark:border-gray-700 p-2 text-center text-gray-800 dark:text-gray-400">Совокупная задолженность на дату (тыс. руб.)</th>
                        <th id="sum3" class="border border-gray-200 dark:border-gray-700 p-2 text-center text-gray-800 dark:text-gray-400">Совокупная задолженность на дату (тыс. руб.)</th>
                        <th id="sum4" class="border border-gray-200 dark:border-gray-700 p-2 text-center text-gray-800 dark:text-gray-400">Совокупная задолженность на дату (тыс. руб.)</th>
                        <th id="sum5" class="border border-gray-200 dark:border-gray-700 p-2 text-center text-gray-800 dark:text-gray-400">Совокупная задолженность на дату (тыс. руб.)</th>
                        <th id="sum6" class="border border-gray-200 dark:border-gray-700 p-2 text-center text-gray-800 dark:text-gray-400">Совокупная задолженность на дату (тыс. руб.)</th>
                        <th id="sum_7" class="border border-gray-200 dark:border-gray-700 p-2 text-center text-gray-800 dark:text-gray-400">Совокупная задолженность на дату (тыс. руб.)</th>

                        <th id="block1" class="border border-gray-200 dark:border-gray-700 p-2 text-center text-gray-800 dark:text-gray-400">Проведение комиссии </th>
                        <th id="block2" class="border border-gray-200 dark:border-gray-700 p-2 text-center text-gray-800 dark:text-gray-400">Результат взаимодействия с НП </th>
                        <th id="block_haveProtocolFile" class="border border-gray-200 dark:border-gray-700 p-2 text-center text-gray-800 dark:text-gray-400">
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-paperclip" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                                <path d="M15 7l-6.5 6.5a1.5 1.5 0 0 0 3 3l6.5 -6.5a3 3 0 0 0 -6 -6l-6.5 6.5a4.5 4.5 0 0 0 9 9l6.5 -6.5"></path>
                            </svg>
                        </th>

                    </tr>
                </thead>
                <tbody>
                </tbody>
            </table>

            <table id="table-search" class="border-collapse w-full hidden">
                <thead class="">
                    <tr class="sticky top-50 bg-white">
                        <th class="border border-gray-200 dark:border-gray-700 p-2 text-center text-gray-800 dark:text-gray-400">№</th>
                        <th class="border border-gray-200 dark:border-gray-700 p-2 text-center text-gray-800 dark:text-gray-400">ИНН</th>
                        <th class="border border-gray-200 dark:border-gray-700 p-2 text-center text-gray-800 dark:text-gray-400">Наименование</th>
                        <th id="kno" class="border border-gray-200 dark:border-gray-700 p-2 text-center text-gray-800 dark:text-gray-400" style="display: none;">KNO</th>

                        <th id="sum_1" class="border border-gray-200 dark:border-gray-700 p-2 text-center text-gray-800 dark:text-gray-400">Совокупная задолженность на дату (тыс. руб.)</th>
                        <th id="sum_2" class="border border-gray-200 dark:border-gray-700 p-2 text-center text-gray-800 dark:text-gray-400">Совокупная задолженность на дату (тыс. руб.)</th>
                        <th id="sum_3" class="border border-gray-200 dark:border-gray-700 p-2 text-center text-gray-800 dark:text-gray-400">Совокупная задолженность на дату (тыс. руб.)</th>
                        <th id="sum_4" class="border border-gray-200 dark:border-gray-700 p-2 text-center text-gray-800 dark:text-gray-400">Совокупная задолженность на дату (тыс. руб.)</th>
                        <th id="sum_5" class="border border-gray-200 dark:border-gray-700 p-2 text-center text-gray-800 dark:text-gray-400">Совокупная задолженность на дату (тыс. руб.)</th>
                        <th id="sum_6" class="border border-gray-200 dark:border-gray-700 p-2 text-center text-gray-800 dark:text-gray-400">Совокупная задолженность на дату (тыс. руб.)</th>
                        <th id="sum_7" class="border border-gray-200 dark:border-gray-700 p-2 text-center text-gray-800 dark:text-gray-400">Совокупная задолженность на дату (тыс. руб.)</th>

                        <th id="block1" class="border border-gray-200 dark:border-gray-700 p-2 text-center text-gray-800 dark:text-gray-400">Проведение комиссии </th>
                        <th id="block2" class="border border-gray-200 dark:border-gray-700 p-2 text-center text-gray-800 dark:text-gray-400">Результат взаимодействия с НП </th>
                        <th id="block_haveProtocolFile" class="border border-gray-200 dark:border-gray-700 p-2 text-center text-gray-800 dark:text-gray-400">
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-paperclip" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                                <path d="M15 7l-6.5 6.5a1.5 1.5 0 0 0 3 3l6.5 -6.5a3 3 0 0 0 -6 -6l-6.5 6.5a4.5 4.5 0 0 0 9 9l6.5 -6.5"></path>
                            </svg>
                        </th>

                    </tr>
                </thead>
                <tbody>
                </tbody>
            </table>
        </div>
        <button id="moreFilter" class="bg-blue-500 hover:bg-blue-600 text-white font-bold py-2 px-4 rounded-full focus:outline-none focus:ring focus:border-blue-300 mt-5 mb-5 hidden">Загрузить еще плательщиков</button>
    </div>




    <div id="datamodal" class="hs-overlay hidden w-full h-full fixed top-0 left-0 z-[60] overflow-x-hidden overflow-y-auto">
        <input type="hidden" id="user" value='<?= $_SESSION['top-debts']['key'] ?>'>
        <div class="hs-overlay-open:mt-7 hs-overlay-open:opacity-100 hs-overlay-open:duration-500 mt-0 opacity-0 ease-out transition-all lg:max-w-4xl lg:w-full m-3 lg:mx-auto">
            <div class="flex flex-col bg-white border shadow-sm rounded-xl dark:bg-gray-800 dark:border-gray-700 dark:shadow-slate-700/[.7]">
                <div class="flex justify-between items-center py-3 px-4 border-b dark:border-gray-700">
                    <h3 class="font-bold text-gray-800 dark:text-white">
                        Просмотр ИНН <span id='appid'></span>
                    </h3>

                    <button type="button" class="hs-dropdown-toggle inline-flex flex-shrink-0 justify-center items-center h-8 w-8 rounded-md text-gray-500 hover:text-gray-400 focus:outline-none focus:ring-2 focus:ring-gray-400 focus:ring-offset-2 focus:ring-offset-white transition-all text-sm dark:focus:ring-gray-700 dark:focus:ring-offset-gray-800" data-hs-overlay="#datamodal">
                        <span class="sr-only">Close</span>
                        <svg class="w-3.5 h-3.5" width="8" height="8" viewBox="0 0 8 8" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M0.258206 1.00652C0.351976 0.912791 0.479126 0.860131 0.611706 0.860131C0.744296 0.860131 0.871447 0.912791 0.965207 1.00652L3.61171 3.65302L6.25822 1.00652C6.30432 0.958771 6.35952 0.920671 6.42052 0.894471C6.48152 0.868271 6.54712 0.854471 6.61352 0.853901C6.67992 0.853321 6.74572 0.865971 6.80722 0.891111C6.86862 0.916251 6.92442 0.953381 6.97142 1.00032C7.01832 1.04727 7.05552 1.1031 7.08062 1.16454C7.10572 1.22599 7.11842 1.29183 7.11782 1.35822C7.11722 1.42461 7.10342 1.49022 7.07722 1.55122C7.05102 1.61222 7.01292 1.6674 6.96522 1.71352L4.31871 4.36002L6.96522 7.00648C7.05632 7.10078 7.10672 7.22708 7.10552 7.35818C7.10442 7.48928 7.05182 7.61468 6.95912 7.70738C6.86642 7.80018 6.74102 7.85268 6.60992 7.85388C6.47882 7.85498 6.35252 7.80458 6.25822 7.71348L3.61171 5.06702L0.965207 7.71348C0.870907 7.80458 0.744606 7.85498 0.613506 7.85388C0.482406 7.85268 0.357007 7.80018 0.264297 7.70738C0.171597 7.61468 0.119017 7.48928 0.117877 7.35818C0.116737 7.22708 0.167126 7.10078 0.258206 7.00648L2.90471 4.36002L0.258206 1.71352C0.164476 1.61976 0.111816 1.4926 0.111816 1.36002C0.111816 1.22744 0.164476 1.10028 0.258206 1.00652Z" fill="currentColor" />
                        </svg>
                    </button>

                </div>

                <p class="text-center text-md font-medium p-4" id="beta_name"></p>
                <div class="grid grid-cols-5 gap-4 p-4">
                    <!-- ИНН -->
                    <div>
                        <p class="text-sm text-gray-600">ИНН</p>
                        <p id="beta_inn"></p>
                    </div>
                    <!-- Код НО -->
                    <div>
                        <p class="text-sm text-gray-600">Код НО</p>
                        <p id="beta_kno"></p>
                    </div>
                    <!-- ОКТМО -->
                    <div>
                        <p class="text-sm text-gray-600">ОКТМО</p>
                        <p id="beta_oktmo"></p>
                    </div>
                    <!-- Численность сотрудников и их совокупная задолженность-->
                    <div class="col-span-2">
                        <p class="text-sm text-gray-600 whitespace-nowrap">Сотрудники с задолженностью</p>
                        <div class="flex items-center whitespace-nowrap">
                            <p id="workersWithDebt" class="mr-2"></p>
                            <a id="employees_excel" onclick="employeesDownload()" class="" href="javascript:void(0)">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1" stroke="currentColor" class="w-5 h-5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5M16.5 12L12 16.5m0 0L7.5 12m4.5 4.5V3" />
                                </svg>
                            </a>
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-3 gap-4 p-4">
                <!-- кол-во ОН -->
                    <div>
                        <p class="text-sm text-gray-600">Кол-во объектов недвижимости</p>
                        <p id="beta_nedvizh"></p>
                    </div>
                    <!-- кол-во ЗУ -->
                    <div>
                        <p class="text-sm text-gray-600">Кол-во земельных участков</p>
                        <p id="beta_ground"></p>
                    </div>
                    <!-- кол-во ТС -->
                    <div>
                        <p class="text-sm text-gray-600">Кол-во транспортных средств</p>
                        <p id="beta_ts"></p>
                    </div>
                </div>

                

                <div class="grid grid-cols-3 gap-4 p-4 -mt-4">
                    <div class="col-span-3">
                        <p class="text-sm text-gray-600">Адрес</p>
                        <p id="beta_address"></p>
                    </div>
                    <!-- ОКВЭД -->
                    <div class="col-span-3">
                        <p class="text-sm text-gray-600">ОКВЭД</p>
                        <p id="beta_okved"></p>
                    </div>
                    <!-- Выручка и среднесписочная численность  за 3 года -->
                    <div class="col-span-3 grid grid-cols-2 gap-4">
                        <!-- Совокупная задолженность -->
                        <div class="space-y-2">
                            <p class="text-sm text-gray-600 font-medium">Выручка</p>
                            <div>
                                <div><span class="text-sm text-gray-600">2024: </span><span id="revenue_current_2024"></span></div>
                                <div><span class="text-sm text-gray-600">2023: </span><span id="revenue_current_year"></span></div>
                                <div><span class="text-sm text-gray-600">2022: </span><span id="revenue_last_year"></span></div>
                                <div><span class="text-sm text-gray-600">2021: </span><span id="revenue_year_before_last"></span></div>
                            </div>
                        </div>
                        <!-- Задолженность перед регионом -->
                        <div class="space-y-2">
                            <p class="text-sm text-gray-600 font-medium">Среднесписочная численность</p>
                            <div>
                                <div><span class="text-sm text-gray-600">2024: </span><span id="avr_headcnt_2024"></span></div>
                                <div><span class="text-sm text-gray-600">2023: </span><span id="avr_headcnt"></span></div>
                                <div><span class="text-sm text-gray-600">2022: </span><span id="avr_headcnt_prev_year"></span></div>
                                <div><span class="text-sm text-gray-600">2021: </span><span id="avr_headcnt_prev_prev_year"></span></div>
                            </div>
                        </div>
                    </div>

                    <!-- Задолженности -->
                    <div class="col-span-3 grid grid-cols-2 gap-4">
                        <!-- Совокупная задолженность -->
                        <div class="space-y-2" id="total_debt">
                            <p class="text-sm text-gray-600 font-medium">Сальдо ЕНС</p>
                            <div class="data-container"></div>
                        </div>

                        <!-- Задолженность перед регионом -->
                        <div class="space-y-2 hidden" id="region_debt">
                            <p class="text-sm text-gray-600 font-medium">Задолженность перед регионом с учетом пени, справочная информация</p>
                            <div class="data-container"></div>
                        </div>
                        <!-- Пустой div для выравнивания grid -->
                        <div id="emptyDiv" class="block"></div>
                    </div>
                </div>
                <div class="p-4 -mt-4">
                    <div>
                        <!-- Заголовок спойлера с иконкой стрелки -->
                        <button id="toggleSpoilerSaldo" class="flex items-center text-l font-semibold mb-3 text-gray-800 dark:text-gray-400 cursor-pointer">
                            <span>Данные за предыдущие периоды</span>
                            <svg id="downArrowSaldo" class="w-6 h-6 ml-2" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                                <path fill-rule="evenodd" d="M4.293 7.293a1 1 0 011.414 0L10 11.586l4.293-4.293a1 1 0 111.414 1.414l-5 5a1 1 0 01-1.414 0l-5-5a1 1 0 010-1.414z" clip-rule="evenodd"></path>
                            </svg>
                            <svg id="upArrowSaldo" class="w-6 h-6 ml-2 hidden" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                                <path fill-rule="evenodd" d="M15.707 12.707a1 1 0 01-1.414 0L10 8.414l-4.293 4.293a1 1 0 01-1.414-1.414l5-5a1 1 0 011.414 0l5 5a1 1 0 010 1.414z" clip-rule="evenodd"></path>
                            </svg>
                        </button>

                        <!-- Содержимое спойлера -->
                        <div class="col-span-3 grid grid-cols-2 gap-4">
                            <div id="spoilerContentSaldo" class="hidden">
                                <p class="text-sm text-gray-600 font-medium">Сальдо ЕНС</p>
                                <div id="prevListSaldo" class="">
                                </div>
                            </div>
                            <div id="spoilerContentKnsum" class="hidden">
                                <p class="text-sm text-gray-600 font-medium">Задолженность перед регионом</p>
                                <div id="prevListKnsum" class="">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="mt-4 border-b border-gray-200 dark:border-gray-700"></div>
                <div class="p-4 -mt-4">
                    <div>
                        <!-- Заголовок спойлера -->
                        <div class="flex items-center text-l font-semibold mb-3 text-gray-800 dark:text-gray-400 cursor-pointer">
                            <span>Меры взыскания</span>
                        </div>

                        <!-- Содержимое спойлера -->
                        <div class="grid grid-cols-2 gap-4 p-4">
               
            <div>
                   <p class="text-sm text-gray-600">Наличие требования</p>
                   <p id="is_requirement"></p>
               </div>
               
               <div>
                   <p class="text-sm text-gray-600">Наличие решения 46ст</p>
                   <p id="is_result_46"></p>
               </div>
              
               <div>
                   <p class="text-sm text-gray-600">Кол-во постановлений 47ст</p>
                   <p id="resolution_47_count"></p>
               </div>

               <div>
                   <p class="text-sm text-gray-600">Остаток задолженности по 47ст</p>
                   <p id="resolution_47_debt"></p>
               </div>

               <div>
                   <p class="text-sm text-gray-600">Кол-во ЗВСП по 48ст</p>
                   <p id="zvsp_count"></p>
               </div>
              
               <div>
                   <p class="text-sm text-gray-600">Остаток задолженности по ЗВСП</p>
                   <p id="zvsp_debt"></p>
               </div>
           </div>
                        
                    </div>
                </div>








                <div class="mt-4 border-b border-gray-200 dark:border-gray-700"></div>
                <div class="p-4 flex">
                    <div class="w-1/2">
                        <h3 class="text-xl font-semibold mb-3 text-gray-800 dark:text-gray-400">Проведение комиссии</h3>
                        <div class="max-w-sm">
                            <!-- <label for="commisson" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Статус комиссии:</label> -->
                            <select id="commisson" name="commisson" class="mt-1 block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm rounded-md dark:bg-gray-800 dark:border-gray-700 dark:text-white">
                                <option value="n" disabled selected>--Выберите статус комиссии--</option>

                                <option value="prigloshen">Не требуется проведение комиссии</option>
                                <option value="proveden">Комиссия проведена</option>
                                <option value="neyavka">Неявка на комиссию</option>
                            </select>
                        </div>

                    </div>
                    <div class="w-1/2">
                        <h3 class="text-xl font-semibold mb-3 text-gray-800 dark:text-gray-400">Результат взаимодействия с НП</h3>
                        <div class="max-w-sm">
                            <!-- <label for="commissionResult" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Статус комиссии:</label> -->
                            <select id="commissionResult" name="commissionResult" class="mt-1 block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm rounded-md dark:bg-gray-800 dark:border-gray-700 dark:text-white">
                                <option value="n" disabled selected>--Выберите статус--</option>
                                <option value="pogasit_v_techenie_mesiaca">Долг погашен</option>
                                <option value="pogasit_v_techenie_nedeli">Погасит в течение месяца</option>
                                <option value="pogasit_v_techenie_kvartala">Погасит в течение квартала</option>
                                <option value="soglasie_na_oplaty">Согласие на оплату после поступления денежных средств от дебитора</option>
                                <option value="utochnennaya_nd_prevyshaet">Представлена уточненная НД с суммой, превышающей начисления</option>
                                <option value="vopros_o_otsrochke_rassrochke">Рассматривается вопрос о предоставлении отсрочки/рассрочки</option>
                                <option value="reshenie_ob_otlozhenii">Есть решение об отложении мер взыскания</option>
                                <option value="klient_ploshchadki_restrukturizatsii_dolga">НП "На особом контроле"</option>
                                <option value="otkaz_ot_pogasheniya_dolga">Клиент "Площадки реструктуризации долга"</option>
                                <option value="zadolzhennost_osparivaetsya">Задолженность оспаривается</option>
                                <option value="dolg_pogashen">Отказ от погашения долга</option>
                                <option value="dolg_spisat">Долг подлежит списанию</option>
                                <option value="migrate">НП в отчетном квартале - мигрировал</option>
                                <option value="liquid">НП в отчетном квартале - ликвидирован</option>
                                <option value="death">НП в отчетном квартале - исключен в связи со смертью</option>
                                <option value="realization">НП в отчетном квартале - гражданин признан банкротом/реализация имущества</option>
                                <option value="bankrot">НП в отчетном квартале - конкурсное производство</option>
                            </select>
                        </div>
                    </div>

                </div>

                <div class="p-4 flex">
                    <div class="w-1/2">
                        <h3 class="text-xl font-semibold mb-3 text-gray-800 dark:text-gray-400">Дата проведения комиссии</h3>
                        <div class="max-w-sm">
                            <label for="interactionDate" class="block text-sm font-medium text-gray-700 dark:text-gray-300"></label>
                            <input id="interactionDate" name="interactionDate" type="date" class="mt-1 block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm rounded-md dark:bg-gray-800 dark:border-gray-700 dark:text-white">
                        </div>
                    </div>
                </div>
                <div class="p-4">
                    <div class="grid space-y-3">
                        <div class="relative flex items-start">
                            <div class="flex items-center h-5 mt-1">
                                <input id="measures" name="measures" type="checkbox" class="border-gray-200 rounded text-blue-600 focus:ring-blue-500 dark:bg-gray-800 dark:border-gray-700 dark:checked:bg-blue-500 dark:checked:border-blue-500 dark:focus:ring-offset-gray-800" aria-describedby="add_info8-description">
                            </div>
                            <label for="measures" class="ml-3">
                                <span class="block text-sm font-semibold text-gray-800 dark:text-gray-300">Меры воздействия со стороны региональных / местных органов власти</span>
                                <span id="measures-description" class="block text-sm text-gray-600 dark:text-gray-500">прокуратура, правоохранительные органы, ФССП и ФОИВ</span>
                            </label>
                        
                        </div>
                        <div class="relative flex items-start">
                            <div class="flex items-center h-5 mt-1">
                                <input id="administration" name="administration" type="checkbox" class="border-gray-200 rounded text-blue-600 focus:ring-blue-500 dark:bg-gray-800 dark:border-gray-700 dark:checked:bg-blue-500 dark:checked:border-blue-500 dark:focus:ring-offset-gray-800" aria-describedby="add_info8-description">
                            </div>
                            <label for="administration" class="ml-3">
                                <span class="block text-sm font-semibold text-gray-800 dark:text-gray-300">Участие в комиссии представителей органов государственной власти (ОГВ)</span>
                                <span class="block text-sm font-semibold text-gray-800 dark:text-gray-300">и органов местного самоуправления (ОМСУ)</span>
                            </label>

                        </div>
                    </div>
                </div>
                <div class="p-4 flex">
                    <div class="w-1/2">
                        <h3 class="text-xl font-semibold mb-3 text-gray-800 dark:text-gray-400">Примечание к комиссии</h3>
                        <div class="max-w-sm">
                            <textarea class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" id="commissionComment" placeholder="Введите сообщение..." rows="5" maxlength="500"></textarea>
                        </div>
                    </div>
                </div>
                <div class="p-4 flex">
                    <div class="w-1/2">
                        <button class="flex items-center text-xl font-semibold mb-3 text-gray-800 dark:text-gray-400 cursor-pointer">
                            <span>Файл протокола</span>
                        </button>
                        <div id="files" class="max-w-sm">
                            <input type="file" id="fileInput" style="display: none">
                            <button type="button" id="uploadButton" class="bg-blue-500 text-white px-4 py-2 rounded disabled:opacity-25">Выбрать файл</button>
                            <div id="uploadSuccess" class="hidden text-green-500 mt-2"></div>
                            <!-- Список файлов -->
                            <ul id="fileList" class="mt-1"></ul>
                        </div>
                    </div>
                </div>
                <div class="p-4 flex">
                    <div class="w-1/2">
                        <!-- Заголовок спойлера с иконкой стрелки -->
                        <button id="toggleSpoiler" class="flex items-center text-xl font-semibold mb-3 text-gray-800 dark:text-gray-400 cursor-pointer">
                            <span>История изменений</span>
                            <svg id="downArrow" class="w-6 h-6 ml-2" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                                <path fill-rule="evenodd" d="M4.293 7.293a1 1 0 011.414 0L10 11.586l4.293-4.293a1 1 0 111.414 1.414l-5 5a1 1 0 01-1.414 0l-5-5a1 1 0 010-1.414z" clip-rule="evenodd"></path>
                            </svg>
                            <svg id="upArrow" class="w-6 h-6 ml-2 hidden" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                                <path fill-rule="evenodd" d="M15.707 12.707a1 1 0 01-1.414 0L10 8.414l-4.293 4.293a1 1 0 01-1.414-1.414l5-5a1 1 0 011.414 0l5 5a1 1 0 010 1.414z" clip-rule="evenodd"></path>
                            </svg>
                        </button>

                        <!-- Содержимое спойлера -->
                        <div id="spoilerContent" class="max-w-sm hidden">
                            <div id="actionList" class="">
                            </div>
                        </div>


                    </div>
                </div>

                <div class="flex justify-end items-center gap-x-2 py-3 px-4 border-t dark:border-gray-700">
                    <div id="dismiss-alert" hidden class="hs-removing:translate-x-5 hs-removing:opacity-0 transition duration-300 bg-teal-50 border border-teal-200 rounded-md p-2" role="alert">
                        <div class="flex">
                            <div class="flex-shrink-0">
                                <svg class="h-3 w-3 text-teal-400 mt-0.5" xmlns="http://www.w3.org/2000/svg" width="12" height="12" fill="currentColor" viewBox="0 0 16 16">
                                    <path d="M16 8A8 8 0 1 1 0 8a8 8 0 0 1 16 0zm-3.97-3.03a.75.75 0 0 0-1.08.022L7.477 9.417 5.384 7.323a.75.75 0 0 0-1.06 1.06L6.97 11.03a.75.75 0 0 0 1.079-.02l3.992-4.99a.75.75 0 0 0-.01-1.05z" />
                                </svg>
                            </div>
                            <div class="ml-2">
                                <div class="text-xs text-teal-800 font-medium">
                                    Успешно сохранено.
                                </div>
                            </div>
                            <div class="pl-2 ml-auto">
                                <div class="-mx-1.5 -my-1.5">
                                    <button type="button" class="inline-flex bg-teal-50 rounded-md p-1 text-teal-500 hover:bg-teal-100 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-offset-teal-50 focus:ring-teal-600" data-hs-remove-element="#dismiss-alert">
                                        <span class="sr-only">Dismiss</span>
                                        <svg class="h-2 w-2" width="12" height="12" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                                            <path d="M0.92524 0.687069C1.126 0.486219 1.39823 0.373377 1.68209 0.373377C1.96597 0.373377 2.2382 0.486219 2.43894 0.687069L8.10514 6.35813L13.7714 0.687069C13.8701 0.584748 13.9882 0.503105 14.1188 0.446962C14.2494 0.39082 14.3899 0.361248 14.5321 0.360026C14.6742 0.358783 14.8151 0.38589 14.9468 0.439762C15.0782 0.493633 15.1977 0.573197 15.2983 0.673783C15.3987 0.774389 15.4784 0.894026 15.5321 1.02568C15.5859 1.15736 15.6131 1.29845 15.6118 1.44071C15.6105 1.58297 15.5809 1.72357 15.5248 1.85428C15.4688 1.98499 15.3872 2.10324 15.2851 2.20206L9.61883 7.87312L15.2851 13.5441C15.4801 13.7462 15.588 14.0168 15.5854 14.2977C15.5831 14.5787 15.4705 14.8474 15.272 15.046C15.0735 15.2449 14.805 15.3574 14.5244 15.3599C14.2437 15.3623 13.9733 15.2543 13.7714 15.0591L8.10514 9.38812L2.43894 15.0591C2.23704 15.2543 1.96663 15.3623 1.68594 15.3599C1.40526 15.3574 1.13677 15.2449 0.938279 15.046C0.739807 14.8474 0.627232 14.5787 0.624791 14.2977C0.62235 14.0168 0.730236 13.7462 0.92524 13.5441L6.59144 7.87312L0.92524 2.20206C0.724562 2.00115 0.611816 1.72867 0.611816 1.44457C0.611816 1.16047 0.724562 0.887983 0.92524 0.687069Z" fill="currentColor" />
                                        </svg>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <button type="button" class="hs-dropdown-toggle py-2 px-4 inline-flex justify-center items-center gap-2 rounded-md border font-medium bg-white text-gray-700 shadow-sm align-middle hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-offset-white focus:ring-blue-600 transition-all text-sm dark:bg-slate-900 dark:hover:bg-slate-800 dark:border-gray-700 dark:text-gray-400 dark:hover:text-white dark:focus:ring-offset-gray-800" data-hs-overlay="#datamodal">
                        Закрыть
                    </button>
                    <button id="saveButton" class="py-2 px-4 inline-flex justify-center items-center gap-2 rounded-md border border-transparent font-semibold bg-blue-500 text-white hover:bg-blue-600  focus:ring-offset-2 transition-all text-sm" href="#">
                        <span id="saving_text">Сохранить</span>
                        <span id="saving_animation" class="animate-spin inline-block w-4 h-4 border-[3px] border-current border-t-transparent text-white rounded-full" role="status" aria-label="loading">
                        </span>
                            </button>
                </div>
            </div>
        </div>

    </div>



    <div id="addRecordModal" class="hs-overlay hidden w-full h-full fixed top-0 left-0 z-[60] overflow-x-hidden overflow-y-auto" style="z-index:99990!important;" data-hs-overlay-backdrop="static">
        <div class="hs-overlay-open:mt-7 hs-overlay-open:opacity-100 hs-overlay-open:duration-500 mt-0 opacity-0 ease-out transition-all lg:max-w-5xl lg:w-full m-3 lg:mx-auto">
            <form id="addRecordForm" method="post" class="flex flex-col bg-white border shadow-sm rounded-xl dark:bg-gray-800 dark:border-gray-700 dark:shadow-slate-700/[.7]">
                <input type="hidden" name="user" value="<?= $_SESSION['top-debts']['key'] ?>">
                <input type="hidden" id="add_record_period" name="period" value="">
                <input type="hidden" id="add_record_region" name="region" value="">

                <div class="flex justify-between items-center py-3 px-4 border-b dark:border-gray-700">
                    <h3 class="font-bold text-gray-800 dark:text-white">
                        Добавление записи в таблицу
                    </h3>
                    <button type="button" class="add-record-close hs-dropdown-toggle inline-flex flex-shrink-0 justify-center items-center h-8 w-8 rounded-md text-gray-500 hover:text-gray-400 focus:outline-none focus:ring-2 focus:ring-gray-400 focus:ring-offset-2 focus:ring-offset-white transition-all text-sm dark:focus:ring-gray-700 dark:focus:ring-offset-gray-800">
                        <span class="sr-only">Close</span>
                        <svg class="w-3.5 h-3.5" width="8" height="8" viewBox="0 0 8 8" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M0.258206 1.00652C0.351976 0.912791 0.479126 0.860131 0.611706 0.860131C0.744296 0.860131 0.871447 0.912791 0.965207 1.00652L3.61171 3.65302L6.25822 1.00652C6.30432 0.958771 6.35952 0.920671 6.42052 0.894471C6.48152 0.868271 6.54712 0.854471 6.61352 0.853901C6.67992 0.853321 6.74572 0.865971 6.80722 0.891111C6.86862 0.916251 6.92442 0.953381 6.97142 1.00032C7.01832 1.04727 7.05552 1.1031 7.08062 1.16454C7.10572 1.22599 7.11842 1.29183 7.11782 1.35822C7.11722 1.42461 7.10342 1.49022 7.07722 1.55122C7.05102 1.61222 7.01292 1.6674 6.96522 1.71352L4.31871 4.36002L6.96522 7.00648C7.05632 7.10078 7.10672 7.22708 7.10552 7.35818C7.10442 7.48928 7.05182 7.61468 6.95912 7.70738C6.86642 7.80018 6.74102 7.85268 6.60992 7.85388C6.47882 7.85498 6.35252 7.80458 6.25822 7.71348L3.61171 5.06702L0.965207 7.71348C0.870907 7.80458 0.744606 7.85498 0.613506 7.85388C0.482406 7.85268 0.357007 7.80018 0.264297 7.70738C0.171597 7.61468 0.119017 7.48928 0.117877 7.35818C0.116737 7.22708 0.167126 7.10078 0.258206 7.00648L2.90471 4.36002L0.258206 1.71352C0.164476 1.61976 0.111816 1.4926 0.111816 1.36002C0.111816 1.22744 0.164476 1.10028 0.258206 1.00652Z" fill="currentColor" />
                        </svg>
                    </button>
                </div>

                <div class="p-4 space-y-6 max-h-[75vh] overflow-y-auto">
                    <div id="addRecordError" class="hidden bg-red-50 border border-red-200 text-red-700 text-sm rounded-md p-3"></div>
                    <div id="addRecordSuccess" class="hidden bg-teal-50 border border-teal-200 text-teal-700 text-sm rounded-md p-3">Запись успешно добавлена.</div>

                    <div>
                        <h4 class="text-lg font-semibold mb-3 text-gray-800 dark:text-gray-400">Основные сведения</h4>
                        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                            <div class="md:col-span-2">
                                <label class="block text-sm text-gray-600 mb-1" for="add_name">Наименование НП *</label>
                                <input id="add_name" name="name" type="text" required class="block w-full py-2 px-3 border-gray-300 rounded-md shadow-sm dark:bg-gray-800 dark:border-gray-700 dark:text-white">
                            </div>
                            <div>
                                <label class="block text-sm text-gray-600 mb-1" for="add_inn">ИНН *</label>
                                <input id="add_inn" name="inn" type="text" required maxlength="12" class="block w-full py-2 px-3 border-gray-300 rounded-md shadow-sm dark:bg-gray-800 dark:border-gray-700 dark:text-white">
                            </div>
                            <div>
                                <label class="block text-sm text-gray-600 mb-1" for="add_kno">Код НО *</label>
                                <input id="add_kno" name="kno" type="text" required class="block w-full py-2 px-3 border-gray-300 rounded-md shadow-sm dark:bg-gray-800 dark:border-gray-700 dark:text-white">
                            </div>
                            <div>
                                <label class="block text-sm text-gray-600 mb-1" for="add_oktmo">ОКТМО *</label>
                                <input id="add_oktmo" name="oktmo" type="text" required class="block w-full py-2 px-3 border-gray-300 rounded-md shadow-sm dark:bg-gray-800 dark:border-gray-700 dark:text-white">
                            </div>
                            <div>
                                <label class="block text-sm text-gray-600 mb-1" for="add_count_nedvizh">Кол-во объектов недвижимости *</label>
                                <input id="add_count_nedvizh" name="count_nedvizh" type="number" min="0" step="1" required class="block w-full py-2 px-3 border-gray-300 rounded-md shadow-sm dark:bg-gray-800 dark:border-gray-700 dark:text-white">
                            </div>
                            <div>
                                <label class="block text-sm text-gray-600 mb-1" for="add_count_ground">Кол-во земельных участков *</label>
                                <input id="add_count_ground" name="count_ground" type="number" min="0" step="1" required class="block w-full py-2 px-3 border-gray-300 rounded-md shadow-sm dark:bg-gray-800 dark:border-gray-700 dark:text-white">
                            </div>
                            <div>
                                <label class="block text-sm text-gray-600 mb-1" for="add_count_transport">Кол-во транспортных средств *</label>
                                <input id="add_count_transport" name="count_transport" type="number" min="0" step="1" required class="block w-full py-2 px-3 border-gray-300 rounded-md shadow-sm dark:bg-gray-800 dark:border-gray-700 dark:text-white">
                            </div>
                            <div class="md:col-span-4">
                                <label class="block text-sm text-gray-600 mb-1" for="add_address">Адрес *</label>
                                <input id="add_address" name="address" type="text" required class="block w-full py-2 px-3 border-gray-300 rounded-md shadow-sm dark:bg-gray-800 dark:border-gray-700 dark:text-white">
                            </div>
                            <div class="md:col-span-4">
                                <label class="block text-sm text-gray-600 mb-1" for="add_okved">ОКВЭД *</label>
                                <input id="add_okved" name="okved" type="text" required placeholder="Например: 27.11.1" class="block w-full py-2 px-3 border-gray-300 rounded-md shadow-sm dark:bg-gray-800 dark:border-gray-700 dark:text-white">
                            </div>
                        </div>
                    </div>

                    <div>
                        <h4 class="text-lg font-semibold mb-3 text-gray-800 dark:text-gray-400">Сотрудники с задолженностью</h4>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm text-gray-600 mb-1" for="add_workers_count">Количество сотрудников</label>
                                <input id="add_workers_count" name="workers_count" type="number" min="0" step="1" class="block w-full py-2 px-3 border-gray-300 rounded-md shadow-sm dark:bg-gray-800 dark:border-gray-700 dark:text-white">
                            </div>
                            <div>
                                <label class="block text-sm text-gray-600 mb-1" for="add_workers_debt">Сумма задолженности сотрудников</label>
                                <input id="add_workers_debt" name="workers_debt" type="number" min="0" step="0.01" class="block w-full py-2 px-3 border-gray-300 rounded-md shadow-sm dark:bg-gray-800 dark:border-gray-700 dark:text-white">
                            </div>
                        </div>
                    </div>

                    <div>
                        <h4 class="text-lg font-semibold mb-3 text-gray-800 dark:text-gray-400">Выручка и среднесписочная численность</h4>
                        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                            <div><label class="block text-sm text-gray-600 mb-1">Выручка 2024</label><input name="revenue_current_2024" type="number" step="0.01" class="block w-full py-2 px-3 border-gray-300 rounded-md shadow-sm dark:bg-gray-800 dark:border-gray-700 dark:text-white"></div>
                            <div><label class="block text-sm text-gray-600 mb-1">Выручка 2023</label><input name="revenue" type="number" step="0.01" class="block w-full py-2 px-3 border-gray-300 rounded-md shadow-sm dark:bg-gray-800 dark:border-gray-700 dark:text-white"></div>
                            <div><label class="block text-sm text-gray-600 mb-1">Выручка 2022</label><input name="revenue_prev_year" type="number" step="0.01" class="block w-full py-2 px-3 border-gray-300 rounded-md shadow-sm dark:bg-gray-800 dark:border-gray-700 dark:text-white"></div>
                            <div><label class="block text-sm text-gray-600 mb-1">Выручка 2021</label><input name="revenue_prev_prev_year" type="number" step="0.01" class="block w-full py-2 px-3 border-gray-300 rounded-md shadow-sm dark:bg-gray-800 dark:border-gray-700 dark:text-white"></div>
                            <div><label class="block text-sm text-gray-600 mb-1">ССЧ 2024</label><input name="avr_headcnt_2024" type="number" step="1" class="block w-full py-2 px-3 border-gray-300 rounded-md shadow-sm dark:bg-gray-800 dark:border-gray-700 dark:text-white"></div>
                            <div><label class="block text-sm text-gray-600 mb-1">ССЧ 2023</label><input name="avr_headcnt" type="number" step="1" class="block w-full py-2 px-3 border-gray-300 rounded-md shadow-sm dark:bg-gray-800 dark:border-gray-700 dark:text-white"></div>
                            <div><label class="block text-sm text-gray-600 mb-1">ССЧ 2022</label><input name="avr_headcnt_prev_year" type="number" step="1" class="block w-full py-2 px-3 border-gray-300 rounded-md shadow-sm dark:bg-gray-800 dark:border-gray-700 dark:text-white"></div>
                            <div><label class="block text-sm text-gray-600 mb-1">ССЧ 2021</label><input name="avr_headcnt_prev_prev_year" type="number" step="1" class="block w-full py-2 px-3 border-gray-300 rounded-md shadow-sm dark:bg-gray-800 dark:border-gray-700 dark:text-white"></div>
                        </div>
                    </div>

                    <div>
                        <div class="flex items-center justify-between mb-3">
                            <h4 class="text-lg font-semibold text-gray-800 dark:text-gray-400">Сальдо ЕНС и задолженность перед регионом</h4>
                            <span id="addSaldoDatesHint" class="text-sm text-gray-500"></span>
                        </div>
                        <p class="text-sm text-gray-600 mb-3">Даты фиксируются автоматически по выбранному кварталу: 1 и 26 число каждого месяца квартала, для IV квартала дополнительно конец года.</p>
                        <div id="addSaldoRows" class="space-y-3"></div>
                    </div>

                    <div class="border-t pt-4 dark:border-gray-700">
                        <h4 class="text-lg font-semibold mb-3 text-gray-800 dark:text-gray-400">Меры взыскания *</h4>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm text-gray-600 mb-1" for="add_is_requirement">Наличие требования *</label>
                                <select id="add_is_requirement" name="is_requirement" required class="block w-full py-2 px-3 border-gray-300 rounded-md shadow-sm dark:bg-gray-800 dark:border-gray-700 dark:text-white">
                                    <option value="">Выберите</option>
                                    <option value="1">Да</option>
                                    <option value="0">Нет</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm text-gray-600 mb-1" for="add_is_result_46">Наличие решения 46ст *</label>
                                <select id="add_is_result_46" name="is_result_46" required class="block w-full py-2 px-3 border-gray-300 rounded-md shadow-sm dark:bg-gray-800 dark:border-gray-700 dark:text-white">
                                    <option value="">Выберите</option>
                                    <option value="1">Да</option>
                                    <option value="0">Нет</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm text-gray-600 mb-1" for="add_resolution_47_count">Кол-во постановлений 47ст *</label>
                                <input id="add_resolution_47_count" name="resolution_47_count" type="number" min="0" step="1" required class="block w-full py-2 px-3 border-gray-300 rounded-md shadow-sm dark:bg-gray-800 dark:border-gray-700 dark:text-white">
                            </div>
                            <div>
                                <label class="block text-sm text-gray-600 mb-1" for="add_resolution_47_debt">Остаток задолженности по 47ст *</label>
                                <input id="add_resolution_47_debt" name="resolution_47_debt" type="number" min="0" step="0.01" required class="block w-full py-2 px-3 border-gray-300 rounded-md shadow-sm dark:bg-gray-800 dark:border-gray-700 dark:text-white">
                            </div>
                            <div>
                                <label class="block text-sm text-gray-600 mb-1" for="add_zvsp_count">Кол-во ЗВСП по 48ст *</label>
                                <input id="add_zvsp_count" name="zvsp_count" type="number" min="0" step="1" required class="block w-full py-2 px-3 border-gray-300 rounded-md shadow-sm dark:bg-gray-800 dark:border-gray-700 dark:text-white">
                            </div>
                            <div>
                                <label class="block text-sm text-gray-600 mb-1" for="add_zvsp_debt">Остаток задолженности по ЗВСП *</label>
                                <input id="add_zvsp_debt" name="zvsp_debt" type="number" min="0" step="0.01" required class="block w-full py-2 px-3 border-gray-300 rounded-md shadow-sm dark:bg-gray-800 dark:border-gray-700 dark:text-white">
                            </div>
                        </div>
                    </div>

                    <div class="border-t pt-4 dark:border-gray-700">
                        <h4 class="text-lg font-semibold mb-3 text-gray-800 dark:text-gray-400">Проведение комиссии</h4>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm text-gray-600 mb-1" for="add_commisson">Проведение комиссии</label>
                                <select id="add_commisson" name="commissonValue" class="block w-full py-2 px-3 border-gray-300 rounded-md shadow-sm dark:bg-gray-800 dark:border-gray-700 dark:text-white">
                                    <option value="">--Выберите статус комиссии--</option>
                                    <option value="Не требуется проведение комиссии">Не требуется проведение комиссии</option>
                                    <option value="Комиссия проведена">Комиссия проведена</option>
                                    <option value="Неявка на комиссию">Неявка на комиссию</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm text-gray-600 mb-1" for="add_commissionResult">Результат взаимодействия с НП</label>
                                <select id="add_commissionResult" name="commissionResult" class="block w-full py-2 px-3 border-gray-300 rounded-md shadow-sm dark:bg-gray-800 dark:border-gray-700 dark:text-white">
                                    <option value="">--Выберите статус--</option>
                                    <option value="Долг погашен">Долг погашен</option>
                                    <option value="Погасит в течение месяца">Погасит в течение месяца</option>
                                    <option value="Погасит в течение квартала">Погасит в течение квартала</option>
                                    <option value="Согласие на оплату после поступления денежных средств от дебитора">Согласие на оплату после поступления денежных средств от дебитора</option>
                                    <option value="Представлена уточненная НД с суммой, превышающей начисления">Представлена уточненная НД с суммой, превышающей начисления</option>
                                    <option value="Рассматривается вопрос о предоставлении отсрочки/рассрочки">Рассматривается вопрос о предоставлении отсрочки/рассрочки</option>
                                    <option value="Есть решение об отложении мер взыскания">Есть решение об отложении мер взыскания</option>
                                    <option value="НП &quot;На особом контроле&quot;">НП "На особом контроле"</option>
                                    <option value="Клиент &quot;Площадки реструктуризации долга&quot;">Клиент "Площадки реструктуризации долга"</option>
                                    <option value="Задолженность оспаривается">Задолженность оспаривается</option>
                                    <option value="Отказ от погашения долга">Отказ от погашения долга</option>
                                    <option value="Долг подлежит списанию">Долг подлежит списанию</option>
                                    <option value="НП в отчетном квартале - мигрировал">НП в отчетном квартале - мигрировал</option>
                                    <option value="НП в отчетном квартале - ликвидирован">НП в отчетном квартале - ликвидирован</option>
                                    <option value="НП в отчетном квартале - исключен в связи со смертью">НП в отчетном квартале - исключен в связи со смертью</option>
                                    <option value="НП в отчетном квартале - гражданин признан банкротом/реализация имущества">НП в отчетном квартале - гражданин признан банкротом/реализация имущества</option>
                                    <option value="НП в отчетном квартале - конкурсное производство">НП в отчетном квартале - конкурсное производство</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm text-gray-600 mb-1" for="add_interactionDate">Дата проведения комиссии</label>
                                <input id="add_interactionDate" name="interactionDate" type="date" class="block w-full py-2 px-3 border-gray-300 rounded-md shadow-sm dark:bg-gray-800 dark:border-gray-700 dark:text-white">
                            </div>
                            <div class="space-y-3 pt-6">
                                <label class="flex items-start gap-3 text-sm text-gray-800 dark:text-gray-300">
                                    <input name="measures" value="1" type="checkbox" class="mt-1 border-gray-200 rounded text-blue-600 focus:ring-blue-500 dark:bg-gray-800 dark:border-gray-700">
                                    <span>Меры воздействия со стороны региональных / местных органов власти</span>
                                </label>
                                <label class="flex items-start gap-3 text-sm text-gray-800 dark:text-gray-300">
                                    <input name="administration" value="1" type="checkbox" class="mt-1 border-gray-200 rounded text-blue-600 focus:ring-blue-500 dark:bg-gray-800 dark:border-gray-700">
                                    <span>Участие в комиссии представителей ОГВ и ОМСУ</span>
                                </label>
                            </div>
                            <div class="md:col-span-2">
                                <label class="block text-sm text-gray-600 mb-1" for="add_commissionComment">Примечание к комиссии</label>
                                <textarea id="add_commissionComment" name="commissionComment" rows="4" maxlength="500" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline dark:bg-gray-800 dark:border-gray-700 dark:text-white" placeholder="Введите сообщение..."></textarea>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="flex justify-end items-center gap-x-2 py-3 px-4 border-t dark:border-gray-700">
                    <button type="button" class="add-record-close hs-dropdown-toggle py-2 px-4 inline-flex justify-center items-center gap-2 rounded-md border font-medium bg-white text-gray-700 shadow-sm align-middle hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-offset-white focus:ring-blue-600 transition-all text-sm dark:bg-slate-900 dark:hover:bg-slate-800 dark:border-gray-700 dark:text-gray-400 dark:hover:text-white dark:focus:ring-offset-gray-800">
                        Закрыть
                    </button>
                    <button id="saveAddRecordButton" type="submit" class="py-2 px-4 inline-flex justify-center items-center gap-2 rounded-md border border-transparent font-semibold bg-blue-500 text-white hover:bg-blue-600 focus:ring-offset-2 transition-all text-sm" style="background-color:#2563eb!important;color:#fff!important;border-color:#2563eb!important;">
                        <span id="saveAddRecordText">Сохранить запись</span>
                        <span id="saveAddRecordSpinner" class="hidden animate-spin inline-block w-4 h-4 border-[3px] border-current border-t-transparent text-white rounded-full" role="status" aria-label="loading"></span>
                    </button>
                </div>
            </form>
        </div>
    </div>




    <div id="feedbackAlert" class="fixed mt-8 top-0 right-0 z-[60] max-w-2xl  mx-auto p-6 ">
        <div class="p-4 bg-white border border-gray-200 rounded-xl shadow-sm dark:bg-gray-800 dark:border-gray-700">
            <div class="flex gap-x-4">

            
                <!--<p class="text-md text-gray-800 dark:text-gray-200">
                   Уважаемые коллеги! Отражение проведенной работы и подгрузка протоколов по кандидатам за IV квартал 2025 года доступна до 15.01.2026 17:00 МСК. После указанного срока внесение данных будет невозможно, т.к. данные будут в Сервисе зафиксированы.
                </p>-->

                 <p class="text-md text-gray-800 dark:text-gray-200">
			        У вас есть примеры положительной практики ведения межведомственных комиссий?
                    Оставляйте их на 
                    <split class="inline-flex items-center gap-x-1.5 text-red-700">странице обратной связи</split>
                    для дальнейшего опубликования в сервисе
                    Сотрудники других ТНО смогут применять их в практическом использовании!
                </p>

                <!--<p class="text-ms text-gray-800">
                    По новым добавленным кандидатам (письмо МИУДОЛ от 17.12.2025 № 17-05/01717) информацию о завершении работы 
                    по проведению комиссий необходимо штатно заполнить в сервисе в порядке, предусмотренном Директивой в срок 
                    <a class="font-bold">не позднее 24.12.2025.</a>
                </p>-->

                <div>
                    <button type="button" class="inline-flex rounded-full p-2 text-gray-500 hover:bg-gray-300 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-offset-gray-50 focus:ring-gray-600  dark:hover:bg-gray-600 dark:text-gray-400" id="infoAlertButton">
                        <span class="sr-only">Dismiss</span>
                        <svg class="h-3 w-3" width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                            <path d="M0.92524 0.687069C1.126 0.486219 1.39823 0.373377 1.68209 0.373377C1.96597 0.373377 2.2382 0.486219 2.43894 0.687069L8.10514 6.35813L13.7714 0.687069C13.8701 0.584748 13.9882 0.503105 14.1188 0.446962C14.2494 0.39082 14.3899 0.361248 14.5321 0.360026C14.6742 0.358783 14.8151 0.38589 14.9468 0.439762C15.0782 0.493633 15.1977 0.573197 15.2983 0.673783C15.3987 0.774389 15.4784 0.894026 15.5321 1.02568C15.5859 1.15736 15.6131 1.29845 15.6118 1.44071C15.6105 1.58297 15.5809 1.72357 15.5248 1.85428C15.4688 1.98499 15.3872 2.10324 15.2851 2.20206L9.61883 7.87312L15.2851 13.5441C15.4801 13.7462 15.588 14.0168 15.5854 14.2977C15.5831 14.5787 15.4705 14.8474 15.272 15.046C15.0735 15.2449 14.805 15.3574 14.5244 15.3599C14.2437 15.3623 13.9733 15.2543 13.7714 15.0591L8.10514 9.38812L2.43894 15.0591C2.23704 15.2543 1.96663 15.3623 1.68594 15.3599C1.40526 15.3574 1.13677 15.2449 0.938279 15.046C0.739807 14.8474 0.627232 14.5787 0.624791 14.2977C0.62235 14.0168 0.730236 13.7462 0.92524 13.5441L6.59144 7.87312L0.92524 2.20206C0.724562 2.00115 0.611816 1.72867 0.611816 1.44457C0.611816 1.16047 0.724562 0.887983 0.92524 0.687069Z" fill="currentColor" />
                        </svg>
                    </button>
                </div>
            </div>
        </div>
    </div>
    <!--<div id="infoAlert" class="fixed bottom-0 left-1/2 transform -translate-x-1/2 z-[60] sm:max-w-4xl w-full mx-auto p-6">
        <div class="p-4 bg-white border border-gray-200 rounded-xl shadow-sm dark:bg-gray-800 dark:border-gray-700">
            <div class="flex justify-between items-center gap-x-5 sm:gap-x-10">
                <h2 class="text-sm text-gray-800 dark:text-gray-200">
                    Для открытия информации сделайте двойной клик по полю ИНН.
                </h2>
                <button type="button" class="inline-flex rounded-full p-2 text-gray-500 hover:bg-gray-300 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-offset-gray-50 focus:ring-gray-600  dark:hover:bg-gray-600 dark:text-gray-400" data-hs-remove-element="#infoAlert">
                    <span class="sr-only">Dismiss</span>
                    <svg class="h-3 w-3" width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                        <path d="M0.92524 0.687069C1.126 0.486219 1.39823 0.373377 1.68209 0.373377C1.96597 0.373377 2.2382 0.486219 2.43894 0.687069L8.10514 6.35813L13.7714 0.687069C13.8701 0.584748 13.9882 0.503105 14.1188 0.446962C14.2494 0.39082 14.3899 0.361248 14.5321 0.360026C14.6742 0.358783 14.8151 0.38589 14.9468 0.439762C15.0782 0.493633 15.1977 0.573197 15.2983 0.673783C15.3987 0.774389 15.4784 0.894026 15.5321 1.02568C15.5859 1.15736 15.6131 1.29845 15.6118 1.44071C15.6105 1.58297 15.5809 1.72357 15.5248 1.85428C15.4688 1.98499 15.3872 2.10324 15.2851 2.20206L9.61883 7.87312L15.2851 13.5441C15.4801 13.7462 15.588 14.0168 15.5854 14.2977C15.5831 14.5787 15.4705 14.8474 15.272 15.046C15.0735 15.2449 14.805 15.3574 14.5244 15.3599C14.2437 15.3623 13.9733 15.2543 13.7714 15.0591L8.10514 9.38812L2.43894 15.0591C2.23704 15.2543 1.96663 15.3623 1.68594 15.3599C1.40526 15.3574 1.13677 15.2449 0.938279 15.046C0.739807 14.8474 0.627232 14.5787 0.624791 14.2977C0.62235 14.0168 0.730236 13.7462 0.92524 13.5441L6.59144 7.87312L0.92524 2.20206C0.724562 2.00115 0.611816 1.72867 0.611816 1.44457C0.611816 1.16047 0.724562 0.887983 0.92524 0.687069Z" fill="currentColor" />
                    </svg>
                </button>
            </div>
        </div>
    </div>-->
    <script src="./modules/index.js"></script>
<script>
    toastInit();
    var userKey = '<?= $_SESSION['top-debts']['key'] ?>';

    let offset = 0;
    let totalNpCount = 0;

    const moreButton = document.querySelector("#moreFilter");
    const feedbackBanner = document.getElementById("feedbackAlert");
    const infoAlertButton = document.getElementById("infoAlertButton");
    const quartalsSelect = document.getElementById('quartal_select');
    const regionsSelect = document.getElementById('regions_select');
    const resetButton = document.querySelector('#resetButton');
    const searchButton = document.querySelector('#searchButton');
    const searchInput = document.getElementById('searchInput');
    const openAddRecordModalButton = document.getElementById('openAddRecordModal');
    const addRecordForm = document.getElementById('addRecordForm');
    const addSaldoRows = document.getElementById('addSaldoRows');
    const addRecordError = document.getElementById('addRecordError');
    const addRecordSuccess = document.getElementById('addRecordSuccess');
    const saveAddRecordButton = document.getElementById('saveAddRecordButton');
    const saveAddRecordText = document.getElementById('saveAddRecordText');
    const saveAddRecordSpinner = document.getElementById('saveAddRecordSpinner');

    function addRecordSetLoading(isLoading) {
        if (!saveAddRecordButton) return;
        saveAddRecordButton.disabled = isLoading;
        if (saveAddRecordText) saveAddRecordText.textContent = isLoading ? 'Сохранение' : 'Сохранить запись';
        if (saveAddRecordSpinner) {
            saveAddRecordSpinner.classList.toggle('hidden', !isLoading);
        }
    }

    function addRecordShowError(message) {
        if (!addRecordError) return;
        addRecordError.textContent = message || 'Не удалось выполнить действие.';
        addRecordError.classList.remove('hidden');
        if (addRecordSuccess) addRecordSuccess.classList.add('hidden');
    }

    function addRecordClearMessages() {
        if (addRecordError) {
            addRecordError.textContent = '';
            addRecordError.classList.add('hidden');
        }
        if (addRecordSuccess) {
            addRecordSuccess.classList.add('hidden');
        }
    }

    function addRecordFormatDate(dateString) {
        if (!dateString) return '';
        const parts = dateString.split('-');
        if (parts.length !== 3) return dateString;
        return `${parts[2]}.${parts[1]}.${parts[0]}`;
    }

    function addRecordGetCurrentPeriod() {
        return quartalsSelect && quartalsSelect.value ? quartalsSelect.value : '';
    }

    function addRecordGetCurrentRegion() {
        if (!regionsSelect) return '';
        return regionsSelect.value || '';
    }

    function renderAddSaldoRows(dates) {
        if (!addSaldoRows) return;
        addSaldoRows.innerHTML = '';

        if (!dates || dates.length === 0) {
            addSaldoRows.innerHTML = '<div class="text-sm text-red-600">Для выбранного квартала не найдены доступные даты.</div>';
            return;
        }

        const hint = document.getElementById('addSaldoDatesHint');
        if (hint) {
            hint.textContent = `${dates.length} дат`;
        }

        const maxDate = dates[0];
        const minDate = dates[dates.length - 1];
        const interactionDate = document.getElementById('add_interactionDate');
        if (interactionDate) {
            interactionDate.setAttribute('min', minDate);
            interactionDate.setAttribute('max', maxDate);
        }

        dates.forEach((date, index) => {
            const row = document.createElement('div');
            row.className = 'grid grid-cols-1 md:grid-cols-3 gap-3 items-end p-3 border border-gray-200 rounded-lg dark:border-gray-700';
            row.innerHTML = `
                <div>
                    <label class="block text-sm text-gray-600 mb-1">Дата выгрузки</label>
                    <input type="hidden" name="saldo_date[]" value="${date}">
                    <div class="py-2 px-3 bg-gray-50 border border-gray-200 rounded-md text-gray-800 dark:bg-gray-700 dark:border-gray-600 dark:text-gray-200">${addRecordFormatDate(date)}</div>
                </div>
                <div>
                    <label class="block text-sm text-gray-600 mb-1" for="add_saldo_value_${index}">Сальдо ЕНС</label>
                    <input id="add_saldo_value_${index}" name="saldo_value[]" type="number" step="0.01" class="block w-full py-2 px-3 border-gray-300 rounded-md shadow-sm dark:bg-gray-800 dark:border-gray-700 dark:text-white">
                </div>
                <div>
                    <label class="block text-sm text-gray-600 mb-1" for="add_knsum_value_${index}">Задолженность перед регионом с учетом пени</label>
                    <input id="add_knsum_value_${index}" name="knsum_value[]" type="number" step="0.01" class="block w-full py-2 px-3 border-gray-300 rounded-md shadow-sm dark:bg-gray-800 dark:border-gray-700 dark:text-white">
                </div>
            `;
            addSaldoRows.appendChild(row);
        });
    }

    async function loadAddRecordDates() {
        const period = addRecordGetCurrentPeriod();
        const region = addRecordGetCurrentRegion();

        if (!period || period === 'Выбор квартала' || period === 'null') {
            throw new Error('Сначала выберите квартал.');
        }

        const params = new URLSearchParams({
            user: userKey,
            period: period,
            region: region
        });

        const response = await fetch(`./comissions_api/get_allowed_saldo_dates.php?${params.toString()}`);
        const result = await response.json();

        if (!result.success) {
            throw new Error(result.message || 'Не удалось загрузить даты квартала.');
        }

        renderAddSaldoRows(result.data);
        return result.data;
    }


    function addRecordRemoveBackdrop() {
        document.querySelectorAll('.add-record-backdrop').forEach(function(backdrop) {
            backdrop.remove();
        });
    }

    function addRecordCreateBackdrop() {
        addRecordRemoveBackdrop();

        const backdrop = document.createElement('div');
        backdrop.className = 'add-record-backdrop';
        backdrop.setAttribute('aria-hidden', 'true');
        // Не закрываем модальное окно по клику на затемнение, чтобы пользователь случайно не потерял введенные данные.
        backdrop.addEventListener('click', function(event) {
            event.preventDefault();
            event.stopPropagation();
        });
        document.body.appendChild(backdrop);
    }

    function addRecordOpenModalElement() {
        const modal = document.getElementById('addRecordModal');
        if (!modal) return;

        addRecordCreateBackdrop();
        modal.classList.remove('hidden');
        modal.classList.add('open');
        modal.setAttribute('aria-modal', 'true');
        modal.setAttribute('role', 'dialog');
        modal.removeAttribute('aria-hidden');
        document.body.classList.add('overflow-hidden');
    }

    function addRecordCloseModalElement() {
        const modal = document.getElementById('addRecordModal');
        if (!modal) return;

        modal.classList.add('hidden');
        modal.classList.remove('open');
        modal.removeAttribute('aria-modal');
        modal.removeAttribute('role');
        modal.setAttribute('aria-hidden', 'true');
        addRecordRemoveBackdrop();
        document.body.classList.remove('overflow-hidden');
    }

    function openAddRecordModal() {
        addRecordClearMessages();

        const period = addRecordGetCurrentPeriod();
        if (!period || period === 'Выбор квартала' || period === 'null') {
            addRecordShowError('Сначала выберите квартал.');
            return;
        }

        if (addRecordForm) {
            addRecordForm.reset();
        }

        const periodInput = document.getElementById('add_record_period');
        const regionInput = document.getElementById('add_record_region');
        if (periodInput) periodInput.value = period;
        if (regionInput) regionInput.value = addRecordGetCurrentRegion();

        renderAddSaldoRows([]);

        loadAddRecordDates()
            .then(() => {
                addRecordOpenModalElement();
            })
            .catch(error => {
                addRecordShowError(error.message);
            });
    }

    if (openAddRecordModalButton) {
        openAddRecordModalButton.addEventListener('click', openAddRecordModal);
    }


    document.querySelectorAll('.add-record-close').forEach(function(button) {
        button.addEventListener('click', function(event) {
            event.preventDefault();
            event.stopPropagation();
            addRecordCloseModalElement();
        });
    });

    if (addRecordForm) {
        addRecordForm.addEventListener('submit', async function(event) {
            event.preventDefault();
            addRecordClearMessages();

            const periodInput = document.getElementById('add_record_period');
            const regionInput = document.getElementById('add_record_region');
            if (periodInput) periodInput.value = addRecordGetCurrentPeriod();
            if (regionInput) regionInput.value = addRecordGetCurrentRegion();

            const hasSaldoValue = Array.from(addRecordForm.querySelectorAll('input[name="saldo_value[]"], input[name="knsum_value[]"]'))
                .some(input => input.value.trim() !== '');

            if (!hasSaldoValue) {
                addRecordShowError('Заполните хотя бы одну строку сальдо или задолженности перед регионом.');
                return;
            }

            const formData = new FormData(addRecordForm);
            addRecordSetLoading(true);

            try {
                const response = await fetch('./comissions_api/save_new_record.php', {
                    method: 'POST',
                    body: formData
                });
                const result = await response.json();

                if (!result.success) {
                    addRecordShowError(result.message || 'Не удалось сохранить запись.');
                    return;
                }

                if (addRecordSuccess) {
                    addRecordSuccess.classList.remove('hidden');
                }

                addRecordForm.reset();
                renderAddSaldoRows(await loadAddRecordDates());
                offset = 0;
                pullData(userKey, regionsSelect.value);

                setTimeout(() => {
                    addRecordCloseModalElement();
                }, 700);
            } catch (error) {
                addRecordShowError(error.message || 'Ошибка при сохранении записи.');
            } finally {
                addRecordSetLoading(false);
            }
        });
    }

    function getMainTable() {
        return document.getElementById('table');
    }

    function getSearchTable() {
        return document.getElementById('table-search');
    }

    function getLoadedCount() {
        const table = getMainTable();
        return table.querySelectorAll('tr[data-inn]').length;
    }

    function hideMoreButton() {
        moreButton.classList.remove("block");
        moreButton.classList.add("hidden");
    }

    function showMoreButton() {
        moreButton.classList.remove("hidden");
        moreButton.classList.add("block");
    }

    function isSearchMode() {
        const tableSearch = getSearchTable();
        return !tableSearch.classList.contains('hidden');
    }

    function updateMoreButtonVisibility() {
        if (!moreButton) return;

        if (isSearchMode()) {
            hideMoreButton();
            return;
        }

        if (!totalNpCount || totalNpCount <= 0) {
            hideMoreButton();
            return;
        }

        const loadedCount = getLoadedCount();

        if (loadedCount < Number(totalNpCount)) {
            showMoreButton();
        } else {
            hideMoreButton();
        }
    }

    function openLoadingOverlay() {
        const modal = document.getElementById('loadingmodal');
        const body = document.body;

        if (modal) {
            modal.classList.remove("hidden");
            modal.classList.add("open");
            modal.setAttribute("aria-hidden", "true");
            modal.setAttribute("data-modal-backdrop", "static");
            modal.setAttribute("tabindex", "-1");
        }

        let newDiv = document.getElementById("backdrop");
        if (!newDiv) {
            newDiv = document.createElement("div");
            newDiv.setAttribute("id", "backdrop");
            newDiv.setAttribute("data-hs-overlay-backdrop-template", "");
            newDiv.classList.add(
                "transition",
                "duration",
                "fixed",
                "inset-0",
                "z-50",
                "bg-gray-900",
                "bg-opacity-50",
                "dark:bg-opacity-80",
                "hs-overlay-backdrop"
            );
            body.appendChild(newDiv);
        }

        return { modal, newDiv };
    }

    function closeLoadingOverlay(modal, newDiv) {
        if (modal) {
            modal.classList.add("hidden");
            modal.classList.remove("open");
            modal.removeAttribute("aria-hidden");
            modal.removeAttribute("data-modal-backdrop");
            modal.removeAttribute("tabindex");
        }

        if (newDiv && newDiv.parentNode) {
            newDiv.remove();
        }
    }

    function buildTableApiUrl(offsetValue = 0) {
        let reg = regionsSelect.value;
        if (!reg || reg === "Выбор региона") {
            reg = "null";
        }

        const period = quartalsSelect.value || "null";
        return `./comissions_api/table.php?user=${userKey}&region=${reg}&period=${period}&offset=${offsetValue}`;
    }

    function buildRegionInfoUrl() {
        let reg = regionsSelect.value;
        if (!reg || reg === "Выбор региона") {
            reg = "null";
        }

        const period = quartalsSelect.value || "null";
        return `./comissions_api/region_info.php?user=${userKey}&region=${reg}&period=${period}`;
    }

    function appendRowsToTable(table, items, startIndex = 0) {
        items.forEach((item, index) => {
            const row = table.insertRow(-1);
            row.setAttribute('data-inn', item.inn);

            const keys = ['inn', 'kno', 'name', 'saldo_1', 'saldo_2', 'saldo_3', 'saldo_4', 'saldo_5', 'saldo_6', 'saldo_7'];

            const cellNumber = row.insertCell(0);
            cellNumber.textContent = startIndex + index + 1;
            cellNumber.className = "bg-white border border-gray-200 dark:border-gray-700 p-2 text-center text-gray-800 dark:text-gray-400";

            const saldoPercent = formatSaldoPercent(
                calculateSaldoPercent(
                    item['saldo_1'],
                    item['saldo_2'],
                    item['saldo_3'],
                    item['saldo_4'],
                    item['saldo_5'],
                    item['saldo_6'],
                    item['saldo_7']
                )
            );

            keys.forEach((key) => {
                const cell = document.createElement('td');
                cell.className = "bg-white border p-2 dark:text-gray-200 border-gray-200 dark:border-gray-700";
                let value = item[key];

                if (key.includes('saldo') && item[key]) {
                    value = parseFloat(item[key]).toLocaleString('ru-RU', {
                        minimumFractionDigits: 2,
                        maximumFractionDigits: 2,
                    });
                    cell.style.textAlign = 'right';
                    cell.innerHTML = `<div class="grid justify-items-end">${value} ${saldoPercent[key]}</div>`;
                } else if (key === 'oktmo' && (!value || value === '')) {
                    cell.innerHTML = '-';
                } else if (key === 'inn') {
                    cell.innerHTML = value;
                    cell.addEventListener('dblclick', () => openInfoModal(item.inn));
                    cell.classList.add('cursor-pointer', 'underline', 'text-blue-600', 'dark:text-blue-500');
                    cell.setAttribute('data-bs-toggle', 'tooltip');
                    cell.setAttribute('title', 'Нажмите дважды, чтобы открыть информацию.');
                } else if (key === 'kno') {
                    cell.innerHTML = value;
                    cell.style.display = 'none';
                } else {
                    cell.innerHTML = key.includes('saldo') ? '-' : (value ?? '');
                }

                row.appendChild(cell);
            });

            const commissionCell = document.createElement('td');
            commissionCell.className = "bg-white border p-2 dark:text-gray-200 border-gray-200 dark:border-gray-700";
            let commissionData = item.com_events || '';
            if (item.com_date) {
                commissionData += commissionData
                    ? ', Дата комиссии: ' + formatDate(item.com_date)
                    : 'Дата комиссии: ' + formatDate(item.com_date);
            }
            commissionCell.innerHTML = commissionData || '-';
            row.appendChild(commissionCell);

            const block2Cell = document.createElement('td');
            block2Cell.className = "bg-white border p-2 dark:text-gray-200 border-gray-200 dark:border-gray-700";
            let block2Data = item.events || '';

            if (+item.measures === 1) {
                block2Data += block2Data
                    ? ', Меры воздействия со стороны региональных / местных органов власти'
                    : 'Меры воздействия со стороны региональных / местных органов власти';
            }

            block2Cell.innerHTML = block2Data || '-';
            row.appendChild(block2Cell);

            const fileExistsCell = document.createElement('td');
            fileExistsCell.className = "bg-white border p-2 dark:text-gray-200 border-gray-200 dark:border-gray-700";
            if (`${item.file_count}` !== "null" && item.file_count != null) {
                fileExistsCell.innerHTML = `<div class="flex justify-center"><div class="font-bold">${item.file_count}</div><svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-paperclip" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"></path><path d="M15 7l-6.5 6.5a1.5 1.5 0 0 0 3 3l6.5 -6.5a3 3 0 0 0 -6 -6l-6.5 6.5a4.5 4.5 0 0 0 9 9l6.5 -6.5"></path></svg></div>`;
            } else {
                fileExistsCell.innerHTML = '-';
            }
            row.appendChild(fileExistsCell);
        });
    }

    if (infoAlertButton) {
        infoAlertButton.addEventListener('click', () => {
            if (feedbackBanner) {
                feedbackBanner.classList.add('hidden');
            }
        });
    }

    if (moreButton) {
        moreButton.addEventListener('click', () => {
            if (feedbackBanner) {
                feedbackBanner.classList.add('hidden');
            }

            const loadedCount = getLoadedCount();
            offset = loadedCount;

            const { modal, newDiv } = openLoadingOverlay();
            addInfoIntoTable(modal, newDiv, buildTableApiUrl(offset));
        });
    }

    document.addEventListener("DOMContentLoaded", async function() {
        let infoBanner = document.getElementById("infoAlert");
        let newsNotification = document.getElementById("newsNotification");
        let feedbackNotification = document.getElementById("feedbackNotification");

        const response = await fetch('./api.php?q=isNews&user=<?= $_SESSION['top-debts']['key'] ?>');
        const isNews = await response.json();

        if (isNews.data != 0) {
            newsNotification.classList.remove("hidden");
        } else {
            newsNotification.classList.add("hidden");
        }

        const notificationsResponse = await fetch('./feedback_api/notifications.php?user=<?= $_SESSION['top-debts']['key'] ?>');
        const notificationsCount = await notificationsResponse.json();

        if (notificationsCount.data != 0) {
            feedbackNotification.classList.remove("hidden");
            feedbackNotification.innerHTML = notificationsCount.data;
        } else {
            feedbackNotification.classList.add("hidden");
        }

        if (infoBanner) {
            setTimeout(function() {
                infoBanner.style.display = "none";
            }, 5000);
        }

        hideMoreButton();
    });

    let period;

    fetch(`./comissions_api/get_quartals.php?user=${userKey}`)
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                quartalsSelect.removeChild(quartalsSelect.lastElementChild);
                data.data.forEach(item => {
                    const option = document.createElement('option');
                    option.value = item.id;
                    option.text = `${item.quartal} квартал ${item.year} года`;
                    if (item.is_active == "1") {
                        option.classList.add("font-bold");
                        option.setAttribute("selected", "");
                        period = item.id;
                    }
                    quartalsSelect.appendChild(option);
                });
            }
        })
        .catch(error => {
            console.log('Error:', error);
        });

    quartalsSelect.onchange = function() {
        offset = 0;
        pullData(userKey, regionsSelect.value);
    };

    fetch(`./comissions_api/get_regions.php?user=${userKey}`)
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                regionsSelect.style.display = "inline-block";
                const table = getMainTable();
                const row = table.insertRow(-1);
                const cell = document.createElement('td');
                cell.className = "bg-white border p-2 text-center text-gray-800 dark:text-gray-200 border-gray-200 dark:border-gray-700";
                cell.innerHTML = "Выберите регион для просмотра.";
                cell.colSpan = table.rows[0] ? table.rows[0].cells.length : 1;
                row.appendChild(cell);

                data.data.forEach(item => {
                    const option = document.createElement('option');
                    option.value = item.region;
                    option.text = item.region;
                    regionsSelect.appendChild(option);
                });
            } else {
                pullData(userKey, null);
            }
        })
        .catch(error => {
            console.log('Error:', error);
        });

    regionsSelect.onchange = function() {
        offset = 0;
        pullData(userKey, regionsSelect.value);
    };

    resetButton.addEventListener('click', () => {
        resetFilter();
        toggleResetButtonVisibility(false);
    });

    searchButton.addEventListener('click', () => {
        const searchQuery = searchInput.value.trim();
        if (searchQuery !== '') {
            performSearch(searchQuery);
            toggleResetButtonVisibility(true);
        }
    });

    searchInput.addEventListener('keyup', (event) => {
        if (event.key === 'Enter' && searchInput.value.trim() !== '') {
            performSearch(searchInput.value.trim());
            toggleResetButtonVisibility(true);
        }
    });

    function resetFilter() {
        const tableSearch = getSearchTable();
        const table = getMainTable();

        searchInput.value = '';

        table.classList.remove("hidden");
        table.classList.add("block");

        tableSearch.classList.remove("block");
        tableSearch.classList.add("hidden");

        for (let i = tableSearch.rows.length - 1; i > 0; i--) {
            tableSearch.deleteRow(i);
        }

        updateMoreButtonVisibility();
    }

    function toggleResetButtonVisibility(visible) {
        resetButton.style.display = visible ? 'block' : 'none';
    }

    function performSearch(query) {
        const period = quartalsSelect.value;
        let reg = regionsSelect.value;
        const tableSearch = getSearchTable();
        const table = getMainTable();

        const lowerCaseQuery = query.toLowerCase();

        let name;
        let kno;
        let inn;

        if ((lowerCaseQuery.length == 4) && /^\d+$/.test(lowerCaseQuery)) {
            kno = lowerCaseQuery;
        } else if (lowerCaseQuery.length >= 10 && lowerCaseQuery.length <= 12 && /^\d+$/.test(lowerCaseQuery)) {
            inn = lowerCaseQuery;
        } else {
            name = lowerCaseQuery;
        }

        if (reg == "Выбор региона") {
            reg = null;
        }

        const url = `./comissions_api/search.php?user=${userKey}&region=${reg}&period=${period}&kno=${kno}&name=${name}&inn=${inn}`;

        fetch(url)
            .then(response => response.json())
            .then(data => {
                hideMoreButton();

                table.classList.remove("block");
                table.classList.add("hidden");
                tableSearch.classList.remove("hidden");
                tableSearch.classList.add("block");

                for (let i = tableSearch.rows.length - 1; i > 0; i--) {
                    tableSearch.deleteRow(i);
                }

                if (data.success) {
                    appendRowsToTable(tableSearch, data.data, 0);
                } else {
                    const row = tableSearch.insertRow(-1);
                    const cell = document.createElement('td');
                    cell.className = "bg-white border p-2 text-center text-gray-800 dark:text-gray-200 border-gray-200 dark:border-gray-700";
                    cell.innerHTML = "По Вашему запросу ничего не найдено!";
                    cell.colSpan = table.rows[0] ? table.rows[0].cells.length : 1;
                    row.appendChild(cell);
                }
            });
    }

    const formatSaldoPercentForTotal = (saldoPercent) => {
        if (saldoPercent < 0) {
            return ` <div class="font-medium flex">(<img src="./assets/arrow_down.svg" width="16px" height="16px"/>${(saldoPercent * (-1)).toLocaleString('ru-RU', {
                minimumFractionDigits: 2,
                maximumFractionDigits: 2,
            })}%)</div>`;
        } else if (saldoPercent > 0) {
            return ` <div class="font-medium flex">(<img src="./assets/arrow_up.svg" width="16px" height="16px"/>${(saldoPercent).toLocaleString('ru-RU', {
                minimumFractionDigits: 2,
                maximumFractionDigits: 2,
            })}%)</div>`;
        } else if (saldoPercent === 0) {
            return ` <div class="font-medium">(${(saldoPercent).toLocaleString('ru-RU', {
                minimumFractionDigits: 2,
                maximumFractionDigits: 2,
            })}%)</div>`;
        } else {
            return `${saldoPercent}`;
        }
    };

    const calculateSaldoPercent = (saldo_1, saldo_2, saldo_3, saldo_4, saldo_5, saldo_6, saldo_7) => {
        let saldoPercents = new Object();
        if (saldo_7 != undefined) {
            saldoPercents['saldo_1'] = Math.round(((saldo_1 - saldo_7) / saldo_7) * 100 * 100) / 100;
            saldoPercents['saldo_2'] = Math.round(((saldo_2 - saldo_7) / saldo_7) * 100 * 100) / 100;
            saldoPercents['saldo_3'] = Math.round(((saldo_3 - saldo_7) / saldo_7) * 100 * 100) / 100;
            saldoPercents['saldo_4'] = Math.round(((saldo_4 - saldo_7) / saldo_7) * 100 * 100) / 100;
            saldoPercents['saldo_5'] = Math.round(((saldo_5 - saldo_7) / saldo_7) * 100 * 100) / 100;
            saldoPercents['saldo_6'] = Math.round(((saldo_6 - saldo_7) / saldo_7) * 100 * 100) / 100;
            saldoPercents['saldo_7'] = "";
        } else if (saldo_6 != undefined) {
            saldoPercents['saldo_1'] = Math.round(((saldo_1 - saldo_6) / saldo_6) * 100 * 100) / 100;
            saldoPercents['saldo_2'] = Math.round(((saldo_2 - saldo_6) / saldo_6) * 100 * 100) / 100;
            saldoPercents['saldo_3'] = Math.round(((saldo_3 - saldo_6) / saldo_6) * 100 * 100) / 100;
            saldoPercents['saldo_4'] = Math.round(((saldo_4 - saldo_6) / saldo_6) * 100 * 100) / 100;
            saldoPercents['saldo_5'] = Math.round(((saldo_5 - saldo_6) / saldo_6) * 100 * 100) / 100;
            saldoPercents['saldo_6'] = "";
            saldoPercents['saldo_7'] = "";
        } else if (saldo_5 != undefined) {
            saldoPercents['saldo_1'] = Math.round(((saldo_1 - saldo_5) / saldo_5) * 100 * 100) / 100;
            saldoPercents['saldo_2'] = Math.round(((saldo_2 - saldo_5) / saldo_5) * 100 * 100) / 100;
            saldoPercents['saldo_3'] = Math.round(((saldo_3 - saldo_5) / saldo_5) * 100 * 100) / 100;
            saldoPercents['saldo_4'] = Math.round(((saldo_4 - saldo_5) / saldo_5) * 100 * 100) / 100;
            saldoPercents['saldo_5'] = "";
            saldoPercents['saldo_6'] = "";
            saldoPercents['saldo_7'] = "";
        } else if (saldo_4 != undefined) {
            saldoPercents['saldo_1'] = Math.round(((saldo_1 - saldo_4) / saldo_4) * 100 * 100) / 100;
            saldoPercents['saldo_2'] = Math.round(((saldo_2 - saldo_4) / saldo_4) * 100 * 100) / 100;
            saldoPercents['saldo_3'] = Math.round(((saldo_3 - saldo_4) / saldo_4) * 100 * 100) / 100;
            saldoPercents['saldo_4'] = "";
            saldoPercents['saldo_5'] = "";
            saldoPercents['saldo_6'] = "";
            saldoPercents['saldo_7'] = "";
        } else if (saldo_3 != undefined) {
            saldoPercents['saldo_1'] = Math.round(((saldo_1 - saldo_3) / saldo_3) * 100 * 100) / 100;
            saldoPercents['saldo_2'] = Math.round(((saldo_2 - saldo_3) / saldo_3) * 100 * 100) / 100;
            saldoPercents['saldo_3'] = "";
            saldoPercents['saldo_4'] = "";
            saldoPercents['saldo_5'] = "";
            saldoPercents['saldo_6'] = "";
            saldoPercents['saldo_7'] = "";
        } else if (saldo_2 != undefined) {
            saldoPercents['saldo_1'] = Math.round(((saldo_1 - saldo_2) / saldo_2) * 100 * 100) / 100;
            saldoPercents['saldo_2'] = "";
            saldoPercents['saldo_3'] = "";
            saldoPercents['saldo_4'] = "";
            saldoPercents['saldo_5'] = "";
            saldoPercents['saldo_6'] = "";
            saldoPercents['saldo_7'] = "";
        } else {
            saldoPercents['saldo_1'] = "";
            saldoPercents['saldo_2'] = "";
            saldoPercents['saldo_3'] = "";
            saldoPercents['saldo_4'] = "";
            saldoPercents['saldo_5'] = "";
            saldoPercents['saldo_6'] = "";
            saldoPercents['saldo_7'] = "";
        }
        return saldoPercents;
    };

    const formatSaldoPercent = (saldoPercent) => {
        for (let key in saldoPercent) {
            if (saldoPercent[key] < 0) {
                saldoPercent[key] = `<div class="flex justify-end text-xs"><img src="./assets/arrow_down.svg" width="12px" height="12px"/>${(saldoPercent[key] * (-1)).toLocaleString('ru-RU', {
                    minimumFractionDigits: 2,
                    maximumFractionDigits: 2,
                })}%</div>`;
            } else if (saldoPercent[key] > 0) {
                saldoPercent[key] = `<div class="flex justify-end text-xs"><img src="./assets/arrow_up.svg" width="12px" height="12px"/>${(saldoPercent[key]).toLocaleString('ru-RU', {
                    minimumFractionDigits: 2,
                    maximumFractionDigits: 2,
                })}%</div>`;
            } else if (saldoPercent[key] === 0) {
                saldoPercent[key] = `<div>${(saldoPercent[key]).toLocaleString('ru-RU', {
                    minimumFractionDigits: 2,
                    maximumFractionDigits: 2,
                })}%</div>`;
            } else if (saldoPercent[key] !== saldoPercent[key]) {
                saldoPercent[key] = `<div>0%</div>`;
            } else {
                saldoPercent[key] = `<div>${saldoPercent[key]}</div>`;
            }
        }
        return saldoPercent;
    };

    const updateHeaderNegativeSaldo = (key, sum_date) => {
        const element = document.getElementById(key);
        if (element) {
            if (quartalsSelect.value != 2) {
                element.innerHTML = sum_date ? `Совокупная задолженность на<br>${sum_date}<br>(тыс. ₽)` : `Совокупная задолженность на<br>'дату'<br>`;
            } else {
                element.innerHTML = sum_date ? `Отрицательное сальдо в бюджет региона на<br>${sum_date}<br>(тыс. ₽)` : `Отрицательное сальдо в бюджет региона на<br>'дату'<br>`;
            }
        }
    };

    function getRegionInfo(regionInfoUrl) {
        fetch(regionInfoUrl)
            .then(response => response.json())
            .then(json => {
                let data = json.data;

                $('#regionText').text(data.regionName);

                let totalDebtCountPecent = formatSaldoPercentForTotal((data.saldo_new - data.saldo_old) / data.saldo_old * 100);

                totalNpCount = Number(data.cnt_np) || 0;
                totalNP.textContent = parseInt(data.cnt_np).toLocaleString('ru-RU');

                totalDebt.classList.remove("font-bold");
                totalDebt.innerHTML = `<div class="flex justify-center"><div class="font-bold">${(data.saldo_new).toLocaleString('ru-RU', {
                    minimumFractionDigits: 2,
                    maximumFractionDigits: 2,
                })}</div>${totalDebtCountPecent}</div></div>`;

                totalComissions.textContent = data.cnt_com.toLocaleString('ru-RU');
                totalEmp.textContent = data.cnt_debt_emp.toLocaleString('ru-RU');
                totalEmpDebt.textContent = (data.sum_debt_emp).toLocaleString('ru-RU', {
                    minimumFractionDigits: 2,
                    maximumFractionDigits: 2,
                });

                updateMoreButtonVisibility();
            });
    }

    function getTableInfo(modal, newDiv, body, apiUrl) {
        fetch(apiUrl)
            .then(response => response.json())
            .then(async data => {
                resetFilter();
                toggleResetButtonVisibility(false);

                const table = getMainTable();

                if (data.success) {
                    for (let i = table.rows.length - 1; i > 0; i--) {
                        table.deleteRow(i);
                    }

                    if (data.data.length > 0) {
                        for (let i = 1; i <= 7; i++) {
                            const dateIndex = (i === 1 && data.data[0].sum_date_1 == null && data.data.length > 1) ? 1 : 0;
                            const sumDate = formatDate(data.data[dateIndex][`sum_date_${i}`]);

                            updateHeaderNegativeSaldo(`sum${i}`, sumDate);
                            updateHeaderNegativeSaldo(`sum_${i}`, sumDate);
                        }

                        appendRowsToTable(table, data.data, 0);
                    }
                } else {
                    let totalNP = document.getElementById("totalNP");
                    totalNP.innerHTML = "0";
                    let totalDebt = document.getElementById("totalDebt");
                    totalDebt.innerHTML = "0";
                    totalDebt.classList.add("font-bold");
                    let totalComissions = document.getElementById("totalComissions");
                    totalComissions.innerHTML = "0";
                    let totalEmp = document.getElementById("totalEmp");
                    totalEmp.innerHTML = "0";
                    let totalEmpDebt = document.getElementById("totalEmpDebt");
                    totalEmpDebt.innerHTML = "0";

                    while (table.rows.length != 1) {
                        table.deleteRow(table.rows.length - 1);
                    }

                    const row = table.insertRow(-1);
                    const cell = document.createElement('td');
                    cell.className = "border p-2 text-center text-gray-800 dark:text-gray-200 border-gray-200 dark:border-gray-700";
                    cell.innerHTML = data.message;
                    cell.colSpan = table.rows[0] ? table.rows[0].cells.length : 1;
                    row.appendChild(cell);
                }

                closeLoadingOverlay(modal, newDiv);
                offset = getLoadedCount();
                updateMoreButtonVisibility();
            })
            .catch(error => {
                closeLoadingOverlay(modal, newDiv);
                console.error('Fetch error:', error);
            });
    }

    function addInfoIntoTable(modal, newDiv, apiUrl) {
        fetch(apiUrl)
            .then(response => response.json())
            .then(async data => {
                resetFilter();
                toggleResetButtonVisibility(false);

                const table = getMainTable();
                let tableLength = getLoadedCount();

                if (data.success && data.data.length > 0) {
                    appendRowsToTable(table, data.data, tableLength);
                }

                closeLoadingOverlay(modal, newDiv);
                offset = getLoadedCount();
                updateMoreButtonVisibility();
            })
            .catch(error => {
                closeLoadingOverlay(modal, newDiv);
                console.error('Fetch error:', error);
            });
    }

    function pullData(userKey, region) {
        offset = 0;

        const modalData = openLoadingOverlay();
        getRegionInfo(buildRegionInfoUrl());
        getTableInfo(modalData.modal, modalData.newDiv, document.body, buildTableApiUrl(offset));
    }

    function updateDataTable(userKey, region) {
        offset = getLoadedCount();

        const modalData = openLoadingOverlay();
        addInfoIntoTable(modalData.modal, modalData.newDiv, buildTableApiUrl(offset));
    }

    function employeesDownload() {
        const downloadButton = document.getElementById('employees_excel');
        const inn = downloadButton.getAttribute('emp-inn');

        if (inn) {
            const period = quartalsSelect.value;
            const url = `./comissions_api/emp_download.php?inn=${inn}&user=${userKey}&period=${period}`;
            console.log({ inn, userKey, period });
            console.log(url);
            fetch(url)
                .then(response => {
                    const contentDisposition = response.headers.get('Content-Disposition');
                    let fileName = 'file.xlsx';
                    if (contentDisposition) {
                        const fileNameMatch = contentDisposition.match(/filename[^;=\n]*=((['"]).*?\2|[^;\n]*)/);
                        if (fileNameMatch && fileNameMatch[1]) {
                            fileName = decodeURIComponent(escape(fileNameMatch[1].replace(/['"]/g, '')));
                        }
                    }
                    response.blob().then(blob => {
                        const url = URL.createObjectURL(blob);
                        const link = document.createElement('a');
                        link.href = url;
                        link.setAttribute('download', fileName);
                        link.style.display = 'none';
                        document.body.appendChild(link);
                        link.click();
                        document.body.removeChild(link);
                        URL.revokeObjectURL(url);
                    });
                })
                .catch(error => {
                    console.log('Error:', error);
                });
        }
    }


        function updateDataTable(userKey, region) {
            const period = quartalsSelect.value;
            let reg = region;
            if (region == "Выбор региона") {
                reg = null;
            }
            const apiUrl = `./comissions_api/table.php?user=${userKey}&region=${reg}&period=${period}&offset=${offset}`;
            const regionInfoUrl = `./comissions_api/region_info.php?user=${userKey}&region=${reg}&period=${period}`;
            const modal = document.getElementById('loadingmodal');

            modal.classList.toggle("hidden");
            modal.classList.toggle("open");
            modal.setAttribute("aria-hidden", "true");
            modal.setAttribute("data-modal-backdrop", "static");
            modal.setAttribute("tabindex", "-1");

            const chat = document.getElementById('chat-messages-form');
            chat.setAttribute("style", "margin-top: 24rem");

            const body = document.getElementsByTagName('body')[0];

            const newDiv = document.createElement("div");
            newDiv.setAttribute("id", "backdrop");
            newDiv.setAttribute("data-hs-overlay-backdrop-template", "");
            newDiv.classList.add("transition");
            newDiv.classList.add("duration");
            newDiv.classList.add("fixed");
            newDiv.classList.add("inset-0");
            newDiv.classList.add("z-50");
            newDiv.classList.add("bg-gray-900");
            newDiv.classList.add("bg-opacity-50");
            newDiv.classList.add("dark:bg-opacity-80");
            newDiv.classList.add("hs-overlay-backdrop");

            body.appendChild(newDiv);
            addInfoIntoTable(modal, newDiv, apiUrl);
        }

        function employeesDownload() {
            const downloadButton = document.getElementById('employees_excel');
            const inn = downloadButton.getAttribute('emp-inn');

            if (inn) {
                const period = quartalsSelect.value
                const url = `./comissions_api/emp_download.php?inn=${inn}&user=${userKey}&period=${period}`;
                console.log({ inn, userKey, period });
                console.log(url);
                fetch(url)
                    .then(response => {
                        const contentDisposition = response.headers.get('Content-Disposition');
                        let fileName = 'file.xlsx';
                        if (contentDisposition) {
                            const fileNameMatch = contentDisposition.match(/filename[^;=\n]*=((['"]).*?\2|[^;\n]*)/);
                            if (fileNameMatch && fileNameMatch[1]) {
                                fileName = decodeURIComponent(escape(fileNameMatch[1].replace(/['"]/g, '')));
                            }
                        }
                        response.blob().then(blob => {
                            const url = URL.createObjectURL(blob);
                            const link = document.createElement('a');
                            link.href = url;
                            link.setAttribute('download', fileName);
                            link.style.display = 'none';
                            document.body.appendChild(link);
                            link.click();
                            document.body.removeChild(link);
                            URL.revokeObjectURL(url);
                        });
                    })
                    .catch(error => {
                        console.log('Error:', error);
                    });
            }
        }


        let currentInn = null; // Глобальная переменная для хранения текущего ИНН
        //Открытие модального окна с информацией о НП по ИНН
        function openInfoModal(inn) {
            const period = quartalsSelect.value;
            const url = `./comissions_api/get_info.php?inn=${inn}&user=<?= $_SESSION['top-debts']['key'] ?>&period=${period}`;
            fetch(url)
                .then(response => response.json())
                .then(async data => {
                    const appData = data.data;
                    const modal = document.getElementById('datamodal');
                    let regionDebt = document.getElementById('region_debt');
                    regionDebt.classList.add('hidden');
                    regionDebt.classList.remove('block');
                    // Работа с протоколами
                    currentInn = appData.inn;

                    let isNotPeriod = false;
                    if ((appData.period !== quartalsSelect.value && appData.period != null) || appData.is_active != "1") {
                        isNotPeriod = true;
                    }

                    console.log(appData)

                    const getQuartalStartUrl = `./comissions_api/get_quartal_start.php?&user=<?= $_SESSION['top-debts']['key'] ?>&period=${appData.period}`;

                    fetch(getQuartalStartUrl)
                        .then(response => response.json())
                        .then(data => {
                            const quartalStart = data.data.quartal_start;
                            const quartalEnd = data.data.quartal_end;
                            let dateSelect = document.getElementById('interactionDate');
                            let today = new Date();
                            dateSelect.setAttribute("min", quartalStart);
                            dateSelect.setAttribute("max", quartalEnd);                            
                        }
                    );

                    let prevSaldo;
                    let prevSaldoUrl = `./comissions_api/get_previous_saldo.php?inn=${inn}&user=<?= $_SESSION['top-debts']['key'] ?>&period=${appData.period}`;

                    prevSaldo = await fetch(prevSaldoUrl)
                        .then(response => response.json())
                        .then(data => {
                            return data.data;
                        }
                    );

                    fetchFileList(currentInn, appData.period, isNotPeriod); // Получение загруженных протоколов

                    document.getElementById('saving_animation').style.display = 'none';

                    document.getElementById('dismiss-alert').setAttribute('hidden', true);
                    document.getElementById('saveButton').classList.add('bg-blue-500', 'hover:bg-blue-600', 'focus:ring-blue-500');
                    document.getElementById('saveButton').classList.remove('bg-green-600', 'hover:bg-green-700');
                    document.getElementById('appid').innerHTML = appData.inn;

                    // Компактный вид
                    // Наименование
                    $("#beta_name").text(appData.name);
                    $("#beta_name").css("display", "block");
                    // ИНН
                    $("#beta_inn").text(appData.inn);
                    //KNO
                    $('#beta_kno').text(appData.kno);
                    //ОКТМО
                    $('#beta_oktmo').text(appData.oktmo && appData.oktmo.trim() !== '' ? appData.oktmo : '-');
                    // Сотрудники-должники
                    let workersText = appData.workersWithDebt || "-";
                    let debtText = appData.workersDebt !== null ? `${workersText} чел. на ${parseFloat(appData.workersDebt).toLocaleString('ru-RU')} ₽` : "Должников нет";
                    $('#workersWithDebt').text(debtText);
                    $('#employees_excel').toggle(appData.workersDebt !== null);


                    let count_nedvizh = appData.property != null ? appData.property.count_nedvizh : "Нет данных";
                    let count_ground = appData.property != null ? appData.property.count_nedvizh : "Нет данных";
                    let count_transport = appData.property != null ? appData.property.count_nedvizh : "Нет данных";

                    $("#beta_nedvizh").text(count_nedvizh);
                    $('#beta_ground').text(count_ground);
                    $("#beta_ts").text(count_transport);

                    let is_requirement = appData.measure != null ? appData.measure.is_requirement : "Нет данных";
                    let is_result_46 = appData.measure != null ? appData.measure.is_result_46 : "Нет данных";
                    let resolution_47_count = appData.measure != null ? appData.measure.resolution_47_count : "Нет данных";
                    let resolution_47_debt = appData.measure != null ? appData.measure.resolution_47_debt : "Нет данных";
                    let zvsp_count = appData.measure != null ? appData.measure.zvsp_count : "Нет данных";
                    let zvsp_debt = appData.measure != null ? appData.measure.zvsp_debt : "Нет данных";

                    $("#is_requirement").text(is_requirement == '1' ? 'Да' : 'Нет');
                    $('#is_result_46').text(is_result_46 == '1' ? 'Да' : 'Нет');
                    $("#resolution_47_count").text(resolution_47_count);
                    $("#resolution_47_debt").text(parseFloat(resolution_47_debt).toLocaleString('ru-RU'));
                    $('#zvsp_count').text(zvsp_count);
                    $("#zvsp_debt").text(parseFloat(zvsp_debt).toLocaleString('ru-RU'));

                    // Адрес 
                    if (appData.address != null) {
                        $('#beta_address').text(normalizeAddress(appData.address));
                    } else {
                        $('#beta_address').text("Нет данных");
                    }
                    //okved
                    let okved = (appData.okved === null) ? "-" : appData.okved;
                    $('#beta_okved').text(okved);
                    // Выручка и среднесписочная численность за последние 3 года
                    function formatData(data, isRevenue) {
                        if (data === null) return "Нет данных";
                        return isRevenue ? parseFloat(data).toLocaleString('ru-RU') + ' ₽' : data;
                    }
                    const dataKeys = [{
                        key: 'revenue_current_2024',
                        selector: '#revenue_current_2024',
                        isRevenue: true
                    },{
                        key: 'revenue',
                        selector: '#revenue_current_year',
                        isRevenue: true
                    }, {
                        key: 'revenue_prev_year',
                        selector: '#revenue_last_year',
                        isRevenue: true
                    }, {
                        key: 'revenue_prev_prev_year',
                        selector: '#revenue_year_before_last',
                        isRevenue: true
                    },{
                        key: 'avr_headcnt_2024',
                        selector: '#avr_headcnt_2024',
                        isRevenue: false
                    },   {
                        key: 'avr_headcnt',
                        selector: '#avr_headcnt',
                        isRevenue: false
                    }, {
                        key: 'avr_headcnt_prev_year',
                        selector: '#avr_headcnt_prev_year',
                        isRevenue: false
                    }, {
                        key: 'avr_headcnt_prev_prev_year',
                        selector: '#avr_headcnt_prev_prev_year',
                        isRevenue: false
                    }];
                    dataKeys.forEach(item => {
                        $(item.selector).text(formatData(appData[item.key], item.isRevenue));
                    });



                    //Задолженность
                    const createDebtElement = (sumDate, amount, saldoPercent) => {
                        if (!sumDate || !amount) return;
                        const formattedDate = reformatDate(sumDate);
                        const $div = $("<div>");
                        const $dateSpan = $("<span>")
                            .addClass("text-sm text-gray-600")
                            .text(`${formattedDate} - `);
                        const $amountSpan = $("<span>").text(`${parseFloat(amount).toLocaleString()} ₽ `);
                        const $percentSpan = $("<span>").html(`${saldoPercent}`);
                        $div.append($dateSpan).append($amountSpan).append($percentSpan);
                        return $div;
                    };
                    const updateHeaderDebt = (containerId, sumDateKey, amountKey, data, saldoPercent) => {
                        const sumDate = data[sumDateKey];
                        const amount = data[amountKey];
                        const $dataContainer = $("#" + containerId + " .data-container");

                        if ($dataContainer.length) {
                            const $debtElement = createDebtElement(sumDate, amount, saldoPercent);
                            if ($debtElement) {
                                $dataContainer.append($debtElement);
                            }
                        }
                    };

                    const calculateSaldoPercent = (saldo_1, saldo_2, saldo_3, saldo_4, saldo_5, saldo_6, saldo_7, key) => {
                            let saldoPercents = new Object();
                            if (saldo_7 != undefined) {
                                saldoPercents[`${key}_1`] = Math.round(((saldo_1 - saldo_7) / saldo_7) * 100 * 100) / 100;
                                saldoPercents[`${key}_2`] = Math.round(((saldo_2 - saldo_7) / saldo_7) * 100 * 100) / 100;
                                saldoPercents[`${key}_3`] = Math.round(((saldo_3 - saldo_7) / saldo_7) * 100 * 100) / 100;
                                saldoPercents[`${key}_4`] = Math.round(((saldo_4 - saldo_7) / saldo_7) * 100 * 100) / 100;
                                saldoPercents[`${key}_5`] = Math.round(((saldo_5 - saldo_7) / saldo_7) * 100 * 100) / 100;
                                saldoPercents[`${key}_6`] = Math.round(((saldo_6 - saldo_7) / saldo_7) * 100 * 100) / 100;
                                saldoPercents[`${key}_7`] = "";
                            } else if(saldo_6 != undefined) {
                                saldoPercents[`${key}_1`] = Math.round(((saldo_1 - saldo_6) / saldo_6) * 100 * 100) / 100;
                                saldoPercents[`${key}_2`] = Math.round(((saldo_2 - saldo_6) / saldo_6) * 100 * 100) / 100;
                                saldoPercents[`${key}_3`] = Math.round(((saldo_3 - saldo_6) / saldo_6) * 100 * 100) / 100;
                                saldoPercents[`${key}_4`] = Math.round(((saldo_4 - saldo_6) / saldo_6) * 100 * 100) / 100;
                                saldoPercents[`${key}_5`] = Math.round(((saldo_5 - saldo_6) / saldo_6) * 100 * 100) / 100;
                                saldoPercents[`${key}_6`] = "";
                                saldoPercents[`${key}_7`] = "";
                            } else if(saldo_5 != undefined) {
                                saldoPercents[`${key}_1`] = Math.round(((saldo_1 - saldo_5) / saldo_5) * 100 * 100) / 100;
                                saldoPercents[`${key}_2`] = Math.round(((saldo_2 - saldo_5) / saldo_5) * 100 * 100) / 100;
                                saldoPercents[`${key}_3`] = Math.round(((saldo_3 - saldo_5) / saldo_5) * 100 * 100) / 100;
                                saldoPercents[`${key}_4`] = Math.round(((saldo_4 - saldo_5) / saldo_5) * 100 * 100) / 100;
                                saldoPercents[`${key}_5`] = "";
                                saldoPercents[`${key}_6`] = "";
                                saldoPercents[`${key}_7`] = "";
                            } else if(saldo_4 != undefined) {
                                saldoPercents[`${key}_1`] = Math.round(((saldo_1 - saldo_4) / saldo_4) * 100 * 100) / 100;
                                saldoPercents[`${key}_2`] = Math.round(((saldo_2 - saldo_4) / saldo_4) * 100 * 100) / 100;
                                saldoPercents[`${key}_3`] = Math.round(((saldo_3 - saldo_4) / saldo_4) * 100 * 100) / 100;
                                saldoPercents[`${key}_4`] = "";
                                saldoPercents[`${key}_5`] = "";
                                saldoPercents[`${key}_6`] = "";
                                saldoPercents[`${key}_7`] = "";
                            } else if(saldo_3 != undefined) {
                                saldoPercents[`${key}_1`] = Math.round(((saldo_1 - saldo_3) / saldo_3) * 100 * 100) / 100
                                saldoPercents[`${key}_2`] = Math.round(((saldo_2 - saldo_3) / saldo_3) * 100 * 100) / 100;
                                saldoPercents[`${key}_3`] = "";
                                saldoPercents[`${key}_4`] = ""
                                saldoPercents[`${key}_5`] = "";
                                saldoPercents[`${key}_6`] = "";
                                saldoPercents[`${key}_7`] = "";
                            } else if (saldo_2 != undefined) {
                                saldoPercents[`${key}_1`] = Math.round(((saldo_1 - saldo_2) / saldo_2) * 100 * 100) / 100;
                                saldoPercents[`${key}_2`] = "";
                                saldoPercents[`${key}_3`] = "";
                                saldoPercents[`${key}_4`] = ""
                                saldoPercents[`${key}_5`] = "";
                                saldoPercents[`${key}_6`] = "";
                                saldoPercents[`${key}_7`] = "";
                            } else {
                                saldoPercents[`${key}_1`] = "";
                                saldoPercents[`${key}_2`] = "";
                                saldoPercents[`${key}_3`] = "";
                                saldoPercents[`${key}_4`] = "";
                                saldoPercents[`${key}_5`] = "";
                                saldoPercents[`${key}_6`] = "";
                                saldoPercents[`${key}_7`] = "";
                            }
                            return saldoPercents;
                        };

                    const formatSaldoPercent = (saldoPercent) => {
                        for (let key in saldoPercent) {
                            if (saldoPercent[key] < 0) {
                                saldoPercent[key] = `(-${(saldoPercent[key] * (-1)).toLocaleString('ru-RU', {
                                    minimumFractionDigits: 2,
                                    maximumFractionDigits: 2,
                                })}%)`;
                            } else if (saldoPercent[key] > 0) {
                                saldoPercent[key] = `(+${(saldoPercent[key]).toLocaleString('ru-RU', {
                                    minimumFractionDigits: 2,
                                    maximumFractionDigits: 2,
                                })}%)`;
                            } else if (saldoPercent[key] === 0) {
                                saldoPercent[key] = `(${(saldoPercent[key]).toLocaleString('ru-RU', {
                                    minimumFractionDigits: 2,
                                    maximumFractionDigits: 2,
                                })}%)`;
                            } else if (isNaN(saldoPercent[key])) {
                                saldoPercent[key] = `0%`;
                            } else {
                                saldoPercent[key] = `${saldoPercent[key]}`;
                            }
                        }
                        return saldoPercent;
                    };


                    const totalDebtSaldoPercent = formatSaldoPercent(calculateSaldoPercent(data.data["saldo_1"], data.data["saldo_2"], data.data["saldo_3"], data.data["saldo_4"], data.data["saldo_5"], data.data["saldo_6"], data.data["saldo_7"], "saldo"));
   

                    // Очищаем data-container перед добавлением новых данных
                    $("#total_debt .data-container").empty();
                    $("#region_debt .data-container").empty();

                    let prevListSaldo = document.getElementById("prevListSaldo");
                    let prevListKnsum = document.getElementById("prevListKnsum");

                    prevListSaldo.innerHTML = '';
                    prevListKnsum.innerHTML = '';

                    const updatePrevDebt = (container, sumDateKey, amountKey, data, saldoPercent) => {
                        const sumDate = data[sumDateKey];
                        const amount = data[amountKey];
                        
                        const debtElement = createDebtElement(sumDate, amount, saldoPercent);
                        if (debtElement) {
                            container.append(debtElement[0]);
                        }
                    };

                    if (quartalsSelect.value != 3) {
                        regionDebt.classList.add('block');
                        regionDebt.classList.remove('hidden');
                        let emptyDiv = document.getElementById("emptyDiv");
                        emptyDiv.classList.remove('block');
                        emptyDiv.classList.add('hidden');
                        const regionDebtSaldoPercent = formatSaldoPercent(calculateSaldoPercent(data.data["knsum_1"], data.data["knsum_2"], data.data["knsum_3"], data.data["knsum_4"], data.data["knsum_5"], data.data["knsum_6"], data.data["knsum_6"], "knsum"));
                        for (let i = 1; i <= 6; i++) {;
                            updateHeaderDebt("region_debt", `sum_date_${i}`, `knsum_${i}`, appData, regionDebtSaldoPercent[`knsum_${i}`]);
                        }
                    }

                    for (let i = 1; i <= 7; i++) {;
                        updateHeaderDebt("total_debt", `sum_date_${i}`, `saldo_${i}`, appData, totalDebtSaldoPercent[`saldo_${i}`]);
                    }



                    if(prevSaldo) {
                        prevSaldo.forEach(saldo => {
                            updatePrevDebt(prevListSaldo, `sum_date`, `saldo`, saldo, '');
                            updatePrevDebt(prevListKnsum, `sum_date`, `knsum`, saldo, '');
                        })
                    } else {
                        prevListSaldo.innerHTML = `<div class="mx-2">Нет данных за предыдущие периоды!</div>`;
                        prevListKnsum.innerHTML = `<div class="mx-2">Нет данных за предыдущие периоды!</div>`;
                    }

                    //Наименование
                    document.getElementById('employees_excel').setAttribute('emp-inn', inn);

                    // document.getElementById('commissionResult').
                    //Подгружаем выбранный вариант для "Проведение комиссии". Если в запросе нет данных о комиссии, то выбирается вариант по умолчанию. 
                    let selectedCommission = document.getElementById('commisson');
                    for (let i = 0; i < selectedCommission.options.length; i++) {
                        if (selectedCommission.options[i].text === appData.com_events) {
                            selectedCommission.selectedIndex = i;
                            break;
                        } else {
                            selectedCommission.selectedIndex = 0;
                        }


                    }
                    //Подгружаем выбранный вариант для "Результат комиссии". Если в запросе нет данных о результатах комиссии, то выбирается вариант по умолчанию. 
                    let select_st = document.getElementById('commissionResult');
                    for (let i = 0; i < select_st.options.length; i++) {
                        if (select_st.options[i].text === appData.events) {
                            select_st.selectedIndex = i;
                            break;
                        } else {
                            select_st.selectedIndex = 0;
                        }
                    }
                    //Подгружаем дату
                    document.getElementById('interactionDate').value = appData.com_date;

                    //Подгружаем чекбокс Мер воздействия
                    if (document.getElementById('measures')) {
                        document.getElementById('measures').checked = appData.measures === '1' ? true : false;
                    }

                    if (document.getElementById('administration')) {
                        document.getElementById('administration').checked = appData.administration === '1' ? true : false;
                    }

                    document.getElementById('commissionComment').value = appData.comment != null ? appData.comment : "";

                    const commissionComment = document.getElementById('commissionComment')

                    if (isNotPeriod) {

                        let uploadButton = document.getElementById("uploadButton");
                        uploadButton.setAttribute("disabled", "");


                        let measures = document.getElementById("measures");
                        measures.setAttribute("disabled", "");

                        let administration = document.getElementById("administration");
                        administration.setAttribute("disabled", "");

                        let commisson = document.getElementById("commisson");
                        commisson.setAttribute("disabled", "");

                        let commissionResult = document.getElementById("commissionResult");
                        commissionResult.setAttribute("disabled", "");

                        let interactionDate = document.getElementById("interactionDate");
                        interactionDate.setAttribute("disabled", "");

                        let saveButton = document.getElementById("saveButton");
                        saveButton.setAttribute("disabled", "");
                        saveButton.classList.remove('hover:bg-blue-600', 'focus:ring-blue-500');
                    }
                    /// BETA

                    ///

                    HSOverlay.open(modal)
                    // Теперь выполняем запрос для получения данных из таблицы 'action'
                    // Очищаем содержимое actionList перед новым запросом
                    const actionList = document.getElementById('actionList');
                    actionList.innerHTML = '';
                    const period = quartalsSelect.value
                    const actionUrl = `./comissions_api/get_action.php?inn=${inn}&period=${period}`;
                    return fetch(actionUrl);
                })
                .then(response => response.json())
                .then(responseData => {
                    if (responseData.success && responseData.data !== null) {
                        // Обработка данных из таблицы 'actions'
                        const actionData = responseData.data;
                        const actionContainer = document.createElement('div');

                        actionData.forEach(action => {
                            const actionItem = document.createElement('div');
                            const formattedDate = formatDate2(action.date);

                            // Создаем элемент для даты и добавляем классы к нему
                            const dateElement = document.createElement('span');
                            dateElement.classList.add('text-sm', 'text-gray-600');
                            dateElement.textContent = `${formattedDate}`;

                            // Добавляем элемент даты и информацию о пользователе в контейнер действия
                            actionItem.appendChild(dateElement);
                            actionItem.appendChild(document.createTextNode(` - ${action.username}`));
                            actionContainer.appendChild(actionItem);
                        });
                        // Вставляем данные из actionData в модальное окно
                        const actionList = document.getElementById('actionList');
                        actionList.appendChild(actionContainer);
                    } else {
                        console.log('Изменения еще не вносились');
                        const actionList = document.getElementById('actionList');
                        actionList.textContent = 'Нет истории изменений';
                    }
                })
                .catch(error => {
                    console.error('Ошибка при получении данных из таблицы actions:', error);
                });


        }





        //Сохранение данных по нажатию кнопки и закрытие формы
        window.onload = function() {
            //Обновление информации в строке таблицы по ИНН
            function updateTableRow(inn, commissionData, block2Data) {
                // Находим строку по индентификатору (INN)
                const row = document.querySelector(`tr[data-inn="${inn}"]`);
                if (row) {
                    // Обновляем ячейку Проведение комиссии
                    const commissionCell = row.children[row.children.length - 3];
                    let newCommissionData = commissionData.com_events;
                    if (commissionData.com_date) {
                        newCommissionData += newCommissionData ? ', Дата комиссии: ' + formatDate(commissionData.com_date) : 'Дата комиссии: ' + formatDate(commissionData.com_date);
                    }
                    commissionCell.innerHTML = newCommissionData;

                    // Обновляем ячейку Результат взаимодействия с НП
                    const block2Cell = row.children[row.children.length - 2];
                    let newBlock2Data = block2Data.events;
                    if (+block2Data.measures === 1) {
                        newBlock2Data += newBlock2Data ? ', Меры воздействия со стороны региональных / местных органов власти' : 'Меры воздействия со стороны региональных / местных органов власти';
                    }
                    block2Cell.innerHTML = newBlock2Data;
                }
                const period = quartalsSelect.value
                let reg = document.getElementById('regions_select').value;
                if (reg == "Выбор региона") {
                    reg = null;
                }
                const apiUrl = `./comissions_api/table.php?user=${userKey}&region=${reg}&period=${period}`; 
                const url = `./comissions_api/get_file_count.php?inn=${inn}&user=<?= $_SESSION['top-debts']['key'] ?>&period=${period}`;
                fetch(url)
                    .then(response => response.json())
                    .then(data => {
                        const fileCountCell = row.children[row.children.length - 1];
                        const fileCount = data.data[0]["file_count"];
                        if (parseInt(fileCount) !== 0) {
                            fileCountCell.innerHTML = '';
                                fileCountCell.innerHTML = `<div class="flex justify-center"><div class="font-bold">${fileCount}</div><svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-paperclip" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"> <path stroke="none" d="M0 0h24v24H0z" fill="none"></path> <path d="M15 7l-6.5 6.5a1.5 1.5 0 0 0 3 3l6.5 -6.5a3 3 0 0 0 -6 -6l-6.5 6.5a4.5 4.5 0 0 0 9 9l6.5 -6.5"></path> </svg></div>`;
                            } else {
                                fileCountCell.innerHTML = '';
                                fileCountCell.innerHTML = '-';
                            }
                    });
            }
            

            let saveButton = document.querySelector("#saveButton");

            let closeButton = document.querySelector(".hs-dropdown-toggle");

            saveButton.addEventListener("click", function(event) {
                event.preventDefault();

                let userKey = '<?= $_SESSION['top-debts']['key'] ?>';
                let kno = $('#beta_kno').text();
                let inn = $('#beta_inn').text();

                let interactionDateElement = document.getElementById('interactionDate');
                let interactionDate = interactionDateElement && interactionDateElement.value !== '' ? interactionDateElement.value : null;


                let measures = 0;
                let checkbox = document.getElementById('measures');
                if (checkbox.checked) {
                    measures = 1;
                } else {
                    measures = 0;
                }

                let administration = 0;
                let checkbox_administration = document.getElementById('administration');
                if (checkbox_administration.checked) {
                    administration = 1;
                } else {
                    administration = 0;
                }


                /**
                 * Проверка значения в элементе select
                 */
                function analyzeSelectElement(elementId) {
                    let element = document.getElementById(elementId);

                    if (element && element.options && typeof element.selectedIndex !== 'undefined') {
                        return element.selectedIndex === 0 ? '' : element.options[element.selectedIndex].text; // Возвращаем пустую строку, если выбранный элемент остался по умолчанию
                    } else {
                        return null; // Возвращаем null или другое значение, если элемент не найден
                    }
                }

                let commissonValue = analyzeSelectElement('commisson'); // Сохраняем значение комиссии
                let commissionResult = analyzeSelectElement('commissionResult'); // Сохраняем значение результата комиссии

                let commissionComment = document.getElementById('commissionComment').value.trim();
                
                //Создаем словарь для передачи всех сохранненых значений
                let urlParams = new URLSearchParams({
                    user: userKey,
                    kno: kno,
                    inn: inn,
                    interactionDate: interactionDate,
                    commissonValue: commissonValue,
                    commissionResult: commissionResult,
                    measures: measures,
                    administration: administration,
                    period: quartalsSelect.value,
                    commissionComment: commissionComment

                });

                fetch(`./comissions_api/save_changes.php?${urlParams.toString()}`)
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            const saveButton = document.getElementById('saveButton');
                            const savingAnimation = document.getElementById('saving_animation');
                            const savingText = document.getElementById('saving_text');

                            const dismissAlert = document.getElementById('dismiss-alert');
                            savingText.textContent = 'Сохранение';
                            savingAnimation.style.display = 'inline-block';
                            setTimeout(() => {
                                dismissAlert.removeAttribute('hidden');
                                saveButton.classList.remove('bg-blue-500', 'hover:bg-blue-600', 'focus:ring-blue-500');
                                saveButton.classList.add('bg-green-600', 'hover:bg-green-700');
                                savingAnimation.style.display = 'none';
                                savingText.textContent = 'Сохранить';
                            }, 1500);



                        } else {
                            console.error('API call failed with message:', data.message);
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                    });

                const newCommissionData = {
                    com_events: commissonValue,
                    com_date: interactionDate
                };
                const newBlock2Data = {
                    events: commissionResult,
                    measures: measures
                };
                updateTableRow(inn, newCommissionData, newBlock2Data);


            });
        }
    </script>
    <script>
        document.getElementById('toggleSpoiler').addEventListener('click', function() {
            var content = document.getElementById('spoilerContent');
            var downArrow = document.getElementById('downArrow');
            var upArrow = document.getElementById('upArrow');

            if (content.classList.contains('hidden')) {
                content.classList.remove('hidden');
                downArrow.classList.add('hidden');
                upArrow.classList.remove('hidden');
            } else {
                content.classList.add('hidden');
                downArrow.classList.remove('hidden');
                upArrow.classList.add('hidden');
            }
        });
    </script>
     <script>
        document.getElementById('toggleSpoilerSaldo').addEventListener('click', function() {
            var content = document.getElementById('spoilerContentSaldo');
            var contentKnsum = document.getElementById('spoilerContentKnsum');
            var downArrow = document.getElementById('downArrowSaldo');
            var upArrow = document.getElementById('upArrowSaldo');

            if (content.classList.contains('hidden')) {
                contentKnsum.classList.remove('hidden');
                content.classList.remove('hidden');
                downArrow.classList.add('hidden');
                upArrow.classList.remove('hidden');
            } else {
                content.classList.add('hidden');
                contentKnsum.classList.add('hidden');
                downArrow.classList.remove('hidden');
                upArrow.classList.add('hidden');
            }
        });
    </script>
    <script src="./modules/downloadregion.js"></script>
    <script src="./assets/js/preline.js"></script>
    <script src="./assets/js/darkmode.js"></script>
    <script src="./assets/js/jquery-3.7.1.min.js"></script>
    <script src="./modules/file_manager.js"></script>
    <script src="./modules/new_commissions_mode.js"></script>
</body>

</html>