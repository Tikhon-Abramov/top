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
    <title>Рейтинг МО - долг второго уровня Тест</title>
    <link rel="apple-touch-icon" sizes="180x180" href="/apple-touch-icon.png">
    <link rel="icon" type="image/png" sizes="32x32" href="/favicon-32x32.png">
    <link rel="icon" type="image/png" sizes="16x16" href="/favicon-16x16.png">
    <link rel="manifest" href="/site.webmanifest">
    <link rel="mask-icon" href="/safari-pinned-tab.svg" color="#5bbad5">
    <meta name="msapplication-TileColor" content="#da532c">
    <meta name="theme-color" content="#ffffff">
    <link rel="stylesheet" href="./assets/css/compiled.css?v=2">
    <link rel="stylesheet" href="./assets/css/tooltip.scss">
    <script src="./assets/js/toasts.js"></script>
    <script src="./assets/js/jquery-3.7.1.min.js"></script>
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
                            <a href="./index.php" class="text-gray-300 hover:bg-gray-700 hover:text-white rounded-md px-3 py-2 text-sm font-medium" aria-current="page">Комиссии</a>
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
                            <a href="./feedback.php" class="text-gray-300 hover:bg-gray-700 hover:text-white rounded-md px-3 py-2 text-sm font-medium">Обратная связь</a>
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

                                    <div class="hs-dropdown-menu transition-[opacity,margin] duration-[0.1ms] sm:duration-[150ms] hs-dropdown-open:opacity-100 opacity-0 sm:w-48 hidden z-10 bg-white sm:shadow-md rounded-lg p-2    before:absolute top-full sm:border before:-top-5 before:left-0 before:w-full before:h-5">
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
                                            <button type="button" class="w-full flex justify-between w-full items-center text-sm text-gray-800 rounded-md py-2 px-3 hover:bg-gray-100 focus:ring-2 focus:ring-blue-500   ">
                                                Sub Menu
                                                <svg class="sm:-rotate-90 ml-2 w-2.5 h-2.5 text-gray-600" width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                    <path d="M2 5L8.16086 10.6869C8.35239 10.8637 8.64761 10.8637 8.83914 10.6869L15 5" stroke="currentColor" stroke-width="2" stroke-linecap="round"></path>
                                                </svg>
                                            </button>

                                            <div class="hs-dropdown-menu transition-[opacity,margin] duration-[0.1ms] sm:duration-[150ms] hs-dropdown-open:opacity-100 opacity-0 sm:w-48 hidden z-10 sm:mt-2 bg-white sm:shadow-md rounded-lg p-2    before:absolute sm:border before:-right-5 before:top-0 before:h-full before:w-5 top-0 right-full !mx-[10px]">
                                                <a class="flex items-center gap-x-3.5 py-2 px-3 rounded-md text-sm text-gray-800 hover:bg-gray-100 focus:ring-2 focus:ring-blue-500   " href="#">
                                                    About
                                                </a>
                                                <a class="flex items-center gap-x-3.5 py-2 px-3 rounded-md text-sm text-gray-800 hover:bg-gray-100 focus:ring-2 focus:ring-blue-500   " href="#">
                                                    Downloads
                                                </a>
                                                <a class="flex items-center gap-x-3.5 py-2 px-3 rounded-md text-sm text-gray-800 hover:bg-gray-100 focus:ring-2 focus:ring-blue-500   " href="#">
                                                    Team Account
                                                </a>
                                            </div>
                                        </div>

                                        <a class="flex items-center gap-x-3.5 py-2 px-3 rounded-md text-sm text-gray-800 hover:bg-gray-100 focus:ring-2 focus:ring-blue-500   " href="#">
                                            Downloads
                                        </a>
                                        <a class="flex items-center gap-x-3.5 py-2 px-3 rounded-md text-sm text-gray-800 hover:bg-gray-100 focus:ring-2 focus:ring-blue-500   " href="#">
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
                <h1 class="text-3xl font-bold tracking-tight text-gray-900 ml-36">Долг второго уровня</h1>
                <a href="#" id="download_excel" class="ml-4 text-white bg-blue-500 hover:bg-blue-600 rounded-md px-3 py-2 text-base font-medium">Скачать статистику</a>
                <a href="#" id="download_detail" class="ml-4 text-white bg-blue-500 hover:bg-blue-600 rounded-md px-3 py-2 text-base font-medium">Скачать детализацию</a>
                <select style="display: none;" id="regions_select" class="ml-4 block border-gray-200 rounded-full text-sm focus:border-blue-500 focus:ring-blue-500">
                    <option disabled selected>Выбор региона</option>
                </select>
                <select style="display: none;" id="date_select" class="ml-4 block border-gray-200 rounded-full text-sm focus:border-blue-500 focus:ring-blue-500">
                    <option disabled selected>Выбор периода</option>
                </select>
            </div>
            <h1 class="text-sm font-semibold tracking-tight text-gray-900 text-left">Отдел сопровождения и развития внешних сервисов и <br>внедрения технологических процессов МИ ФНС России по управлению долгом</h1>
        </div>
    </header>

    <div class="container mx-auto mt-2">

        <div id="allStat" class="summary-card p-4 mb-4 bg-white rounded-lg block">
            <h3 class="text-lg font-semibold mb-2">Сводная информация по региону <span id='regionText'></span> на <span id='dateText'></span></h3>
            <div class="flex justify-between space-x-8 text-gray-800 font-bold">
                <div  class="text-center">
                    <p class="text-gray-600">Муниципальных округов</p>
                    <p id="totalMo">0</p>
                </div>
                <div  class="text-center">
                    <p class="text-gray-600">Предприятий</p>
                    <p id="totalOrgs">0</p>
                </div>
                <div  class="text-center">
                    <p class="text-gray-600">Сотрудников</p>
                    <p id="totalEmployees">0</p>
                </div>
                <div  class="text-center">
                    <p class="text-gray-600">Должников</p>
                    <p id="totalDebtors">0</p>
                </div>
                <div  class="text-center">
                    <p class="text-gray-600">Задолженность</p>
                    <p id="totalDebt">0 ₽</p>
                </div>
            </div>
        </div>

        <div id="boStat" class="summary-card p-4 mb-4 bg-white rounded-lg hidden">
            <h3 class="text-lg font-semibold mb-2">Сводная информация по бюджетным организациям по региону <span id='regionTextBo'></span> на <span id='dateTextBo'></span></h3>
            <div class="flex justify-between space-x-8 text-gray-800 font-bold">
                <div  class="text-center">
                    <p class="text-gray-600">Муниципальных округов</p>
                    <p id="totalMoBo">0</p>
                </div>
                <div  class="text-center">
                    <p class="text-gray-600">Предприятий</p>
                    <p id="totalOrgsBo">0</p>
                </div>
                <div  class="text-center">
                    <p class="text-gray-600">Сотрудников</p>
                    <p id="totalEmployeesBo">0</p>
                </div>
                <div  class="text-center">
                    <p class="text-gray-600">Должников</p>
                    <p id="totalDebtorsBo">0</p>
                </div>
                <div  class="text-center">
                    <p class="text-gray-600">Задолженность</p>
                    <p id="totalDebtBo">0 ₽</p>
                </div>
            </div>
        </div>

        <div id="notBoStat" class="summary-card p-4 mb-4 bg-white rounded-lg hidden">
            <h3 class="text-lg font-semibold mb-2">Сводная информация по небюджетным организациям по региону <span id='regionTextNotBo'></span> на <span id='dateTextNotBo'></span></h3>
            <div class="flex justify-between space-x-8 text-gray-800 font-bold">
                <div  class="text-center">
                    <p class="text-gray-600">Муниципальных округов</p>
                    <p id="totalMoNotBo">0</p>
                </div>
                <div  class="text-center">
                    <p class="text-gray-600">Предприятий</p>
                    <p id="totalOrgsNotBo">0</p>
                </div>
                <div  class="text-center">
                    <p class="text-gray-600">Сотрудников</p>
                    <p id="totalEmployeesNotBo">0</p>
                </div>
                <div  class="text-center">
                    <p class="text-gray-600">Должников</p>
                    <p id="totalDebtorsNotBo">0</p>
                </div>
                <div  class="text-center">
                    <p class="text-gray-600">Задолженность</p>
                    <p id="totalDebtNotBo">0 ₽</p>
                </div>
            </div>
        </div>

        <div class="mt-2 mb-4 flex justify-center">
            <fieldset class="summary-card p-4 mb-4 bg-white">
                <div class="text-lg font-semibold mb-2">Поиск информации</div>                    
                    <div class="mt-2 mb-4 flex justify-center">
                        <div class="relative w-3/4 max-w-2xl">
                            <input id="searchInput" type="text" placeholder="Введите ОКТМО, наименование МО или ИНН" class="bg-white shadow-md rounded-full border-2 border-gray-200 py-2 px-4 w-full" />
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
                        <div class="relative">
                                <input
                                    type="radio"
                                    id="bo"
                                    name="chooseOrgs"
                                    value="bo"/>
                                <label for="bo">
                                    Все бюджетные организации
                                </label>
                                <input
                                    type="radio"
                                    id="not-bo"
                                    name="chooseOrgs"
                                    value="not-bo"/>
                                <label for="not-bo">
                                    Все небюджетные организации
                                </label>
                                <input
                                    type="radio"
                                    id="all"
                                    name="chooseOrgs"
                                    value="all"/>
                                <label for="all">
                                    Все налогоплательщики
                                </label>
                            </div>
                        </div>
                        <div class="flex justify-center">
                            <button class="bg-blue-500 hover:bg-blue-600 text-white font-bold py-2 px-4 mx-2 rounded-full focus:outline-none focus:ring focus:border-blue-300" id="find">Применить фильтр</button>
                            <button class="bg-gray-100 hover:bg-gray-200 text-gray-800 font-bold py-2 px-4 mx-2 rounded-full focus:outline-none focus:ring focus:border-blue-300" id="clear">Сброс фильтра</button>
                        </div>
                    </div>
                </div>
            </fieldset>
        </div>




        <div class="container mx-auto mt-2 p-4 rounded-lg">
            <table id="table" class="border-collapse w-full rounded-lg block">
                <thead class="">
                    <tr class="sticky top-50 bg-white">
                        <th id="table_oktmo" class="border bg-white p-2 text-center text-gray-800 ">ОКТМО</th>
                        <th id="table_name" class="border bg-white p-2 text-center text-gray-800 ">Наименование МО</th>
                        <th id="table_orgs" class="border bg-white p-2 text-center text-gray-800 ">Общее кол-во предприятий</th>
                        <th id="table_employees" class="border bg-white p-2 text-center text-gray-800 ">Количество сотрудников</th>
                        <th id="table_debtors" class="border bg-white p-2 text-center text-gray-800 ">Количество должников</th>
                        <th id="table_debtors_ratio" class="border bg-white p-2 text-center text-gray-800 ">Доля должников к общему количеству сотрудников</th>
                        <th id="table_total_debt" class="border bg-white p-2 text-center text-gray-800 ">Общая сумма задолженности по сотрудникам</th>
                        <th id="table_rating" class="border bg-white p-2 text-center text-gray-800 ">Рейтинг</th>
                    </tr>
                </thead>
                <tbody>
                </tbody>
            </table>

            <table id="table-filter" class="bg-gray-100 border-collapse w-full mt-2 hidden">
                <thead class="">                                  
                    <tr>
                        <td class="bg-white text-center border border-gray-200 p-2 font-bold">ИНН</td>
                        <td class="bg-white text-center border border-gray-200 p-2 font-bold">Наименование</td>
                        <td class="bg-white text-center border border-gray-200 p-2 font-bold">Общая сумма задолженности по сотрудникам</td>
                        <td class="bg-white text-center border border-gray-200 p-2 font-bold">Количество сотрудников</td>
                        <td class="bg-white text-center border border-gray-200 p-2 font-bold">Количество должников</td>
                        <td class="bg-white text-center border border-gray-200 p-2 font-bold">Доля должников к общему количеству сотрудников</td>
                        <td class="bg-white text-center border border-gray-200 p-2 font-bold">Сотрудники</td>
                        <td class="bg-white text-center border border-gray-200 p-2 font-bold">БО</td>
                        <td class="bg-white text-center border border-gray-200 p-2 font-bold">ФССП</td>
                    </tr>
                </thead>
                <tbody></tbody>
            </table>
        </div>
    </div>

    <button id="moreFilter" class="bg-blue-500 hover:bg-blue-600 text-white font-bold py-2 px-4 rounded-full focus:outline-none focus:ring focus:border-blue-300 hidden">Загрузить еще плательщиков</button>


    <div id="datamodal" class="hs-overlay hidden w-full h-full fixed top-0 left-0 z-[60] overflow-x-hidden overflow-y-auto">
        <input type="hidden" id="user" value='<?= $_SESSION['top-debts']['key'] ?>'>
        <div class="hs-overlay-open:mt-7 hs-overlay-open:opacity-100 hs-overlay-open:duration-500 mt-0 opacity-0 ease-out transition-all lg:max-w-4xl lg:w-full m-3 lg:mx-auto">
            <div class="flex flex-col bg-white border shadow-sm rounded-xl  ">
                <div class="flex justify-between items-center py-3 px-4 border-b ">
                    <h3 class="font-bold text-gray-800 ">
                        ИНН <span id='appid'></span>
                    </h3>
                    <button type="button" class="hs-dropdown-toggle inline-flex flex-shrink-0 justify-center items-center h-8 w-8 rounded-md text-gray-500 hover:text-gray-400 focus:outline-none focus:ring-2 focus:ring-gray-400 focus:ring-offset-2 focus:ring-offset-white transition-all text-sm  " data-hs-overlay="#datamodal">
                        <span class="sr-only">Close</span>
                        <svg class="w-3.5 h-3.5" width="8" height="8" viewBox="0 0 8 8" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M0.258206 1.00652C0.351976 0.912791 0.479126 0.860131 0.611706 0.860131C0.744296 0.860131 0.871447 0.912791 0.965207 1.00652L3.61171 3.65302L6.25822 1.00652C6.30432 0.958771 6.35952 0.920671 6.42052 0.894471C6.48152 0.868271 6.54712 0.854471 6.61352 0.853901C6.67992 0.853321 6.74572 0.865971 6.80722 0.891111C6.86862 0.916251 6.92442 0.953381 6.97142 1.00032C7.01832 1.04727 7.05552 1.1031 7.08062 1.16454C7.10572 1.22599 7.11842 1.29183 7.11782 1.35822C7.11722 1.42461 7.10342 1.49022 7.07722 1.55122C7.05102 1.61222 7.01292 1.6674 6.96522 1.71352L4.31871 4.36002L6.96522 7.00648C7.05632 7.10078 7.10672 7.22708 7.10552 7.35818C7.10442 7.48928 7.05182 7.61468 6.95912 7.70738C6.86642 7.80018 6.74102 7.85268 6.60992 7.85388C6.47882 7.85498 6.35252 7.80458 6.25822 7.71348L3.61171 5.06702L0.965207 7.71348C0.870907 7.80458 0.744606 7.85498 0.613506 7.85388C0.482406 7.85268 0.357007 7.80018 0.264297 7.70738C0.171597 7.61468 0.119017 7.48928 0.117877 7.35818C0.116737 7.22708 0.167126 7.10078 0.258206 7.00648L2.90471 4.36002L0.258206 1.71352C0.164476 1.61976 0.111816 1.4926 0.111816 1.36002C0.111816 1.22744 0.164476 1.10028 0.258206 1.00652Z" fill="currentColor" />
                        </svg>
                    </button>

                </div>

                <p class="text-center text-md font-medium p-4" id="beta_name"></p>
                <div class="grid grid-cols-3 gap-4 p-4">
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
                    <div class="col-span-3 grid grid-cols-2 gap-4">
                        <!-- Сотрудники v2 -->
                        <div class="space-y-2" id="total_debt">
                            <p class="text-sm text-gray-600 font-medium">Сотрудники</p>
                            <div>
                                <div><span class="text-sm text-gray-600">Всего: </span><span id="employees_v2_total"></span></div>
                                <div><span class="text-sm text-gray-600">Должников: </span><span id="employees_v2_debtors"></span></div>
                                <div><span class="text-sm text-gray-600 flex items-center">Сумма задолженности: <span id="employees_v2_sum" class="ml-2 text-base text-black"></span></span></div>
                            </div>
                        </div>
                    </div>

                </div>

            </div>
        </div>
    </div>



    <div id="feedbackAlert" class="fixed bottom-0 right-0 z-[60] sm:max-w-sm w-full mx-auto p-6">
        <div class="p-4 bg-white border border-gray-200 rounded-xl shadow-sm  ">
            <div class="flex gap-x-4">
                <p class="text-sm text-gray-800 ">
                    Свои предложения и найденные ошибки вы можете направить на <a class="inline-flex items-center gap-x-1.5 text-blue-600 decoration-2 hover:underline font-medium" href="./feedback.php">странице обратной связи</a>
                </p>
                <div>
                    <button type="button" class="inline-flex rounded-full p-2 text-gray-500 hover:bg-gray-300 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-offset-gray-50 focus:ring-gray-600" data-hs-remove-element="#feedbackAlert">
                        <span class="sr-only">Dismiss</span>
                        <svg class="h-3 w-3" width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                            <path d="M0.92524 0.687069C1.126 0.486219 1.39823 0.373377 1.68209 0.373377C1.96597 0.373377 2.2382 0.486219 2.43894 0.687069L8.10514 6.35813L13.7714 0.687069C13.8701 0.584748 13.9882 0.503105 14.1188 0.446962C14.2494 0.39082 14.3899 0.361248 14.5321 0.360026C14.6742 0.358783 14.8151 0.38589 14.9468 0.439762C15.0782 0.493633 15.1977 0.573197 15.2983 0.673783C15.3987 0.774389 15.4784 0.894026 15.5321 1.02568C15.5859 1.15736 15.6131 1.29845 15.6118 1.44071C15.6105 1.58297 15.5809 1.72357 15.5248 1.85428C15.4688 1.98499 15.3872 2.10324 15.2851 2.20206L9.61883 7.87312L15.2851 13.5441C15.4801 13.7462 15.588 14.0168 15.5854 14.2977C15.5831 14.5787 15.4705 14.8474 15.272 15.046C15.0735 15.2449 14.805 15.3574 14.5244 15.3599C14.2437 15.3623 13.9733 15.2543 13.7714 15.0591L8.10514 9.38812L2.43894 15.0591C2.23704 15.2543 1.96663 15.3623 1.68594 15.3599C1.40526 15.3574 1.13677 15.2449 0.938279 15.046C0.739807 14.8474 0.627232 14.5787 0.624791 14.2977C0.62235 14.0168 0.730236 13.7462 0.92524 13.5441L6.59144 7.87312L0.92524 2.20206C0.724562 2.00115 0.611816 1.72867 0.611816 1.44457C0.611816 1.16047 0.724562 0.887983 0.92524 0.687069Z" fill="currentColor" />
                        </svg>
                    </button>
                </div>
            </div>
        </div>
    </div>
    <div id="infoAlert" class="fixed bottom-0 left-1/2 transform -translate-x-1/2 z-[60] sm:max-w-4xl w-full mx-auto p-6">
        <div class="p-4 bg-white border border-gray-200 rounded-xl shadow-sm  ">
            <div class="flex justify-between items-center gap-x-5 sm:gap-x-10">
                <h2 class="text-sm text-gray-800 ">
                    Для просмотра информации по МО нажмите на строку. Для просмотра карточки НП - нажмите на запись.
                </h2>
                <button type="button" class="inline-flex rounded-full p-2 text-gray-500 hover:bg-gray-300 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-offset-gray-50 focus:ring-gray-600" data-hs-remove-element="#infoAlert">
                    <span class="sr-only">Dismiss</span>
                    <svg class="h-3 w-3" width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                        <path d="M0.92524 0.687069C1.126 0.486219 1.39823 0.373377 1.68209 0.373377C1.96597 0.373377 2.2382 0.486219 2.43894 0.687069L8.10514 6.35813L13.7714 0.687069C13.8701 0.584748 13.9882 0.503105 14.1188 0.446962C14.2494 0.39082 14.3899 0.361248 14.5321 0.360026C14.6742 0.358783 14.8151 0.38589 14.9468 0.439762C15.0782 0.493633 15.1977 0.573197 15.2983 0.673783C15.3987 0.774389 15.4784 0.894026 15.5321 1.02568C15.5859 1.15736 15.6131 1.29845 15.6118 1.44071C15.6105 1.58297 15.5809 1.72357 15.5248 1.85428C15.4688 1.98499 15.3872 2.10324 15.2851 2.20206L9.61883 7.87312L15.2851 13.5441C15.4801 13.7462 15.588 14.0168 15.5854 14.2977C15.5831 14.5787 15.4705 14.8474 15.272 15.046C15.0735 15.2449 14.805 15.3574 14.5244 15.3599C14.2437 15.3623 13.9733 15.2543 13.7714 15.0591L8.10514 9.38812L2.43894 15.0591C2.23704 15.2543 1.96663 15.3623 1.68594 15.3599C1.40526 15.3574 1.13677 15.2449 0.938279 15.046C0.739807 14.8474 0.627232 14.5787 0.624791 14.2977C0.62235 14.0168 0.730236 13.7462 0.92524 13.5441L6.59144 7.87312L0.92524 2.20206C0.724562 2.00115 0.611816 1.72867 0.611816 1.44457C0.611816 1.16047 0.724562 0.887983 0.92524 0.687069Z" fill="currentColor" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <script src="./modules/index.js"></script>
    <script>
        toastInit();
        document.addEventListener("DOMContentLoaded", function() {
            var userRegion = '<?= $_SESSION['top-debts']['region'] ?>'

            let downloadDetailButton = document.getElementById("download_detail");

            if (userRegion == '5000' || userRegion == '7700' || userRegion == '7800') {
                downloadDetailButton.classList.add("hidden");
            } else {
                downloadDetailButton.classList.remove("hidden");
            }

            setTimeout(function() {
                let infoBanner = document.getElementById("infoAlert");
                let feedbackBanner = document.getElementById("feedbackAlert");
    
                if (infoBanner) {
                    infoBanner.style.display = "none";
                }

                if (feedbackBanner) {
                    feedbackBanner.style.display = "none";
                }
            }, 5000);
        });


        var userKey = '<?= $_SESSION['top-debts']['key'] ?>'

        const datesSelect = document.getElementById('date_select');

        let date;

        fetch(`./mo_api/get_dates.php?user=${userKey}`)
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    datesSelect.style.display = "inline-block";
                    data.data.forEach(item => {
                        const option = document.createElement('option');
                        option.value = item.debt_date;
                        let data = item.debt_date.split('-');
                        option.text = `${data[2]}.${data[1]}.${data[0]}`;
                        if (item.is_max == "1") {
                            option.classList.add("font-bold");
                            option.setAttribute("selected", "")
                            date = item.debt_date;
                        }
                        datesSelect.appendChild(option);
                    });
                } else {
                    loadData(userKey, null)
                }
            })

            .catch(error => {
                console.log('Error:', error);
            });

            datesSelect.onchange = function() {
                date = datesSelect.value;
                loadData(userKey, regionsSelect.value);
            };

        const regionsSelect = document.getElementById('regions_select');
        let selectedRegion = '<?= $_SESSION['top-debts']['region'] ?>';
        if (!/^[0]+$/.test(selectedRegion)) {
            $('#regionText').text(selectedRegion);
            $('#regionTextBo').text(selectedRegion);
            $('#regionTextNotBo').text(selectedRegion);
            resetFilter();
            toggleResetButtonVisibility(false);
        }

        fetch(`./mo_api/get_regions.php?user=${userKey}`)
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    regionsSelect.style.display = "inline-block";
                    const table = document.getElementById('table');
                    const row = table.insertRow(-1);
                    const cell = document.createElement('td');
                    cell.className = "bg-white border p-2 text-center text-gray-800  border-gray-200 ";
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
                    loadData(userKey, null)
                }
            })

            .catch(error => {
                console.log('Error:', error);
            });

        regionsSelect.onchange = function() {
            selectedRegion = regionsSelect.value;
            loadData(userKey, selectedRegion);
        };

        let filterStat;
        let lastId = 0;

        const findButton = document.querySelector("#find");
        findButton.addEventListener('click', () => {
            let region = document.getElementById('regions_select').value;
            let reg = region;


            if (region == undefined || region == "Выбор региона") {
                reg = null;
            }

            const ratingDate = date;
            let checked = document.querySelector('input[name="chooseOrgs"]:checked');
            if (checked != null) {
                filterStat = checked.value;
            }
            lastId = 0;

            let allStat = document.getElementById('allStat');
            let boStat = document.getElementById('boStat');
            let notBoStat = document.getElementById('notBoStat');

            const detailApiUrl = `./mo_api/filter.php?user=${userKey}&region=${reg}&filter=${filterStat}&date=${ratingDate}&id=${lastId}`;
            const table = document.getElementById('table');
            const tableFilter = document.getElementById('table-filter');

            resetFilter(true);
            table.classList.remove("block");
            table.classList.add("hidden");
            tableFilter.classList.remove("hidden");
            tableFilter.classList.add("block");

            if (filterStat == "bo") {
                allStat.classList.remove("block");
                allStat.classList.add("hidden");
                boStat.classList.remove("hidden");
                boStat.classList.add("block");
            } else if (filterStat == "not-bo") {
                allStat.classList.remove("block");
                allStat.classList.add("hidden");
                notBoStat.classList.remove("hidden");
                notBoStat.classList.add("block");
            } else {
                boStat.classList.remove("block");
                boStat.classList.add("hidden");
                notBoStat.classList.remove("block");
                notBoStat.classList.add("hidden");
                allStat.classList.remove("hidden");
                allStat.classList.add("block");
            }

            fetch(detailApiUrl)
                .then(response => response.json())
                .then(data => {
                    if (data.success && data.data) {
                        lastId = data.data[data.data.length - 1].id;
                        fillFilterTable(data);
                        const moreButton = document.querySelector("#moreFilter");

                        if (filterStat == "bo") {
                            if (tableFilter.rows.length - 1 < totalOrgsBoCount) {
                                moreButton.classList.remove("hidden");
                                moreButton.classList.add("block");
                            }
                        } else if (filterStat == "not-bo") {
                            if (tableFilter.rows.length - 1 < totalOrgsNotBoCount) {
                                moreButton.classList.remove("hidden");
                            moreButton.classList.add("block");
                            }
                            
                        } else {
                            if (tableFilter.rows.length - 1 < totalOrgsAllCount) {
                                moreButton.classList.remove("hidden");
                                moreButton.classList.add("block");
                            }
                        }
                    }
                });
        })

        const clearButton = document.querySelector("#clear");
        clearButton.addEventListener('click', () => {
            let checked = document.querySelector('input[name="chooseOrgs"]:checked');
            if (checked != null) {
                checked.checked = false;
            }
            resetFilter(true);
            lastId = 0;
        })

        const moreButton = document.querySelector("#moreFilter");
        moreButton.addEventListener('click', () => {
            let region = document.getElementById('regions_select').value;
            let reg = region;

            if (region == undefined || region == "Выбор региона") {
                reg = null;
            }

            const ratingDate = date;
            filterStat = document.querySelector('input[name="chooseOrgs"]:checked').value;

            const detailApiUrl = `./mo_api/filter.php?user=${userKey}&region=${reg}&filter=${filterStat}&date=${ratingDate}&id=${lastId}`;
            const table = document.getElementById('table');
            const tableFilter = document.getElementById('table-filter');

            table.classList.remove("block");
            table.classList.add("hidden");
            tableFilter.classList.remove("hidden");
            tableFilter.classList.add("block");

            fetch(detailApiUrl)
                .then(response => response.json())
                .then(data => {
                    if (data.success && data.data) {
                        lastId = data.data[data.data.length - 1].id;
                        fillFilterTable(data);
                        if (filterStat == "bo") {
                            if (tableFilter.rows.length - 1 == totalOrgsBoCount) {
                                moreButton.classList.remove("block");
                                moreButton.classList.add("hidden");
                            }
                        } else if (filterStat == "not-bo") {
                            if (tableFilter.rows.length - 1 == totalOrgsNotBoCount) {
                                moreButton.classList.remove("block");
                                moreButton.classList.add("hidden");
                            }
                            
                        } else {
                            if (tableFilter.rows.length - 1 == totalOrgsAllCount) {
                                moreButton.classList.remove("block");
                                moreButton.classList.add("hidden");
                            }
                        }
                    }
                });
        })



        const resetButton = document.querySelector('#resetButton');
        const searchButton = document.querySelector('#searchButton');
        const searchInput = document.getElementById('searchInput'); // Получаем поле ввода поиска

        resetButton.addEventListener('click', () => {
            resetFilter();
            let checked = document.querySelector('input[name="chooseOrgs"]:checked');
            if (checked != null) {
                checked.checked = false;
            }
            resetFilter(true);
            lastId = 0;
            toggleResetButtonVisibility(false); // Скрываем кнопку "Сброс" после нажатия на нее
        });

        searchButton.addEventListener('click', () => {
            const searchQuery = searchInput.value.trim();
            if (searchQuery !== '') {
                performSearch(searchQuery);
                let checked = document.querySelector('input[name="chooseOrgs"]:checked');
                if (checked != null) {
                    checked.checked = false;
                }
                toggleResetButtonVisibility(true); // Показываем кнопку "Сброс" после нажатия на "Поиск"
            }
        });

        // Добавляем обработчик события keyup для поля ввода поиска
        searchInput.addEventListener('keyup', (event) => {
            if (event.key === 'Enter' && searchInput.value.trim() !== '') {
                // Если нажата клавиша "Enter" и поле ввода не пусто, выполняем поиск
                performSearch(searchInput.value.trim());
                toggleResetButtonVisibility(true); // Показываем кнопку "Сброс" после нажатия на "Enter"
            }
        });

        function resetFilter(fromFilter=false) {
            // Очистим поле ввода
            const searchInput = document.getElementById('searchInput');
            let a = searchInput.value;
            searchInput.value = '';
            const table = document.getElementById('table');
            const tableFilter = document.getElementById('table-filter');

            let allStat = document.getElementById('allStat');
            let boStat = document.getElementById('boStat');
            let notBoStat = document.getElementById('notBoStat');

            if (/^\d{10,12}$/.test(a) || a == "" || fromFilter) {
                table.classList.add("block");
                table.classList.remove("hidden");
                tableFilter.classList.add("hidden");
                tableFilter.classList.remove("block");

                if (fromFilter) {
                    allStat.classList.add("block");
                    allStat.classList.remove("hidden");
                    boStat.classList.add("hidden");
                    boStat.classList.remove("block");
                    notBoStat.classList.add("hidden");
                    notBoStat.classList.remove("block");
                }
            }

            
            const moreButton = document.querySelector("#moreFilter");
            moreButton.classList.remove("block");
            moreButton.classList.add("hidden");

            const tableRows = table.getElementsByTagName('tr');

            for (let i = 1; i < tableRows.length; i++) {
                tableRows[i].style.display = '';
            }

            // Удаление старых данных из таблицы tableFilter
            for (let i = tableFilter.rows.length - 1; i > 0; i--) {
                tableFilter.deleteRow(i);
            }

            toggleResetButtonVisibility(false);  
        }

        function toggleResetButtonVisibility(visible) {
            const resetButton = document.querySelector('#resetButton');
            const searchButton = document.querySelector('#searchButton');
            const searchInput = document.getElementById('searchInput');
            resetButton.style.display = visible ? 'block' : 'none';
        }

        function fillFilterTable(data) {
            if (data.success && data.data) {
                const tbody = $('#table-filter tbody');
                data.data.forEach(detail => {
                    const newDiv = document.createElement("div");
                    let nameCellStyle = '';
                    let isFsspCellStyle = ''; // Хранение стиля столбца наименование

                    //проверка столбца is_budget , для применения стиля
                    if (detail.is_budget === '<span class="text-orange-400">Да</span>') {
                        nameCellStyle = 'text-orange-400';
                    }

                    if (detail.is_fssp === '<span class="text-blue-600">Да</span>') {
                        nameCellStyle = 'text-blue-600';
                    }

                    const empsaldoall = parseFloat(detail.empsaldoall);
                    let formattedEmpsaldoall = "Ошибка в данных";
                    if (!isNaN(empsaldoall)) {
                        formattedEmpsaldoall = empsaldoall.toLocaleString('ru-RU', {
                            style: 'currency',
                            currency: 'RUB',
                            minimumFractionDigits: 2,
                            maximumFractionDigits: 2,
                        });
                    } else {
                        console.error('Не удалось преобразовать значение в число');
                    }
                    const formattedEmpcntall = parseInt(detail.empcntall).toLocaleString('ru-RU');
                    const formattedEmpdebtall = parseInt(detail.empdebtall).toLocaleString('ru-RU');

                    const debtorsRatio = ((parseInt(detail.empdebtall) / parseInt(detail.empcntall)) * 100).toFixed(2) + '%';
                    let tr = `
                        <tr>
                            <td class="bg-white border border-gray-200 p-2"><button class="text-left underline text-blue-600 dark:text-blue-500"  ondblclick="openInfoModal('${detail.inn}')"  data-bs-toggle="tooltip" title="Нажмите дважды для открытия информации.">${detail.inn}</button></td>

                            <td class="bg-white border border-gray-200 p-2 "><button class="text-left ${nameCellStyle} ${isFsspCellStyle}"  ondblclick="openInfoModal('${detail.inn}')" data-bs-toggle="tooltip" title="Нажмите дважды,чтобы открыть информацию.">${detail.name}</button></td>

                            <td class="bg-white border border-gray-200 p-2 text-right"><button class="text-left" ondblclick="openInfoModal('${detail.inn}')" data-bs-toggle="tooltip" title="Нажмите дважды,чтобы открыть информацию.">${formattedEmpsaldoall}</button></td>
                            <td class="bg-white border border-gray-200 p-2 text-right"><button class="text-left" ondblclick="openInfoModal('${detail.inn}')" data-bs-toggle="tooltip" title="Нажмите дважды,чтобы открыть информацию.">${formattedEmpcntall}</button></td>
                            <td class="bg-white border border-gray-200 p-2 text-right"><button class="text-left" ondblclick="openInfoModal('${detail.inn}')" data-bs-toggle="tooltip" title="Нажмите дважды,чтобы открыть информацию.">${formattedEmpdebtall}</button></td>
                            <td class="bg-white border border-gray-200 p-2 text-right"><button class="text-left" ondblclick="openInfoModal('${detail.inn}')" data-bs-toggle="tooltip" title="Нажмите дважды,чтобы открыть информацию.">${debtorsRatio}</button></td>
                            <td class="bg-white border border-gray-200 p-2 text-center"><button class="underline text-blue-600 dark:text-blue-500" onclick="moEmployeesDownload('${detail.inn}')" data-bs-togle="tooltip" title="Нажмите, чтобы скачать статистику по сотрудникам организации.">Скачать</button></td>
                            <td class = "bg-white border border-gray-200 p-2 text-center">${detail.is_budget}</td>
                            <td class = "bg-white border border-gray-200 p-2 text-center">${detail.is_fssp}</td>
                        </tr>
                    `;
                    tbody.append(tr);

                });
            }
        }

        function performSearch(query) {
            const table = document.getElementById('table');
            const tableFilter = document.getElementById('table-filter');
            const rows = table.getElementsByTagName('tr');

            const lowerCaseQuery = query.toLowerCase();
            let region = document.getElementById('regions_select').value;
            let reg = region;
            if (region == undefined || region == "Выбор региона") {
                reg = null;
            }
            if (/^\d{10,12}$/.test(lowerCaseQuery)) {
                for (let i = tableFilter.rows.length - 1; i > 0; i--) {
                    tableFilter.deleteRow(i);
                }
                table.classList.remove("block");
                table.classList.add("hidden");
                tableFilter.classList.remove("hidden");
                tableFilter.classList.add("block");
                const ratingDate = date;
                const detailApiUrl = `./mo_api/find_inn.php?user=${userKey}&region=${reg}&inn=${lowerCaseQuery}&date=${ratingDate}`;

                fetch(detailApiUrl)
                    .then(response => response.json())
                    .then(data => {
                        fillFilterTable(data);
                    })
                    .catch(error => {
                        console.error("Error fetching detail data:", error);
                    });
            } else {
                table.classList.remove("hidden");
                table.classList.add("block");
                tableFilter.classList.remove("block");
                tableFilter.classList.add("hidden");
                for (let i = 1; i < rows.length - 1; i += 2) {
                const oktmoCell = rows[i].querySelector('td:nth-child(1)');
                const nameCell = rows[i].querySelector('td:nth-child(2)'); 

                const oktmo = oktmoCell.textContent;
                
                const name = nameCell.textContent.toLowerCase();

                
                if (oktmo.includes(lowerCaseQuery) || name.includes(lowerCaseQuery)) {
                    rows[i].style.display = '';
                } else {
                    rows[i].style.display = 'none';
                }
                }
            }
            const moreButton = document.querySelector("#moreFilter");
            moreButton.classList.remove("block");
            moreButton.classList.add("hidden");
        }


        function openInfoModal(inn) {
            const ratingDate = date;
            const url = `./mo_api/inn_info.php?inn=${inn}&user=<?= $_SESSION['top-debts']['key'] ?>&date=${ratingDate}`;
            fetch(url)
                .then(response => response.json())
                .then(data => {
                    const appData = data.data;
                    const modal = document.getElementById('datamodal');
                    if (appData && Object.keys(appData).length !== 0) {
                        // Заполняем информацию о сотрудниках
                        const totalEmployees = appData.avr_headcnt; // Общее количество сотрудников
                        const debtorEmployees = appData.employees.counter; // Количество сотрудников-должников (пример)
                        const debtorAmount = appData.employees.saldo; // Общая сумма долга (пример)
                        const debtorPercent = (debtorEmployees / totalEmployees * 100).toFixed(2); // Процент должников
                        const debtorAmountFormatted = debtorAmount.toLocaleString('ru-RU', {
                            style: 'currency',
                            currency: 'RUB',
                            minimumFractionDigits: 2,
                            maximumFractionDigits: 2,
                        });


                        // Обновляем текстовый узел в элементе
                        $("#employees_v2_total").text(totalEmployees);
                        $("#employees_v2_debtors").text(`${debtorEmployees} (${debtorPercent}%)`);
                        //$("#employees_v2_sum").html(`debtorAmountFormatted <button class="" onclick="moEmployeesDownload('${appData.inn}')">Сотрудники</button>`);
                        $("#employees_v2_sum").html(`${debtorAmountFormatted} 
    <button onclick="moEmployeesDownload('${appData.inn}')" type="button" class="py-1 px-2 inline-flex justify-center items-center gap-1 rounded-md border font-medium bg-white text-gray-700 shadow-sm align-middle hover:bg-white transition-all text-xs">
        Сотрудники
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1" stroke="currentColor" class="cursor-pointer w-4 h-4 ml-1">
            <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5M16.5 12L12 16.5m0 0L7.5 12m4.5 4.5V3" />
        </svg>
    </button>`);

                        // Заполняем остальную информацию
                        $("#appid").text(appData.inn || "Нет данных");
                        $("#beta_name").text(appData.name || "Нет данных");
                        $("#beta_inn").text(appData.inn || "Нет данных");
                        $("#beta_kno").text(appData.kno || "Нет данных");
                        $("#beta_oktmo").text(appData.oktmo || "Нет данных");
                        $("#beta_address").text(normalizeAddress(appData.address) || "Нет данных");
                        $("#beta_okved").text(appData.okved || "Нет данных");
                        HSOverlay.open(modal);
                    } else {
                        console.log("Нет данных");
                        alert("Нет данных");
                    }
                })
                .catch(error => {
                    console.error('Ошибка:', error);
                    alert("Ошибка запроса");
                });
        }

        let totalOrgsBoCount;
        let totalOrgsNotBoCount;
        let totalOrgsAllCount;



        function loadData(userKey, region) {
            const ratingDate = date;
            let reg = region;
            if (region == "Выбор региона" || region == undefined) {
                reg = null;
            }
            const apiUrl = `./mo_api/table.php?user=${userKey}&region=${reg}&date=${ratingDate}`;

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

            fetch(apiUrl)
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        console.log(data.data)
                        resetFilter();
                        toggleResetButtonVisibility(false);
                        const table = document.getElementById('table');

                        // Удаление старых данных из таблицы
                        for (let i = table.rows.length - 1; i > 0; i--) {
                            table.deleteRow(i);
                        }

                        const $tbody = $('#table tbody');

                        // Вычисление debtorsRatio и добавление его к каждому объекту
                        const itemsWithRatio = data.data.map(item => {
                            const debtorsRatio = (parseInt(item.moempdebtall) / parseInt(item.moempcntall)) * 100;
                            const debt = parseFloat(item.moempsaldoall);
                            return {
                                ...item,
                                debtorsRatio,
                                debt
                            };
                        });

                        const boStatUrl = `./mo_api/bo_stat.php?user=${userKey}&region=${reg}&date=${ratingDate}`;

                        let boStat = fetch(boStatUrl)
                            .then(response => response.json())
                            .then(data => {
                                if (data.success) {
                                    const itemsWithRatio = data.data.map(item => {
                                        const debtorsRatio = (parseInt(item.moempdebtall) / parseInt(item.moempcntall)) * 100;
                                        const debt = parseFloat(item.moempsaldoall);
                                        return {
                                            ...item,
                                            debtorsRatio,
                                            debt
                                        };
                                    });
                                    let totalOrgsCount = itemsWithRatio.reduce((acc, item) => acc + parseInt(item.moorgcnt), 0);
                                    let totalEmployeesCount = itemsWithRatio.reduce((acc, item) => acc + parseInt(item.moempcntall), 0);
                                    let totalDebtorsCount = itemsWithRatio.reduce((acc, item) => acc + parseInt(item.moempdebtall), 0);
                                    let totalDebtCount = itemsWithRatio.reduce((acc, item) => acc + item.debt, 0);

                                    totalOrgsBoCount = totalOrgsCount;

                                    totalOrgsBo.textContent = parseInt(totalOrgsCount).toLocaleString('ru-RU');
                                    totalEmployeesBo.textContent = parseInt(totalEmployeesCount).toLocaleString('ru-RU');
                                    totalDebtorsBo.textContent = parseInt(totalDebtorsCount).toLocaleString('ru-RU');
                                    totalDebtBo.textContent = totalDebtCount.toLocaleString('ru-RU', {
                                        style: 'currency',
                                        currency: 'RUB',
                                        minimumFractionDigits: 2,
                                        maximumFractionDigits: 2,
                                    });
                                }
                            });

                        const notBoStatUrl = `./mo_api/not_bo_stat.php?user=${userKey}&region=${reg}&date=${ratingDate}`;

                        fetch(notBoStatUrl)
                            .then(response => response.json())
                            .then(data => {
                                if (data.success) {
                                    const itemsWithRatio = data.data.map(item => {
                                        const debtorsRatio = (parseInt(item.moempdebtall) / parseInt(item.moempcntall)) * 100;
                                        const debt = parseFloat(item.moempsaldoall);
                                        return {
                                            ...item,
                                            debtorsRatio,
                                            debt
                                        };
                                    });
                                    let totalOrgsCount = itemsWithRatio.reduce((acc, item) => acc + parseInt(item.moorgcnt), 0);
                                    let totalEmployeesCount = itemsWithRatio.reduce((acc, item) => acc + parseInt(item.moempcntall), 0);
                                    let totalDebtorsCount = itemsWithRatio.reduce((acc, item) => acc + parseInt(item.moempdebtall), 0);
                                    let totalDebtCount = itemsWithRatio.reduce((acc, item) => acc + item.debt, 0);

                                    totalOrgsNotBoCount = totalOrgsCount;

                                    totalOrgsNotBo.textContent = parseInt(totalOrgsCount).toLocaleString('ru-RU');
                                    totalEmployeesNotBo.textContent = parseInt(totalEmployeesCount).toLocaleString('ru-RU');
                                    totalDebtorsNotBo.textContent = parseInt(totalDebtorsCount).toLocaleString('ru-RU');
                                    totalDebtNotBo.textContent = totalDebtCount.toLocaleString('ru-RU', {
                                        style: 'currency',
                                        currency: 'RUB',
                                        minimumFractionDigits: 2,
                                        maximumFractionDigits: 2,
                                    });
                                }
                            });


                        // Сортировка массива объектов по debtorsRatio
                        itemsWithRatio.sort((a, b) => a.debtorsRatio - b.debtorsRatio);

                        // Присваивание ранга каждому объекту
                        itemsWithRatio.forEach((item, index) => item.rank = index + 1);

                        let totalMoCount = 1;

                        // Подсчет сводной информации
                        totalMoCount = itemsWithRatio.reduce((acc, item) => totalMoCount += 1);

                        let totalOrgsCount = itemsWithRatio.reduce((acc, item) => acc + parseInt(item.moorgcnt), 0);
                        let totalEmployeesCount = itemsWithRatio.reduce((acc, item) => acc + parseInt(item.moempcntall), 0);
                        let totalDebtorsCount = itemsWithRatio.reduce((acc, item) => acc + parseInt(item.moempdebtall), 0);
                        let totalDebtCount = itemsWithRatio.reduce((acc, item) => acc + item.debt, 0);

                        totalOrgsAllCount = totalOrgsCount;

                        totalMoBo.textContent = parseInt(totalMoCount).toLocaleString('ru-RU');
                        totalMoNotBo.textContent = parseInt(totalMoCount).toLocaleString('ru-RU');

                        totalMo.textContent = parseInt(totalMoCount).toLocaleString('ru-RU');
                        totalOrgs.textContent = parseInt(totalOrgsCount).toLocaleString('ru-RU');
                        totalEmployees.textContent = parseInt(totalEmployeesCount).toLocaleString('ru-RU');
                        totalDebtors.textContent = parseInt(totalDebtorsCount).toLocaleString('ru-RU');
                        totalDebt.textContent = totalDebtCount.toLocaleString('ru-RU', {
                            style: 'currency',
                            currency: 'RUB',
                            minimumFractionDigits: 2,
                            maximumFractionDigits: 2,
                        });


                        // Создание строк таблицы
                        itemsWithRatio.forEach(item => {
                            const formattedDebtorsRatio = item.debtorsRatio.toFixed(2) + '%';
                            const formattedDebt = !isNaN(item.debt) ? item.debt.toLocaleString('ru-RU', {
                                style: 'currency',
                                currency: 'RUB',
                                minimumFractionDigits: 2,
                                maximumFractionDigits: 2,
                            }) : null;

                            if (formattedDebt === null) {
                                console.error('Не удалось преобразовать значение в число');
                            }
                            let rank, rankClass;
                            if (item.rank <= 3) {
                                rank = arabicToRoman(item.rank); // Используем функцию arabicToRoman для первых трех рангов
                                // Добавляем класс в зависимости от ранга
                                if (item.rank === 1) {
                                    rankClass = 'text-yellow-400 text-3xl';
                                } else if (item.rank === 2) {
                                    rankClass = 'text-gray-300 text-2xl';
                                } else if (item.rank === 3) {
                                    rankClass = 'text-orange-400 text-xl';
                                }
                            } else {
                                rank = item.rank; // Для остальных рангов выводим арабские числа
                            }
                            const formattedMoorgcnt = parseInt(item.moorgcnt).toLocaleString('ru-RU');
                            const formattedMoempcntall = parseInt(item.moempcntall).toLocaleString('ru-RU');
                            const formattedMoempdebtall = parseInt(item.moempdebtall).toLocaleString('ru-RU');


                            const tr = `
    <tr data-oktmo="${item.oktm}" class="cursor-pointer main-row" data-bs-toggle="tooltip" title="Нажмите один раз,чтобы открыть информацию по МО. 
Нажмите еще раз, чтобы закрыть.">
        <td class="bg-white border border-gray-200 p-2 font-semibold text-blue-600 dark:text-blue-500">${item.oktm}</td>
        <td class="bg-white border border-gray-200 p-2 font-semibold">${item.name}</td>
        <td class="bg-white border border-gray-200 p-2 text-right">${formattedMoorgcnt}</td>
        <td class="bg-white border border-gray-200 p-2 text-right">${formattedMoempcntall}</td>
        <td class="bg-white border border-gray-200 p-2 text-right">${formattedMoempdebtall}</td>
        <td class="bg-white border border-gray-200 p-2 text-right">${formattedDebtorsRatio}</td>
        <td class="bg-white border border-gray-200 p-2 text-right">${formattedDebt}</td>
        <td class="text-center bg-white border border-gray-200 p-2 ${rankClass}">${rank}</td>
    </tr>
    <tr class="detail-row hidden">
        <td colspan="8" class="bg-gray-100 border border-gray-200 p-2"></td>
    </tr>
    `;
                            $tbody.append(tr);
                        });
                    } else {
                        console.error("Error fetching data:", data.message);
                    }
                    modal.classList.toggle("hidden");
                    modal.classList.toggle("open");
                    modal.removeAttribute("aria-hidden");
                    modal.removeAttribute("data-modal-backdrop");
                    modal.removeAttribute("tabindex");
                    newDiv.remove();
                })
                .catch(error => {
                    console.error("Error fetching data:", error);
                });

            const apiRegionNameCode = `./mo_api/region_name.php?user=${userKey}&region=${region}`;

            fetch(apiRegionNameCode)
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        $('#regionText').text(data.data[0]["regionName"]);
                        $('#regionTextBo').text(data.data[0]["regionName"]);
                        $('#regionTextNotBo').text(data.data[0]["regionName"]);
                    }
                });

            let data = date.split('-');
            $('#dateText').text(`${data[2]}.${data[1]}.${data[0]}`);
            $('#dateTextBo').text(`${data[2]}.${data[1]}.${data[0]}`);
            $('#dateTextNotBo').text(`${data[2]}.${data[1]}.${data[0]}`);
        }



        $(document).ready(function() {
            $('#table tbody').on('click', 'tr.main-row', function() {
                const $detailRow = $(this).next('.detail-row');
                const oktmo = $(this).data('oktmo');

                // Если строка уже загружена, просто показать/скрыть её
                if ($detailRow.hasClass('loaded')) {
                    $detailRow.toggle();
                    return;
                }

                const ratingDate = date;
                const detailApiUrl = `./mo_api/oktmo_info.php?user=${userKey}&oktmo=${oktmo}&date=${ratingDate}`;

                fetch(detailApiUrl)
                    .then(response => response.json())
                    .then(data => {
                        if (data.success && data.data) {

                            // Список ИНН всех организация для загрузки информации по физикам в .xlsx файл
                            // let innList = Array();
                            // data.data.forEach(detail => {
                            //     innList.push(detail.inn)
                            // });
                            let detailTable = `
                                <div class="flex justify-end">
                                <button id="downloadAllOrgsMoButton" onclick="downloadAllOrgsMO('${oktmo}', '${userKey}')" class="py-3 px-4 inline-flex justify-end items-center gap-2 rounded-md border border-transparent font-semibold bg-blue-500 text-white hover:bg-blue-600 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition-all text-sm dark:focus:ring-offset-gray-800">Скачать статистику по выбранному МО</button>
                                    <button id="downloadStatMoButton" onclick="downloadDetailMO('${oktmo}', '${userKey}')" class="ml-2 py-3 px-4 inline-flex justify-end items-center gap-2 rounded-md border border-transparent font-semibold bg-blue-500 text-white hover:bg-blue-600 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition-all text-sm dark:focus:ring-offset-gray-800">Скачать детализацию по выбранному МО</button>                                </div>
                                <table class="bg-gray-100 border-collapse w-full mt-2">                                    
                                    <tr>
                                        <td class="bg-white text-center border border-gray-200 p-2">ИНН</td>
                                        <td class="bg-white text-center border border-gray-200 p-2">Наименование</td>
                                        <td class="bg-white text-center border border-gray-200 p-2">Общая сумма задолженности по сотрудникам</td>
                                        <td class="bg-white text-center border border-gray-200 p-2">Количество сотрудников</td>
                                        <td class="bg-white text-center border border-gray-200 p-2">Количество должников</td>
                                        <td class="bg-white text-center border border-gray-200 p-2">Доля должников к общему количеству сотрудников</td>
                                        <td class="bg-white text-center border border-gray-200 p-2">Сотрудники</td>
                                        <td class="bg-white text-center border border-gray-200 p-2  ">БО</td>
                                        <td class="bg-white text-center border border-gray-200 p-2">ФССП</td>
                                    </tr>
                                `;

                            data.data.forEach(detail => {
                                let nameCellStyle = '';
                                let isFsspCellStyle = ''; // Хранение стиля столбца наименование

                                //проверка столбца is_budget , для применения стиля
                                if (detail.is_budget === '<span class="text-orange-400">Да</span>') {
                                    nameCellStyle = 'text-orange-400';
                                }

                                if (detail.is_fssp === '<span class="text-blue-600">Да</span>') {
                                    nameCellStyle = 'text-blue-600';
                                }

                                const empsaldoall = parseFloat(detail.empsaldoall);
                                let formattedEmpsaldoall = "Ошибка в данных";
                                if (!isNaN(empsaldoall)) {
                                    formattedEmpsaldoall = empsaldoall.toLocaleString('ru-RU', {
                                        style: 'currency',
                                        currency: 'RUB',
                                        minimumFractionDigits: 2,
                                        maximumFractionDigits: 2,
                                    });
                                } else {
                                    console.error('Не удалось преобразовать значение в число');
                                }
                                const formattedEmpcntall = parseInt(detail.empcntall).toLocaleString('ru-RU');
                                const formattedEmpdebtall = parseInt(detail.empdebtall).toLocaleString('ru-RU');

                                const debtorsRatio = ((parseInt(detail.empdebtall) / parseInt(detail.empcntall)) * 100).toFixed(2) + '%';
                                detailTable += `
                        <tr>
                            <td class="bg-white border border-gray-200 p-2"><button class="text-left underline text-blue-600 dark:text-blue-500"  ondblclick="openInfoModal('${detail.inn}')"  data-bs-toggle="tooltip" title="Нажмите дважды для открытия информации.">${detail.inn}</button></td>

                            <td class="bg-white border border-gray-200 p-2 "><button class="text-left ${nameCellStyle} ${isFsspCellStyle}"  ondblclick="openInfoModal('${detail.inn}')" data-bs-toggle="tooltip" title="Нажмите дважды,чтобы открыть информацию.">${detail.name}</button></td>

                            <td class="bg-white border border-gray-200 p-2 text-right"><button class="text-left" ondblclick="openInfoModal('${detail.inn}')" data-bs-toggle="tooltip" title="Нажмите дважды,чтобы открыть информацию.">${formattedEmpsaldoall}</button></td>
                            <td class="bg-white border border-gray-200 p-2 text-right"><button class="text-left" ondblclick="openInfoModal('${detail.inn}')" data-bs-toggle="tooltip" title="Нажмите дважды,чтобы открыть информацию.">${formattedEmpcntall}</button></td>
                            <td class="bg-white border border-gray-200 p-2 text-right"><button class="text-left" ondblclick="openInfoModal('${detail.inn}')" data-bs-toggle="tooltip" title="Нажмите дважды,чтобы открыть информацию.">${formattedEmpdebtall}</button></td>
                            <td class="bg-white border border-gray-200 p-2 text-right"><button class="text-left" ondblclick="openInfoModal('${detail.inn}')" data-bs-toggle="tooltip" title="Нажмите дважды,чтобы открыть информацию.">${debtorsRatio}</button></td>
                            <td class="bg-white border border-gray-200 p-2 text-center"><button class="underline text-blue-600 dark:text-blue-500" onclick="moEmployeesDownload('${detail.inn}')" data-bs-togle="tooltip" title="Нажмите, чтобы скачать статистику по сотрудникам организации.">Скачать</button></td>
                            <td class = "bg-white border border-gray-200 p-2 text-center">${detail.is_budget}</td>
                            <td class = "bg-white border border-gray-200 p-2 text-center">${detail.is_fssp}</td>
                        </tr>
                    `;
                            });

                            detailTable += `</table>`;
                            $detailRow.find('td').html(detailTable);
                            $detailRow.addClass('loaded').toggle();
                        }
                    })
                    .catch(error => {
                        console.error("Error fetching detail data:", error);
                    });
            });
        });
        function moEmployeesDownload(inn) {
            if (inn) {
                const ratingDate = date;
                const url = `./mo_api/emp_download.php?inn=${inn}&user=${userKey}&date=${ratingDate}`;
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
                            //console.log(blob);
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

        // function downloadAllEmployeesMo(innList) {
        //     // Выгрузка всех физ.лиц по МО
        //     if (innList) {
        //         const url = `./mo_api/download_all_emps.php?inn=${innList}&user=${userKey}`;
        //         fetch(url)
        //             .then(response => {
        //                 const contentDisposition = response.headers.get('Content-Disposition');
        //                 let fileName = 'file.xlsx';
        //                 if (contentDisposition) {
        //                     const fileNameMatch = contentDisposition.match(/filename[^;=\n]*=((['"]).*?\2|[^;\n]*)/);
        //                     if (fileNameMatch && fileNameMatch[1]) {
        //                         fileName = decodeURIComponent(escape(fileNameMatch[1].replace(/['"]/g, '')));
        //                     }
        //                 }
        //                 response.blob().then(blob => {
        //                     //console.log(blob);
        //                     const url = URL.createObjectURL(blob);
        //                     const link = document.createElement('a');
        //                     link.href = url;
        //                     link.setAttribute('download', fileName);
        //                     link.style.display = 'none';
        //                     document.body.appendChild(link);
        //                     link.click();
        //                     document.body.removeChild(link);
        //                     URL.revokeObjectURL(url);
        //                 });
        //             })
        //             .catch(error => {
        //                 console.log('Error:', error);
        //             });
        //     }
        // }

        function downloadAllOrgsMO(oktmo, userKey) {
            const ratingDate = date;
            const url = `./mo_api/download_all_orgs.php?oktmo=${oktmo}&user=${userKey}&date=${ratingDate}`;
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
                        //console.log(blob);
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

        function downloadDetailMO(oktmo, userKey) {
            const ratingDate = date;
            const url = `./download_api/download_oktmo_employees.php?oktmo=${oktmo}&user=${userKey}&date=${ratingDate}`;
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
                        //console.log(blob);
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

        
    </script>
    <script src="./modules/downloadmo.js"></script>
    <script src="./modules/downloadmodetail.js"></script>
    <script src="./assets/js/preline.js"></script>
    <script src="./assets/js/darkmode.js"></script>
</body>

</html>