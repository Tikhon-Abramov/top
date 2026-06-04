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

<body style= "padding-bottom: 10px" class="">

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
                <h1 class="text-3xl font-bold tracking-tight text-gray-900 ml-36">Рейтинг МО</h1>
                <a href="#" id="download_excel" class="ml-4 text-white bg-blue-500 hover:bg-blue-600 rounded-md px-3 py-2 text-base font-medium">Скачать статистику</a>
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
            <div class="flex justify-between">
                <div>
                    <h2 class="text-lg font-semibold mb-2"><span id='regionText'></span></h2> 
                    <h3 class="text-lg font-semibold mb-2">Рейтинг муниципальных образований на <span id='dateText'></span></h3>
                </div>
                <div class="flex justify-between">
                    <div class="flex items-center">
                        <h2 class="text-lg font-semibold mb-2 rounded-lg border p-2 bg-gray-100"><span id='rateText'>0</span> место</h2>
                    </div>
                    <div class="p-4">
                        <h3 class="text-lg font-medium mb-2 text-gray-600">региона в рейтинге</h3>
                        <h3 class="text-lg font-medium mb-2 text-gray-600">по стране</h3>
                    </div>
                </div>
            </div>
            
            <div class="flex justify-between space-x-8 text-gray-800 font-bold">
                <div  class="text-center">
                    <p class="text-gray-600">Муниципальных образований</p>
                    <p id="totalMo">0</p>
                </div>
                <div  class="text-center">
                    <p class="text-gray-600">Кол-во НП</p>
                    <p id="totalOrgs">0</p>
                </div>
                <div  class="text-center">
                    <p class="text-gray-600">Отрицательное сальдо ЕНС</p>
                    <p id="totalDebt">0 ₽</p>
                </div>
                <div  class="text-center">
                    <p class="text-gray-600">Кол-во бюджетных организаций</p>
                    <p id="totalOrgsBo">0</p>
                </div>
                <div  class="text-center">
                    <p class="text-gray-600">Отрицательное сальдо ЕНС</p>
                    <p id="totalDebtBo">0 ₽</p>
                </div>
            </div>
        </div>

        <!-- <div class="mt-2 mb-4 flex justify-center">
            <fieldset class="summary-card p-4 mb-4 bg-white">
                <div class="text-lg font-semibold mb-2">Выбор рейтинга</div>                           
                    <div class="mt-2 mb-4 flex justify-center">
                        <div class=" grid grid-rows-3 justify-items-stert">
                            <div class="flex">
                                <div class="flex items-center p-2">
                                    <input
                                        type="radio"
                                        id="all"
                                        name="chooseOrgs"
                                        value="all"
                                        checked="true"
                                    />
                                </div>
                                <div class="flex items-center p-2">
                                    <label for="all">
                                        Показатели рейтинга
                                    </label>
                                </div>
                            </div>

                            <div class="flex">
                                <div class="flex items-center p-2">
                                    <input
                                        type="radio"
                                        id="rate_dolg"
                                        name="chooseOrgs"
                                        value="rate_dolg"
                                    />
                                </div>
                                <div class="flex items-center p-2">
                                    <label for="rate_dolg">
                                        Топ-5 (должников / должников БО / муниципальных образований по ⬆ месту в регионе / муниципальных образований по ⬇ месту в регионе / должников 2-го уровня)
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="relative">
                        <div class="flex justify-center">
                            <button class="bg-blue-500 hover:bg-blue-600 text-white font-bold py-2 px-4 mx-2 rounded-full focus:outline-none focus:ring focus:border-blue-300" id="find">Применить фильтр</button>
                            <button class="bg-gray-100 hover:bg-gray-200 text-gray-800 font-bold py-2 px-4 mx-2 rounded-full focus:outline-none focus:ring focus:border-blue-300" id="clear">Сброс фильтра</button>
                        </div>
                    </div>
                </div>
            </fieldset>
        </div> -->

        <div class="flex justify-center mx-auto mt-2 p-4 rounded-lg">
            <div id="top-all" class="inline-flex">
                <button id="top-region" class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold py-2 px-4 mx-2 rounded-l">Рейтинг по региону</button>
                <button id="top-oktmo" class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold py-2 px-4 mx-2 rounded-l">Рейтинг по ОКТМО</button>
            </div>

            <!-- <div id="top-rate" class="inline-flex hidden">
                <button id="top-dolg" class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold py-2 px-4 mx-2 rounded-l">Топ должников</button>
                <button id="top-org" class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold py-2 px-4 mx-2 rounded-l">Топ должников БО</button>
                <button id="top-max" class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold py-2 px-4 mx-2 rounded-l">Топ муниципальных образований по наивысшему месту в регионе</button>
                <button id="top-min" class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold py-2 px-4 mx-2 rounded-l">Топ муниципальных образований по наименьшему месту в регионе</button>
                <button id="top-2" class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold py-2 px-4 mx-2 rounded-l">Топ должников 2-го уровня</button>
            </div> -->
        </div>


    </div>
    <div style="display:flex; margin: 20px">
    <table id="table_all" class="border-collapse w-full rounded-lg hidden rounded-lg overflow-hidden">
                <caption style="background-color: #2563eb; color: white; padding: 5px" class="caption-top font-semibold">Рейтинг по ОКТМО</caption>
                <thead class="">
                    <tr class="sticky top-50 bg-white">
                        <th id="table_all_num" style="border-color: #adadad" class="border bg-blue-100 p-2 text-center text-gray-800" rowspan="2">№</th>
                        <th id="table_all_oktmo" style="border-color: #adadad" class="border bg-blue-100 p-2 text-center text-gray-800 " rowspan="2">ОКТМО</th>
                        <th id="table_all_name" style="border-color: #adadad" class="border bg-blue-100 p-2 text-center text-gray-800 " rowspan="2">Наименование МО</th>
                        <th id="table_all_1" style="border-color: #adadad" class="border bg-blue-100 p-2 text-center text-gray-800 " colspan="2">Соотношение долга к поступлениям (DTI)</th>
                        <th id="table_all_2" style="border-color: #adadad" class="border bg-blue-100 p-2 text-center text-gray-800 " colspan="2">Доля должников БО</th>
                        <th id="table_all_21" style="border-color: #adadad" class="border bg-blue-100 p-2 text-center text-gray-800 " colspan="2">Доля должников в общем количестве НП</th>
                        <th id="table_all_3" style="border-color: #adadad" class="border bg-blue-100 p-2 text-center text-gray-800 " colspan="2">Доля НП, имеющих переплату</th>
                        <th id="table_all_31" style="border-color: #adadad" class="border bg-blue-100 p-2 text-center text-gray-800 " colspan="2">Доля НП БО, имеющих переплату, в общем количестве НП БО</th>
                        <th id="table_all_4" style="border-color: #adadad" class="border bg-blue-100 p-2 text-center text-gray-800 " colspan="2">Динамика долга за 12 месяцев</th>
                        <th id="table_all_41" style="border-color: #adadad" class="border bg-blue-100 p-2 text-center text-gray-800 " colspan="2">Динамика долга БО за 12 месяцев</th>
                        <th id="table_all_5" style="border-color: #adadad" class="border bg-blue-100 p-2 text-center text-gray-800 " colspan="2">Доля должников к сотрудникам организаций с численностью >100</th>
                        <th id="table_all_51" style="border-color: #adadad" class="border bg-blue-100 p-2 text-center text-gray-800 " colspan="2">Доля должников к сотрудникам организаций БО с численностью >100</th>
                        <th id="table_all_6" style="border-color: #adadad" class="border bg-blue-100 p-2 text-center text-gray-800 " colspan="2">Доля комиссий</th>
                        <th id="table_all_rating" style="border-color: #adadad" class="border bg-blue-100 p-2 text-center text-gray-800 " rowspan="2">Рейтинг МО</th>
                    </tr>
                    <tr class="sticky top-50 bg-white">
                        <th id="table_all_1_place" style="border-color: #adadad" class="border bg-blue-100 p-2 text-center text-gray-800 text-sm">Значение</th>
                        <th id="table_all_1_indicator" style="border-color: #adadad" class="border bg-blue-100 p-2 text-center text-gray-800 text-sm">Место</th>
                        <th id="table_all_2_place" style="border-color: #adadad" class="border bg-blue-100 p-2 text-center text-gray-800 text-sm">Значение</th>
                        <th id="table_all_2_indicator" style="border-color: #adadad" class="border bg-blue-100 p-2 text-center text-gray-800 text-sm">Место</th>
                        <th id="table_all_21_place" style="border-color: #adadad" class="border bg-blue-100 p-2 text-center text-gray-800 text-sm">Значение</th>
                        <th id="table_all_21_indicator" style="border-color: #adadad" class="border bg-blue-100 p-2 text-center text-gray-800 text-sm">Место</th>
                        <th id="table_all_3_place" style="border-color: #adadad" class="border bg-blue-100 p-2 text-center text-gray-800 text-sm">Значение</th>
                        <th id="table_all_3_indicator" style="border-color: #adadad" class="border bg-blue-100 p-2 text-center text-gray-800 text-sm">Место</th>
                        <th id="table_all_31_place" style="border-color: #adadad" class="border bg-blue-100 p-2 text-center text-gray-800 text-sm">Значение</th>
                        <th id="table_all_31_indicator" style="border-color: #adadad" class="border bg-blue-100 p-2 text-center text-gray-800 text-sm">Место</th>
                        <th id="table_all_4_place" style="border-color: #adadad" class="border bg-blue-100 p-2 text-center text-gray-800 text-sm">Значение</th>
                        <th id="table_all_4_indicator" style="border-color: #adadad" class="border bg-blue-100 p-2 text-center text-gray-800 text-sm">Место</th>
                        <th id="table_all_41_place" style="border-color: #adadad" class="border bg-blue-100 p-2 text-center text-gray-800 text-sm">Значение</th>
                        <th id="table_all_41_indicator" style="border-color: #adadad" class="border bg-blue-100 p-2 text-center text-gray-800 text-sm">Место</th>
                        <th id="table_all_5_place" style="border-color: #adadad" class="border bg-blue-100 p-2 text-center text-gray-800 text-sm">Значение</th>
                        <th id="table_all_5_indicator" style="border-color: #adadad" class="border bg-blue-100 p-2 text-center text-gray-800 text-sm">Место</th>
                        <th id="table_all_51_place" style="border-color: #adadad" class="border bg-blue-100 p-2 text-center text-gray-800 text-sm">Значение</th>
                        <th id="table_all_51_indicator" style="border-color: #adadad" class="border bg-blue-100 p-2 text-center text-gray-800 text-sm">Место</th>
                        <th id="table_all_6_place" style="border-color: #adadad" class="border bg-blue-100 p-2 text-center text-gray-800 text-sm">Значение</th>
                        <th id="table_all_6_indicator" style="border-color: #adadad" class="border bg-blue-100 p-2 text-center text-gray-800 text-sm">Место</th>
                    </tr>
                </thead>
                <tbody>
                </tbody>
            </table>

        <div style="display: flex; flex-wrap:wrap;">
        <div style="display: flex; flex-wrap:nowrap;">
            <table id="table_region" class="border-collapse rounded-lg block overflow-hidden">
                <caption style="background-color: #2563eb" class="caption-top font-semibold text-white py-4 px-6">Рейтинг по региону</caption>
                <thead class="">
                    <tr class="sticky top-50 bg-white">
                        <th id="table_region_num" class="border bg-white p-2 text-center">№</th>
                        <th id="table_region_1" class="border bg-white p-2 text-center">Показатель</th>
                        <th id="table_region_2" class="border bg-white p-2 text-center">Место в рейтинге</th>
                        <th id="table_region_3" class="border bg-white p-2 text-center">Значение показателя</th>
                        <th id="table_region_4" class="border bg-white p-2 text-center">Среднее значение по РФ</th>
                        <th id="table_region_5" class="border bg-white p-2 text-center">Передовая практика</th>
                    </tr>
                </thead>
                <tbody>
                </tbody>
            </table>

            <div style="display:flex; flex-wrap: wrap; flex-direction: column; margin-left: 20px; margin-bottom: 20px">
            <table id="top_5_max" style="margin-bottom:20px" class="border-collapse border-none rounded-lg overflow-hidden">
                <caption class="caption-top font-semibold text-left bg-white px-6 py-1.5 pl-6"><span class='text-2xl uppercase'>Топ-5</span> муниципальных образований по наивысшему рейтингу</caption>
                <thead  style='background-color: #DBEAFE' class="">
                    <tr class="sticky top-50 ">
                        <th id="top_5_max_oktmo" class="  p-2 text-center text-gray-800 ">ОКТМО</th>
                        <th id="top_5_max_name" class="  p-2 text-center text-gray-800 ">Наименование МО</th>
                        <th id="top_5_max_rating" class="  p-2 text-center text-gray-800 ">Рейтинг</th>
                    </tr>
                </thead>
                <tbody>
                </tbody>
            </table>

            <table id="top_5_min" class="border-collapse border-none rounded-lg overflow-hidden">
                <caption class="caption-top font-semibold text-left bg-white px-6 py-1.5 pl-6"><span class='text-2xl uppercase'>Топ-5
                </span> муниципальных образований по наименьшему рейтингу</caption>
                <thead style='background-color: #DBEAFE' class="">
                    <tr class="sticky top-50">
                        <th id="top_5_min_oktmo" class=" p-2 text-center text-gray-800 ">ОКТМО</th>
                        <th id="top_5_min_name" class=" p-2 text-center text-gray-800 ">Наименование МО</th>
                        <th id="top_5_min_rating" class=" p-2 text-center text-gray-800 ">Рейтинг</th>
                    </tr>
                </thead>
                <tbody>
                </tbody>
            </table>
            </div>
            </div>

        <div style="display:flex; flex-direction:row;">

        <table id="table_bo_dolg" style="margin-right: 20px" class="border-collapse border-none rounded-lg overflow-hidden">
                <caption class="caption-top font-semibold text-base text-left bg-white px-6 py-1.5 pl-6"><span class='text-2xl uppercase'>Топ</span> должников</caption>
                <thead style='background-color: #DBEAFE' class="">
                    <tr class="sticky top-50 ">
                        <th id="table_bo_dolg_place" class=" p-2 text-center text-gray-800 ">Место</th>
                        <th id="table_bo_dolg_oktmo" class=" p-2 text-center text-gray-800 ">ОКТМО</th>
                        <th id="table_bo_dolg_name" class="  p-2 text-center text-gray-800 ">Наименование НП</th>
                        <th id="table_bo_dolg_sum" class=" p-2 text-center text-gray-800 ">Сумма долга, тыс.руб.</th>
                    </tr>
                </thead>
                <tbody>
                </tbody>
            </table>

            <table id="table_bo_org" style="margin-right: 20px" class="border-collapse border-none rounded-lg overflow-hidden">
                <caption class="caption-top font-semibold text-base text-left bg-white px-6 py-1.5 pl-6"><span class='text-2xl uppercase'>Топ</span> должников бюджетных организаций</caption>
                <thead style='background-color: #DBEAFE'>
                    <tr class="sticky top-50 ">
                        <th id="table_bo_org_place" class="p-2 text-center text-gray-800 ">Место</th>
                        <th id="table_bo_org_oktmo" class="p-2 text-center text-gray-800">ОКТМО</th>
                        <th id="table_bo_org_name" class="p-2 text-center text-gray-800 ">Наименование НП</th>
                        <th id="table_bo_org_sum" class=" p-2 text-center text-gray-800 ">Сумма долга, тыс.руб.</th>
                </thead>
                <tbody>
                </tbody>
            </table>

            <table id="top_2_dolg" class="border-collapse border-none rounded-lg overflow-hidden">
                <caption class="caption-top font-semibold text-left bg-white px-6 py-1.5 pl-6"><span class='text-2xl uppercase'>Топ</span> должников 2-го уровня</caption>
                <thead style='background-color: #DBEAFE' class="">
                    <tr class="sticky top-50 ">
                        <th id="top_2_dolg_place" class="  p-2 text-center text-gray-800 ">Место</th>
                        <th id="top_2_dolg_oktmo" class="  p-2 text-center text-gray-800 ">ОКТМО</th>
                        <th id="top_2_dolg_name" class="  p-2 text-center text-gray-800 ">Наименование НП</th>
                        <th id="top_2_dolg_name" class="  p-2 text-center text-gray-800 ">Доля должников</th>
                        <th id="top_2_dolg_sum" class="  p-2 text-center text-gray-800 ">Сумма долга, тыс.руб.</th>
                    </tr>
                </thead>
                <tbody>
                </tbody>
            </table>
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

        function showTable(table) {
            table.classList.remove("hidden");
            table.classList.add("block");
        }

        function hideTable(table) {
            table.classList.remove("block");
            table.classList.add("hidden");
        }

        function showButtons(buttons) {
            buttons.classList.remove("hidden");
            buttons.classList.add("block");
        }

        function hideButtons(buttons) {
            buttons.classList.remove("block");
            buttons.classList.add("hidden");
        }

        const table_all = document.getElementById('table_all');
        const table_region = document.getElementById('table_region');
        const table_bo_dolg = document.getElementById('table_bo_dolg');
        const table_bo_org = document.getElementById('table_bo_org');
        const top_5_max = document.getElementById('top_5_max');
        const top_5_min = document.getElementById('top_5_min');
        const top_2_table = document.getElementById('top_2_dolg');

        const buttons_all = document.getElementById('top-all');
        const buttons_rate = document.getElementById('top-rate');

        let top_dolg  = document.getElementById('top-dolg');
        let top_org = document.getElementById('top-org');

        let top_max = document.getElementById('top-max');
        let top_min = document.getElementById('top-min');

        let top_2 = document.getElementById('top-2');

        let top_region = document.getElementById('top-region');

        let top_oktmo = document.getElementById('top-oktmo');

        top_region.addEventListener('click', () => {
            hideTable(table_all);

            showTable(top_5_min);
            showTable(table_bo_org);
            showTable(top_5_max);
            showTable(top_2_table);
            showTable(table_bo_dolg);

            showTable(table_region);
        });

        top_oktmo.addEventListener('click', () => {
            hideTable(top_5_min);
            hideTable(table_bo_org);
            hideTable(table_region);
            hideTable(top_5_max);
            hideTable(top_2_table);
            hideTable(table_bo_dolg);

            showTable(table_all);
        });

        // top_dolg.addEventListener('click', () => {
        //     hideTable(top_5_min);
        //     hideTable(table_bo_org);
        //     hideTable(table_all);
        //     hideTable(table_region);
        //     hideTable(top_5_max);
        //     hideTable(top_2_table);

        //     showTable(table_bo_dolg);
        // });

        // top_org.addEventListener('click', () => {
        //     hideTable(table_bo_dolg);
        //     hideTable(top_5_min);
        //     hideTable(table_all);
        //     hideTable(table_region);
        //     hideTable(top_5_max);
        //     hideTable(top_2_table);

        //     showTable(table_bo_org);
        // });

        // top_max.addEventListener('click', () => {
        //     hideTable(table_bo_dolg);
        //     hideTable(table_bo_org);
        //     hideTable(table_region);
        //     hideTable(table_all);
        //     hideTable(top_5_min);
        //     hideTable(top_2_table);

        //     showTable(top_5_max);
        // });

        // top_min.addEventListener('click', () => {
        //     hideTable(table_bo_dolg);
        //     hideTable(table_bo_org);
        //     hideTable(table_region);
        //     hideTable(table_all);
        //     hideTable(top_5_max);
        //     hideTable(top_2_table);

        //     showTable(top_5_min);
        // });

        // top_2.addEventListener('click', () => {
        //     hideTable(table_bo_dolg);
        //     hideTable(table_bo_org);
        //     hideTable(table_region);
        //     hideTable(table_all);
        //     hideTable(top_5_max);
        //     hideTable(top_5_min);

        //     showTable(top_2_table);
        // });


        var userKey = '<?= $_SESSION['top-debts']['key'] ?>'

        const datesSelect = document.getElementById('date_select');

        let date;

        fetch(`./rating_api/get_dates.php?user=${userKey}`)
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    datesSelect.style.display = "inline-block";
                    console.log(data.data)
                    data.data.forEach(item => {
                        const option = document.createElement('option');
                        option.value = item.date;
                        let data = item.date.split('-');
                        option.text = `${data[2]}.${data[1]}.${data[0]}`;
                        if (item.is_max == "1") {
                            option.classList.add("font-bold");
                            option.setAttribute("selected", "")
                            date = item.date;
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
        }

        fetch(`./rating_api/get_regions.php?user=${userKey}`)
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    regionsSelect.style.display = "inline-block";
                    const table = document.getElementById('table_all');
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

        // const findButton = document.querySelector("#find");
        // findButton.addEventListener('click', () => {
        //     let region = document.getElementById('regions_select').value;
        //     let reg = region;


        //     if (region == undefined || region == "Выбор региона") {
        //         reg = null;
        //     }

        //     const ratingDate = date;
        //     let checked = document.querySelector('input[name="chooseOrgs"]:checked');
        //     if (checked != null) {
        //         filterStat = checked.value;
        //     }

        //     let allStat = document.getElementById('allStat');
        //     // let boStat = document.getElementById('boStat');
        //     // let notBoStat = document.getElementById('notBoStat');

        //     // const detailApiUrl = `./mo_api/filter.php?user=${userKey}&region=${reg}&filter=${filterStat}&date=${ratingDate}&id=${lastId}`;

        //     if (filterStat == "all") {
        //         hideTable(table_region);
        //         hideTable(table_bo_dolg);
        //         hideTable(table_bo_org);
        //         hideTable(top_5_max);
        //         hideTable(top_5_min);
        //         hideTable(top_2_table);
                
        //         showButtons(buttons_all);
        //         hideButtons(buttons_rate);

        //         showTable(table_all);
        //     } else {
        //         hideTable(table_all);
        //         hideTable(table_region);
        //         hideTable(table_bo_org);
        //         hideTable(top_5_max);
        //         hideTable(top_5_min);
        //         hideTable(top_2_table);

        //         showButtons(buttons_rate);
        //         hideButtons(buttons_all);

        //         showTable(table_bo_dolg);

        //     }

            // fetch(detailApiUrl)
            //     .then(response => response.json())
            //     .then(data => {
            //         if (data.success && data.data) {
            //             lastId = data.data[data.data.length - 1].id;
            //             fillFilterTable(data);
            //             const moreButton = document.querySelector("#moreFilter");

            //             if (filterStat == "bo") {
            //                 if (tableFilter.rows.length - 1 < totalOrgsBoCount) {
            //                     moreButton.classList.remove("hidden");
            //                     moreButton.classList.add("block");
            //                 }
            //             } else if (filterStat == "not-bo") {
            //                 if (tableFilter.rows.length - 1 < totalOrgsNotBoCount) {
            //                     moreButton.classList.remove("hidden");
            //                 moreButton.classList.add("block");
            //                 }
                            
            //             } else {
            //                 if (tableFilter.rows.length - 1 < totalOrgsAllCount) {
            //                     moreButton.classList.remove("hidden");
            //                     moreButton.classList.add("block");
            //                 }
            //             }
            //         }
            //     });
        // })

        // const clearButton = document.querySelector("#clear");
        // clearButton.addEventListener('click', () => {
        //     let checked = document.querySelector('input[name="chooseOrgs"]:checked');

        //     const table_all = document.getElementById('table_all');
        //     const table_bo_dolg = document.getElementById('table_bo_dolg')
        //     const table_bo_org = document.getElementById('table_bo_org')
        //     const top_5_max = document.getElementById('top_5_max')
        //     const top_5_min = document.getElementById('top_5_min')

        //     const buttons_all = document.getElementById('top-all')
        //     const buttons_rate = document.getElementById('top-rate')
        //     if (checked != null) {
        //         checked.checked = false;
        //         hideTable(table_bo_dolg);
        //         hideTable(table_bo_org);
        //         hideTable(top_5_max);
        //         hideTable(top_5_min);
                                
        //         showButtons(buttons_all);
        //         hideButtons(buttons_rate);

        //         showTable(table_all);
        //     }
        // })

        function loadData(userKey, region) {
            const ratingDate = date;
            let reg = region;
            if (region == "Выбор региона" || region == undefined) {
                reg = null;
            }

            const chat = document.getElementById('chat-messages-form');
            chat.setAttribute("style", "margin-top: 24rem");

            const body = document.getElementsByTagName('body')[0];

            const apiRegionNameCode = `./rating_api/region_name.php?user=${userKey}&region=${region}`;
            const apiRegionPlace = `./rating_api/region_place.php?user=${userKey}&region=${region}&date=${date}`;
            const apiGetStat = `./rating_api/get_stat.php?user=${userKey}&region=${region}&date=${date}`;

            const apiGetAllDetail = `./rating_api/get_all_detail.php?user=${userKey}&region=${region}&date=${date}`;
            const apiGetRegionDetail = `./rating_api/get_region_detail.php?user=${userKey}&region=${region}&date=${date}`;

            const apiGetTopDebt = `./rating_api/top_debt.php?user=${userKey}&region=${region}&date=${date}`;
            const apiGetTopDebtBo = `./rating_api/top_debt_bo.php?user=${userKey}&region=${region}&date=${date}`;
            const apiGetTop5Min = `./rating_api/top_5_min.php?user=${userKey}&region=${region}&date=${date}`;
            const apiGetTop5Max = `./rating_api/top_5_max.php?user=${userKey}&region=${region}&date=${date}`;
            const apiGetTopDebt2 = `./rating_api/top_debt_2.php?user=${userKey}&region=${region}&date=${date}`;

            let data = date.split('-');
            $('#dateText').text(`${data[2]}.${data[1]}.${data[0]}`);

            fetch(apiGetStat)
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        console.log(data.data)
                        $('#totalMo').text(data.data[0]["mocnt"]);
                        $('#totalOrgs').text(data.data[0]["orgscnt"]);
                        $('#totalDebt').text(parseFloat(data.data[0]["debtsum"]).toLocaleString('ru-RU', {
                                        style: 'currency',
                                        currency: 'RUB',
                                        minimumFractionDigits: 2,
                                        maximumFractionDigits: 2,
                                    }));
                        $('#totalOrgsBo').text(data.data[0]["bocnt"]);
                        $('#totalDebtBo').text(parseFloat(data.data[0]["bosum"]).toLocaleString('ru-RU', {
                                        style: 'currency',
                                        currency: 'RUB',
                                        minimumFractionDigits: 2,
                                        maximumFractionDigits: 2,
                                    }));
                    }
                });

            fetch(apiRegionNameCode)
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        $('#regionText').text(data.data[0]["regionName"]);
                        $('#regionTextBo').text(data.data[0]["regionName"]);
                        $('#regionTextNotBo').text(data.data[0]["regionName"]);
                    }
                });

            fetch(apiRegionPlace)
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        $('#rateText').text(data.data[0]["place"]);
                    }
                });

            fetch(apiGetAllDetail)
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        let index = 1;
                        const tableAll = document.getElementById('table_all');

                        for (let i = tableAll.rows.length - 1; i > 1; i--) {
                            tableAll.deleteRow(i);
                        }

                        console.log(data.data)


                        data.data.forEach((item) => {
                            const $tbody = $('#table_all tbody');

                            let rank, rankClass;
                            rank = item.total_place;

                            const tr = `
                                <tr>
                                    <td  style="border-color: #adadad"class="bg-blue-100 border p-2 font-semibold">${index}</td>
                                    <td  style="border-color: #adadad"class="bg-blue-100 border p-2 font-semibold text-blue-600 dark:text-blue-500">${item.oktmo}</td>
                                    <td  style="border-color: #adadad"class="bg-blue-100 border p-2 font-semibold">${item.name}</td>
                                    <td  class="bg-white border border-gray-200 p-2 text-right">${parseFloat(item.dti_value).toLocaleString('ru-RU', {
                                        minimumFractionDigits: 2,
                                        maximumFractionDigits: 2,
                                    })} </td>
                                    <td class="bg-white border border-gray-200 p-2 text-right">${item.dti_place}</td>
                                    <td class="bg-white border border-gray-200 p-2 text-right">${parseFloat(item.debtors_ratio_value).toLocaleString('ru-RU', {
                                        minimumFractionDigits: 2,
                                        maximumFractionDigits: 2,
                                    })}</td>
                                    <td class="bg-white border border-gray-200 p-2 text-right">${item.debtors_ratio_place}</td>
                                    <td class="bg-white border border-gray-200 p-2 text-right">${parseFloat(item.budj_ratio_value).toLocaleString('ru-RU', {
                                        minimumFractionDigits: 2,
                                        maximumFractionDigits: 2,
                                    })}</td>
                                    <td class="bg-white border border-gray-200 p-2 text-right">${item.budj_ratio_place}</td>
                                    <td class="bg-white border border-gray-200 p-2 text-right">${parseFloat(item.overpaid_ratio_value).toLocaleString('ru-RU', {
                                        minimumFractionDigits: 2,
                                        maximumFractionDigits: 2,
                                    })}</td>
                                    <td class="bg-white border border-gray-200 p-2 text-right">${item.overpaid_ratio_place}</td>
                                    <td class="bg-white border border-gray-200 p-2 text-right">${parseFloat(item.overpaid_budj_ratio_value).toLocaleString('ru-RU', {
                                        minimumFractionDigits: 2,
                                        maximumFractionDigits: 2,
                                    })}</td>
                                    <td class="bg-white border border-gray-200 p-2 text-right">${item.overpaid_budj_ratio_place}</td>
                                    <td class="bg-white border border-gray-200 p-2 text-right">${parseFloat(item.dynamics_value).toLocaleString('ru-RU', {
                                        minimumFractionDigits: 2,
                                        maximumFractionDigits: 2,
                                    })}</td>
                                    <td class="bg-white border border-gray-200 p-2 text-right">${item.dynamics_place}</td>
                                    <td class="bg-white border border-gray-200 p-2 text-right">${parseFloat(item.budj_dynamics_value).toLocaleString('ru-RU', {
                                        minimumFractionDigits: 2,
                                        maximumFractionDigits: 2,
                                    })}</td>
                                    <td class="bg-white border border-gray-200 p-2 text-right">${item.budj_dynamics_place}</td>
                                    <td class="bg-white border border-gray-200 p-2 text-right">${parseFloat(item.debtors_ratio_100_value).toLocaleString('ru-RU', {
                                        minimumFractionDigits: 2,
                                        maximumFractionDigits: 2,
                                    })}</td>
                                    <td class="bg-white border border-gray-200 p-2 text-right">${item.debtors_ratio_100_place}</td>
                                    <td class="bg-white border border-gray-200 p-2 text-right">${parseFloat(item.budj_ratio_100_value).toLocaleString('ru-RU', {
                                        minimumFractionDigits: 2,
                                        maximumFractionDigits: 2,
                                    })}</td>
                                    <td class="bg-white border border-gray-200 p-2 text-right">${item.budj_ratio_100_place}</td>
                                    <td class="bg-white border border-gray-200 p-2 text-right">${parseFloat(item.comissions_value).toLocaleString('ru-RU', {
                                        minimumFractionDigits: 2,
                                        maximumFractionDigits: 2,
                                    })}</td>
                                    <td class="bg-white border border-gray-200 p-2 text-right">${item.comissions_place}</td>
                                    <td class="text-center bg-white border border-gray-200 p-2 ${rankClass}">${rank}</td>

                                </tr>
                                `;
                                $tbody.append(tr);
                                index += 1;
                        })
                    }
                });

            fetch(apiGetRegionDetail)
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    let index = 1;
                    const tableRegion = document.getElementById('table_region');

                    for (let i = tableRegion.rows.length - 1; i > 0; i--) {
                        tableRegion.deleteRow(i);
                    }

                    const $tbody = $('#table_region tbody');
                    let tr = `
                            <tr>
                                <td class="bg-gray-50 border border-gray-200 text-blue-600 p-2 font-semibold" colspan="6">Общий рейтинг</td>
                            </tr>
                            `;
                            $tbody.append(tr);

                    data.data.forEach((item) => {
                        if (index == 6) {
                            let tr = `
                                <tr>
                                    <td class="bg-gray-50 border border-gray-200 text-blue-600 p-2 font-semibold" colspan="6">Рейтинг бюджетных учреждений</td>
                                </tr>
                            `;
                            $tbody.append(tr);
                            tr = `
                                <tr>
                                    <td class="bg-white border border-gray-200 p-2 font-base">${item.indicator_id}</td>
                                    <td class="bg-white border border-gray-200 p-2 font-base dark:text-blue-500 text-wrap">${item.name}</td>
                                    <td class="bg-white border border-gray-200 p-2 font-base">${item.place}</td>
                                    <td class="bg-white border border-gray-200 p-2 text-right">${parseFloat(item.value).toLocaleString('ru-RU', {
                                        minimumFractionDigits: 2,
                                        maximumFractionDigits: 2,
                                    })}</td>
                                    <td class="bg-white border border-gray-200 p-2 text-right">${parseFloat(item.avr_value).toLocaleString('ru-RU', {
                                        minimumFractionDigits: 2,
                                        maximumFractionDigits: 2,
                                    })}</td>
                                    <td class="bg-white border border-gray-200 p-2 text-right">${parseFloat(item.top_practice).toLocaleString('ru-RU', {
                                        minimumFractionDigits: 2,
                                        maximumFractionDigits: 2,
                                    })}</td>
                                </tr>
                            `;
                            $tbody.append(tr);
                            index += 1;
                        } else if (index == 10) {
                            let tr = `
                                <tr>
                                    <td class="bg-gray-50 border border-gray-200 text-blue-600 p-2 font-semibold" colspan="6">Рейтинг вовлечённости</td>
                                </tr>
                            `;
                            $tbody.append(tr);
                            tr = `
                                <tr>
                                    <td class="bg-white border border-gray-200 p-2 font-base">${item.indicator_id}</td>
                                    <td class="bg-white border border-gray-200 p-2 font-base dark:text-blue-500 text-wrap">${item.name}</td>
                                    <td class="bg-white border border-gray-200 p-2 font-base">${item.place}</td>
                                    <td class="bg-white border border-gray-200 p-2 text-right">${item.value}</td>
                                    <td class="bg-white border border-gray-200 p-2 text-right">${item.avr_value}</td>
                                    <td class="bg-white border border-gray-200 p-2 text-right">${item.top_practice}</td>
                                </tr>
                            `;
                            $tbody.append(tr);
                            index += 1;
                        } else {
                            tr = `
                                <tr>
                                    <td class="bg-white border border-gray-200 p-2 font-base">${item.indicator_id}</td>
                                    <td class="bg-white border border-gray-200 p-2 font-base dark:text-blue-500 text-wrap">${item.name}</td>
                                    <td class="bg-white border border-gray-200 p-2 font-base">${item.place}</td>
                                    <td class="bg-white border border-gray-200 p-2 text-right">${item.value}</td>
                                    <td class="bg-white border border-gray-200 p-2 text-right">${item.avr_value}</td>
                                    <td class="bg-white border border-gray-200 p-2 text-right">${item.top_practice}</td>
                                </tr>
                            `;
                            $tbody.append(tr);
                            index += 1;
                        }   
                    })
                }
            });

            fetch(apiGetTopDebt)
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        const tableDebt = document.getElementById('table_bo_dolg');

                        for (let i = tableDebt.rows.length - 1; i > 0; i--) {
                            tableDebt.deleteRow(i);
                        }

                        data.data.forEach((item) => {
                            const $tbody = $('#table_bo_dolg tbody');
                            //Было в td. // border border-gray-200
                            const tr = `
                                <tr>
                                    <td style="background-color:white; font-size:14px; padding-left:20px">${item.num}</td>
                                    <td style="background-color:white; font-size:14px">${item.oktmo}</td>
                                    <td style="background-color:white; font-size:14px">${item.name}</td>
                                    <td style="background-color:white; font-size:14px; padding-left:20px">${(parseFloat(item.debt_sum) / 1000).toLocaleString('ru-RU', {
                                        minimumFractionDigits: 2,
                                        maximumFractionDigits: 2,
                                    })}</td>
                                </tr>
                                `;
                            $tbody.append(tr);
                        })
                    }
                });

            fetch(apiGetTopDebtBo)
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    const tableDebtOrg = document.getElementById('table_bo_org');

                    for (let i = tableDebtOrg.rows.length - 1; i > 0; i--) {
                        tableDebtOrg.deleteRow(i);
                    }

                    data.data.forEach((item) => {
                        const $tbody = $('#table_bo_org tbody');
                        //Было в td. // border border-gray-200
                        const tr = `
                            <tr>
                                <td style="background-color:white; font-size:14px; padding-left:20px">${item.num}</td>
                                <td style="background-color:white; font-size:14px">${item.oktmo}</td>
                                <td style="background-color:white; font-size:14px">${item.name}</td>
                                <td style="background-color:white; font-size:14px; padding-left:20px">${(parseFloat(item.debt_sum) / 1000 ).toLocaleString('ru-RU', {
                                        minimumFractionDigits: 2,
                                        maximumFractionDigits: 2,
                                    })}</td>
                            </tr>
                            `;
                        $tbody.append(tr);
                    })
                }
            });

            fetch(apiGetTop5Min)
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        const tableTop5Min = document.getElementById('top_5_min');

                        for (let i = tableTop5Min.rows.length - 1; i > 0; i--) {
                            tableTop5Min.deleteRow(i);
                        }

                        data.data.forEach((item) => {
                            const $tbody = $('#top_5_min tbody');

                            let rank, rankClass;
                            rank = item.total_place;

                            //Было в td. // border border-gray-200

                            const tr = `
                                <tr>
                                    <td class="bg-white  p-2 font-semibold">${item.oktmo}</td>
                                    <td class="bg-white  p-2 font-semibold">${item.name}</td>
                                    <td class="bg-white  p-2 text-right ${rankClass}">${rank}</td>
                                </tr>
                                `;
                            $tbody.append(tr);
                        })
                    }
            });

            fetch(apiGetTop5Max)
                .then(response => response.json())
                .then(data => {
                    if (data.success) {

                        const tableTop5Max = document.getElementById('top_5_max');

                        for (let i = tableTop5Max.rows.length - 1; i > 0; i--) {
                            tableTop5Max.deleteRow(i);
                        }

                        data.data.forEach((item) => {
                            const $tbody = $('#top_5_max tbody');

                            let rank, rankClass;
                            rank = item.total_place; 

                            //Было в td. // border border-gray-200
                            const tr = `
                                <tr>
                                    <td class="bg-white p-2 font-semibold">${item.oktmo}</td>
                                    <td class="bg-white p-2 font-semibold">${item.name}</td>
                                    <td class="bg-white p-2 text-right ${rankClass}">${rank}</td>
                                </tr>
                                `;
                            $tbody.append(tr);
                        })
                    }
            });

            fetch(apiGetTopDebt2)
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        const tableDebt2 = document.getElementById('top_2_dolg');

                        for (let i = tableDebt2.rows.length - 1; i > 0; i--) {
                            tableDebt2.deleteRow(i);
                        }

                        data.data.sort((a, b) => b.ratio - a.ratio);

                        data.data.forEach((item, index) => item.rank = index + 1);


                        data.data.forEach((item) => {
                            const $tbody = $('#top_2_dolg tbody');


                            let rank, rankClass;
                            rank = item.rank;
                            const tr = `
                                <tr>
                                    <td style="background-color:white; font-size:14px; padding-left:20px" class=" ${rankClass}">${rank}</td>
                                    <td style="background-color:white; font-size:14px; padding-left:20px">${item.oktmo}</td>
                                    <td style="background-color:white; font-size:14px; padding-left:20px">${item.name}</td>
                                    <td style="background-color:white; font-size:14px; padding-left:20px">${parseFloat(item.ratio).toFixed(2)}%</td>
                                    <td style="background-color:white; font-size:14px; padding-left:20px">${(parseFloat(item.sum_debt_emp) / 1000).toLocaleString('ru-RU', {
                                        minimumFractionDigits: 2,
                                        maximumFractionDigits: 2,
                                    })}</td>
                                </tr>
                                `;
                            $tbody.append(tr);
                        })
                    }
            });
        }
    </script>
    <script src="./modules/downloadrating.js"></script>
    <script src="./assets/js/preline.js"></script>
    <script src="./assets/js/darkmode.js"></script>
</body>

</html>