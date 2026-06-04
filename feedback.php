<?php
session_start();
require_once('config.php');
require_once('k.phar');
ini_set('display_errors', 1);
error_reporting(E_ALL & ~E_DEPRECATED);
if (is_empty($_SESSION['top-debts'])) {
    header("Location: ./login.php");
    exit;
} else {
    $session = $_SESSION['top-debts'];
}
?>
<!DOCTYPE html>
<html lang="en" class="h-full bg-gray-100">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Обратная связь - Сервис "Комиссии"</title>
    <link rel="apple-touch-icon" sizes="180x180" href="/apple-touch-icon.png">
    <link rel="icon" type="image/png" sizes="32x32" href="/favicon-32x32.png">
    <link rel="icon" type="image/png" sizes="16x16" href="/favicon-16x16.png">
    <link rel="manifest" href="/site.webmanifest">
    <link rel="mask-icon" href="/safari-pinned-tab.svg" color="#5bbad5">
    <meta name="msapplication-TileColor" content="#da532c">
    <meta name="theme-color" content="#ffffff">
    <link href="./assets/css/compiled.css?v=2" rel="stylesheet">

</head>

<body class="">
    <nav class="bg-gray-800 sticky top-0 inset-x-0 z-10 ">
        <div class="mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex h-16 items-center justify-between">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <img class="h-12 w-12" src="logo.svg" alt="Сервис Комиссии">
                    </div>
                    <div class="hidden md:block">
                        <div class="ml-10 flex items-baseline space-x-4">
                            <a href="./index.php" class="text-gray-300 hover:bg-gray-700 hover:text-white rounded-md px-3 py-2 text-sm font-medium">Комиссии</a>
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
                            <a href="./feedback.php" class="bg-gray-900 text-white rounded-md px-3 py-2 text-sm font-medium">Обратная связь</a>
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
                            <a href=" ./documents.php" class="text-gray-300 hover:bg-gray-700 hover:text-white rounded-md px-3 py-2 text-sm font-medium">Документы</a>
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

                                    <div class="hs-dropdown-menu transition-[opacity,margin] duration-[0.1ms] sm:duration-[150ms] hs-dropdown-open:opacity-100 opacity-0 sm:w-48 hidden z-10 bg-white sm:shadow-md rounded-lg p-2  sm:border   before:absolute top-full sm:border before:-top-5 before:left-0 before:w-full before:h-5">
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

                                            <div class="hs-dropdown-menu transition-[opacity,margin] duration-[0.1ms] sm:duration-[150ms] hs-dropdown-open:opacity-100 opacity-0 sm:w-48 hidden z-10 sm:mt-2 bg-white sm:shadow-md rounded-lg p-2  sm:border   before:absolute sm:border before:-right-5 before:top-0 before:h-full before:w-5 top-0 right-full !mx-[10px]">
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
                            <a class="ml-2 text-gray-300 hover:text-white rounded-md px-3 py-2 text-sm font-medium" href="logout.php">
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
                <h1 class="text-3xl font-bold tracking-tight text-gray-900 ml-36">Обратная связь</h1>
                <div class="flex items-center space-x-4">
                    <select id="status-filter" class="ml-4 border-gray-200 rounded-full text-sm focus:border-blue-500 focus:ring-blue-500" onchange="filterTickets()">
                        <option value="">Все</option>
                        <option value="new">Новые</option>
                        <option value="closed">Закрытые</option>
                        <option value="solved">Решенные</option>
                        <option value="wip">В работе</option>
                    </select>
                </div>
                <?php if ($_SESSION['top-debts']['isAdmin'] == 0) {
                    echo '<button id="createTicketBtn" class="ml-4 bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline" type="button"  data-hs-overlay="#datamodal">Создать новое обращение</button>                        ';
                } ?>
            </div>
            <div class="flex items-center">
                <h2 class="font-bold tracking-tight text-gray-900 ml-4">Новые: </h2>
                <p id="newCnt"></p>
                <h2 class="font-bold tracking-tight text-gray-900 ml-4">Закрытые: </h2>
                <p id="closedCnt"></p>
                <h2 class="font-bold tracking-tight text-gray-900 ml-4">Решенные: </h2>
                <p id="solvedCnt"></p>
                <h2 class="font-bold tracking-tight text-gray-900 ml-4">В работе: </h2>
                <p id="wipCnt"></p>
            </div>
            <h1 class="text-sm font-semibold tracking-tight text-gray-900 text-left">Отдел сопровождения и развития внешних сервисов и <br>внедрения технологических процессов МИ ФНС России по управлению долгом</h1>
        </div>
    </header>

    <div class="flex justify-center mt-2 px-4">
        <!-- Список тикетов -->
        <div class="w-1/4 overflow-y-auto" style="max-height: 100vh;">
            <div class="p-4">
                <h2 class="text-2xl text-gray-700  font-bold">Список обращений</h2>
                <div class="flex items-center justify-between mb-6">
                </div>
                <ul id="tickets-list" class="space-y-4"></ul>
            </div>
        </div>
        <!-- Чат -->
        <div class="w-1/2 overflow-hidden " style="max-height: 100vh;">
            <div class="p-4">
                <h2 class="text-2xl text-gray-700  font-bold mb-2">Обращение <span id="ticket-id" class="mr-4"></span><span id="ticket-status"></span></h2>
                <div id="chat-messages" class="overflow-y-auto p-2 rounded" style="max-height: calc(100vh - 10rem - 250px);">
                    <div id="message-list" class="mb-4"></div>
                </div>
                <div id="ticket-closed-message" class="mt-4 bg-red-200 p-3 rounded text-red-700" style="display: none;"> </div>
                <form id="message-form" class="mt-4" onsubmit="event.preventDefault(); sendMessage();" style="display: none;">
                    <textarea class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" id="message" placeholder="Введите сообщение..." rows="3" required ></textarea>
                    <div class="flex mt-4 space-x-4 items-center">
                        <?php if ($_SESSION['top-debts']['isAdmin'] == 1) : ?>
                            <div class="flex space-x-4">
                                <div class="flex flex-col">
                                    <h3 class="font-semibold text-sm">Изменить статус:</h3>
                                    <div class="flex space-x-4">
                                        <button type="button" id="close-ticket-button" onclick="closeTicket();" class="hidden bg-red-500 hover:bg-red-700 text-sm text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline">Закрыть</button>
                                        <button type="button" id="solve-ticket-button" onclick="solveTicket();" class="hidden bg-green-500 hover:bg-green-700 text-white text-sm font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline">Решено</button>
                                        <button type="button" id="wip-ticket-button" onclick="wipTicket();" class="hidden bg-blue-500 hover:bg-blue-700 text-white text-sm font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline">В работе</button>
                                    </div>
                                </div>
                                <div class="flex flex-col">
                                    <h3 class="font-semibold text-base">Быстрые ответы:</h3>
                                    <div class="flex space-x-4">
                                        <button type="button" class="text-xs border border-blue-500 text-blue-500 hover:bg-blue-500 hover:text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline" onclick="sendQuickReply(1)">Добрый день!</button>
                                        <button type="button" class="text-xs border border-blue-500 text-blue-500 hover:bg-blue-500 hover:text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline" onclick="sendQuickReply(2)">Рассмотрим предложение</button>
                                    </div>
                                </div>
                            </div>
                        <?php endif; ?>

                        <div class="ml-auto flex items-center">
                            <button id="submitButton" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline" type="submit">Отправить</button>
                            <span class="text-xs text-gray-700  ml-2">или нажмите Shift+Enter</span>
                        </div>

                    </div>
                </form>
            </div>
        </div>



    <div id="datamodal" class="hidden w-full h-full fixed top-0 left-0 z-[60] overflow-x-hidden overflow-y-auto">
        <input type="hidden" id="user" value='<?= $_SESSION['top-debts']['key'] ?>'>
        <div class="hs-overlay-open:mt-7 hs-overlay-open:opacity-100 hs-overlay-open:duration-500 mt-0 opacity-0 ease-out transition-all lg:max-w-4xl lg:w-full m-3 lg:mx-auto">
            <div class="flex flex-col bg-white border shadow-sm rounded-xl  ">
                <div class="flex justify-between items-center py-3 px-4 border-b ">
                    <h3 class="font-bold text-gray-800 ">Создание обращения</h3>
                    <button type="button" class="hs-dropdown-toggle inline-flex flex-shrink-0 justify-center items-center h-8 w-8 rounded-md text-gray-500 hover:text-gray-400 focus:outline-none focus:ring-2 focus:ring-gray-400 focus:ring-offset-2 focus:ring-offset-white transition-all text-sm  " data-hs-overlay="#datamodal">
                        <span class="sr-only">Close</span>
                        <svg class="w-3.5 h-3.5" width="8" height="8" viewBox="0 0 8 8" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M0.258206 1.00652C0.351976 0.912791 0.479126 0.860131 0.611706 0.860131C0.744296 0.860131 0.871447 0.912791 0.965207 1.00652L3.61171 3.65302L6.25822 1.00652C6.30432 0.958771 6.35952 0.920671 6.42052 0.894471C6.48152 0.868271 6.54712 0.854471 6.61352 0.853901C6.67992 0.853321 6.74572 0.865971 6.80722 0.891111C6.86862 0.916251 6.92442 0.953381 6.97142 1.00032C7.01832 1.04727 7.05552 1.1031 7.08062 1.16454C7.10572 1.22599 7.11842 1.29183 7.11782 1.35822C7.11722 1.42461 7.10342 1.49022 7.07722 1.55122C7.05102 1.61222 7.01292 1.6674 6.96522 1.71352L4.31871 4.36002L6.96522 7.00648C7.05632 7.10078 7.10672 7.22708 7.10552 7.35818C7.10442 7.48928 7.05182 7.61468 6.95912 7.70738C6.86642 7.80018 6.74102 7.85268 6.60992 7.85388C6.47882 7.85498 6.35252 7.80458 6.25822 7.71348L3.61171 5.06702L0.965207 7.71348C0.870907 7.80458 0.744606 7.85498 0.613506 7.85388C0.482406 7.85268 0.357007 7.80018 0.264297 7.70738C0.171597 7.61468 0.119017 7.48928 0.117877 7.35818C0.116737 7.22708 0.167126 7.10078 0.258206 7.00648L2.90471 4.36002L0.258206 1.71352C0.164476 1.61976 0.111816 1.4926 0.111816 1.36002C0.111816 1.22744 0.164476 1.10028 0.258206 1.00652Z" fill="currentColor" />
                        </svg>
                    </button>

                </div>

                <div id="chat-messages-form" class="overflow-y-auto p-2 rounded" style="max-height: calc(100vh - 10rem - 250px);">
                    <div id="message-list-form" class="mb-4">
                        <div class="mb-4 p-4 bg-blue-100 rounded shadow">
                            <p><strong>Администратор</strong></p>
                            <p>Задайте вопрос или опишите проблему.
                                <br>Чтобы нам было легче помочь вам:
                                <br>1. Опишите обстоятельства возникновения проблемы.
                                <br>2. Приложите текст ошибок, если он у вас есть.
                                <br>3. Укажите браузер, которым вы пользуетесь.
                            </p>
                        </div>
                    </div>
                </div>
                <form id="message-form-modal" class="mt-4 mb-4 mr-4 ml-4" onsubmit="event.preventDefault(); createNewTicket();">
                    <textarea class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" id="messageFromForm" placeholder="Введите сообщение..." rows="3"></textarea>
                    <div class="flex mt-4 space-x-4 items-center">
                        <div class="ml-auto flex items-center">
                            <button id="submitButtonForm" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline" type="submit">Отправить</button>
                            <span class="text-xs text-gray-700  ml-2">или нажмите Shift+Enter</span>
                        </div>

                    </div>
                </form>

            </div>
        </div>
    </div>


    </div>

    <script src="./assets/js/preline.js"></script>
    <script src="./assets/js/darkmode.js"></script>
    <script src="./assets/js/toasts.js"></script>
    <script src="./assets/js/jquery-3.7.1.min.js"></script>
    <script>
        toastInit();
        //Shift + Enter
        document.addEventListener('keydown', function(event) {
            if (event.shiftKey && event.key === 'Enter') {
                document.getElementById('submitButton').click();
            }
        });

        document.addEventListener('keydown', function(event) {
            if (event.shiftKey && event.key === 'Enter') {
                document.getElementById('submitButtonForm').click();
            }
        });


        let currentTicket = null;
        let currentFilter = ''; // по умолчанию нет фильтрации
        const userKey = '<?= $_SESSION['top-debts']['key'] ?>';
        let allTickets = [];

        async function createNewTicket() {
            let messageInput = document.getElementById('messageFromForm'); // Получаем элемент input
            let message = messageInput.value.trim();


            if (!message) {
                alert("Поле для ввода не может быть пустым!");
            } else {
                let btn = document.getElementById('createTicketBtn');
                btn.classList.remove('bg-blue-500', 'hover:bg-blue-700');
                btn.classList.add('bg-green-500');
                btn.disabled = true;
                btn.innerHTML = `<span class="flex items-center">
                    <span class="spinner-border spinner-border-sm"
                        role="status"
                        aria-hidden="true"></span>
                    <span class="ml-2">Создание</span>
                    <svg aria-hidden="true"
                        class="w-4 h-4 ml-2 text-white animate-spin dark:text-gray-600 fill-blue-600"
                        viewBox="0 0 100 101"
                        fill="none"
                        xmlns="http://www.w3.org/2000/svg">
                        <path d="M100 50.5908C100 78.2051 77.6142 100.591 50 100.591C22.3858 100.591 0 78.2051 0 50.5908C0 22.9766 22.3858 0.59082 50 0.59082C77.6142 0.59082 100 22.9766 100 50.5908ZM9.08144 50.5908C9.08144 73.1895 27.4013 91.5094 50 91.5094C72.5987 91.5094 90.9186 73.1895 90.9186 50.5908C90.9186 27.9921 72.5987 9.67226 50 9.67226C27.4013 9.67226 9.08144 27.9921 9.08144 50.5908Z"
                            fill="currentColor"/>
                        <path d="M93.9676 39.0409C96.393 38.4038 97.8624 35.9116 97.0079 33.5539C95.2932 28.8227 92.871 24.3692 89.8167 20.348C85.8452 15.1192 80.8826 10.7238 75.2124 7.41289C69.5422 4.10194 63.2754 1.94025 56.7698 1.05124C51.7666 0.367541 46.6976 0.446843 41.7345 1.27873C39.2613 1.69328 37.813 4.19778 38.4501 6.62326C39.0873 9.04874 41.5694 10.4717 44.0505 10.1071C47.8511 9.54855 51.7191 9.52689 55.5402 10.0491C60.8642 10.7766 65.9928 12.5457 70.6331 15.2552C75.2735 17.9648 79.3347 21.5619 82.5849 25.841C84.9175 28.9121 86.7997 32.2913 88.1811 35.8758C89.083 38.2158 91.5421 39.6781 93.9676 39.0409Z"
                            fill="currentColor"/>
                    </svg>
                </span>`;


                let response = await fetch('./feedback_api/feedback_api.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({
                        action: 'createTicket',
                        userKey: userKey
                    })
                });
                let ticket = await response.json();
                let ticketElement = document.createElement('li');
                ticketElement.className = "ticket p-4 bg-gray-100 rounded cursor-pointer";
                ticketElement.id = `ticket-${ticket.id}`;
                ticketElement.innerText = "Обращение № " + ticket.id;
                ticketElement.onclick = function() {
                    document.querySelectorAll('.ticket').forEach(ticket => ticket.classList.remove('bg-gray-300'));
                    ticketElement.classList.add('bg-gray-300');
                    openTicket(ticket.id, false);
                }
                document.getElementById('tickets-list').appendChild(ticketElement);
                setTimeout(function() {
                    openTicket(ticket.id, true);

                }, 0);
                clearFilterAndShowAllTickets();
                loadTickets(userKey);
                toast('Обращение создано', 'Обращение успешно создано 🎉', 'success', 2500);
                setTimeout(function() {
                    btn.classList.remove('bg-green-500');
                    btn.classList.add('bg-blue-500', 'hover:bg-blue-700');
                    btn.disabled = false;
                    btn.innerHTML = 'Создать новое обращение';
                }, 2500);

                sendFirstMessage(ticket.id);

                const backdrop = document.querySelectorAll('[data-hs-overlay-backdrop-template=""]')[0];
                const modal = document.getElementById("datamodal");

                modal.classList.toggle("hidden");
                modal.classList.toggle("open");
                modal.setAttribute("isHidden", "");
                modal.removeAttribute("aria-overlay");
                modal.removeAttribute("tabindex");
                backdrop.remove();
            }
        }


        //Отрисовка сообщений в тикетах
        function createMessageElement(sender, content, createdAt = null) {
            let messageElement = document.createElement('div');
            messageElement.className = "mb-4 p-4 bg-blue-100 rounded shadow";
            // Заменяем \n на <br> в контенте сообщения
            let contentWithLineBreaks = content.replace(/\n/g, '<br>');
            if (createdAt) {
                const date = new Date(createdAt);

                const day = String(date.getDate()).padStart(2, '0');
                const month = String(date.getMonth() + 1).padStart(2, '0');
                const year = date.getFullYear();
                const hours = String(date.getHours()).padStart(2, '0');
                const minutes = String(date.getMinutes()).padStart(2, '0');

                const parsedDate = `${day}.${month}.${year} ${hours}:${minutes}`;

                messageElement.innerHTML = `<p><strong>${sender}</strong> <small class="text-gray-500">${parsedDate}</small></p><p>${contentWithLineBreaks}</p>`;
            } else {
                messageElement.innerHTML = `<p><strong>${sender}</strong></p><p>${contentWithLineBreaks}</p>`;
            }
            return messageElement;
        }


        async function openTicket(ticketId, isFirstTime) {
            currentTicket = ticketId;
            let action = 'getTicketMessages';
            if (isFirstTime == true) {
                action = 'openTicket';
            }
            let response = await fetch('./feedback_api/feedback_api.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({
                    action: action,
                    ticketId: ticketId,
                    userKey: userKey
                })
            });
            let data = await response.json();
            let messages = data.messages;
            let status = data.status;
            let messageList = document.getElementById('message-list');
            let chatMessages = document.getElementById('chat-messages');
            messageList.innerHTML = '';
            // Добавляем статическое сообщение
            let staticMessage = createMessageElement('Администратор', 'Задайте вопрос или опишите проблему.\nЧтобы нам было легче помочь вам:\n1. Опишите обстоятельства возникновения проблемы.\n2. Приложите текст ошибок, если он у вас есть.\n3. Укажите браузер, которым вы пользуетесь.');
            messageList.appendChild(staticMessage);

            messages.forEach(messageData => {
                let messageElement = createMessageElement(messageData.sender ? messageData.sender : 'Администратор', messageData.content, messageData.created_at);
                messageList.appendChild(messageElement);
            });
            document.getElementById('message-form').style.display = 'block';

            setTimeout(() => {
                chatMessages.scrollTop = chatMessages.scrollHeight;
            }, 100);

            document.querySelectorAll('.ticket').forEach(ticket => ticket.classList.remove('bg-gray-300'));

            $(`#ticket-${ticketId}`).each(function() {
                $(this).addClass('bg-gray-300');
            });

            // Отображение закрывающего сообщения
            let messageForm = document.getElementById('message-form');
            let ticketClosedMessage = document.getElementById('ticket-closed-message');

            if (status == 'closed') {
                messageForm.style.display = 'none';
                ticketClosedMessage.style.display = 'block';
                if (data.closed_by_id) {
                    ticketClosedMessage.innerHTML = "Обращение закрыто. Вы больше не можете отправлять в нем сообщения." + ` [${data.closed_by_details.surname + " " + data.closed_by_details.name  }]`;
                } else {
                    ticketClosedMessage.innerHTML = "Обращение закрыто. Вы больше не можете отправлять в нем сообщения.";
                }
                ticketClosedMessage.className = "mt-4 bg-red-200 p-3 rounded text-red-700";
            } else if (status == 'solved') {
                messageForm.style.display = 'none';
                ticketClosedMessage.style.display = 'block';
                if (data.closed_by_id) {
                    ticketClosedMessage.innerHTML = "Обращение решено. Вы больше не можете отправлять в нем сообщения." + ` [${data.closed_by_details.surname + " " + data.closed_by_details.name  }]`;
                } else {
                    ticketClosedMessage.innerHTML = "Обращение решено. Вы больше не можете отправлять в нем сообщения.";
                }
                ticketClosedMessage.className = "mt-4 bg-green-200 p-3 rounded text-green-700";
            } else if (status == 'wip') {
                messageForm.style.display = 'block';
                ticketClosedMessage.style.display = 'none';
            } else {
                messageForm.style.display = 'block';
                ticketClosedMessage.style.display = 'none';
            }

            let statusElement = document.getElementById('ticket-status');
            $("#ticket-id").text("№" + ticketId);


            if (status == 'new') {
                statusElement.className = 'inline-flex items-center gap-1.5 py-1.5 px-3 rounded-md text-xl font-medium bg-yellow-400 text-white';
                status = 'Новый';
            } else if (status == 'closed') {
                statusElement.className = 'inline-flex items-center gap-1.5 py-1.5 px-3 rounded-md text-xl font-medium bg-red-500 text-white';
                status = 'Закрыт';
            } else if (status == 'solved') {
                statusElement.className = 'inline-flex items-center gap-1.5 py-1.5 px-3 rounded-md text-xl font-medium bg-green-500 text-white';
                status = 'Решено'; // Change 'Решено' to whatever representation you want for 'solved' in your language.
            } else if (status == 'wip') {
                statusElement.className = 'inline-flex items-center gap-1.5 py-1.5 px-3 rounded-md text-xl font-medium bg-blue-500 text-white';
                status = 'В работе';
            }

            statusElement.innerText = `${status}`;
            // ADMIN
            if (status == 'Новый') {
                if ($("#close-ticket-button").length) {
                    $("#close-ticket-button").removeClass("hidden").data("ticketId", ticketId);
                }

                if ($("#solve-ticket-button").length) {
                    $("#solve-ticket-button").removeClass("hidden").data("ticketId", ticketId);
                }

                if ($("#wip-ticket-button").length) {
                    $("#wip-ticket-button").removeClass("hidden").data("ticketId", ticketId);
                }
            } else if (status == 'В работе') {
                
                if ($("#close-ticket-button").length) {
                    $("#close-ticket-button").removeClass("hidden").data("ticketId", ticketId);
                }

                if ($("#solve-ticket-button").length) {
                    $("#solve-ticket-button").removeClass("hidden").data("ticketId", ticketId);
                }

                if ($("#wip-ticket-button").length) {
                    $("#wip-ticket-button").addClass("hidden").data("ticketId", ticketId);
                }

            } else {
                if ($("#close-ticket-button").length) {
                    $("#close-ticket-button").addClass("hidden").data("ticketId", ticketId);
                }

                if ($("#solve-ticket-button").length) {
                    $("#solve-ticket-button").addClass("hidden").data("ticketId", ticketId);
                }

                if ($("#wip-ticket-button").length) {
                    $("#wip-ticket-button").addClass("hidden").data("ticketId", ticketId);
                }
            }

        }

        async function sendFirstMessage(ticketId) {
            
            let messageInput = document.getElementById('messageFromForm'); // Получаем элемент input из формы
            let message = messageInput.value.trim();


            if (!message) {
                messageInput.classList.add('border', 'border-red-500'); // Добавляем красную границу
                setTimeout(() => {
                    messageInput.classList.remove('border', 'border-red-500'); // Удаляем красную границу через 3 секунды
                }, 3000);
                return;
            }

            messageInput.value = '';


            let response = await fetch('./feedback_api/feedback_api.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({
                    action: 'sendMessage',
                    ticketId: ticketId,
                    message: message,
                    userKey: userKey
                })
            });

            let result = await response.json();
            if (result.status === 'success') {
                openTicket(ticketId, true);
            }
        }

        async function sendMessage() {
            if (currentTicket === null) return;

            let messageInput = document.getElementById('message'); // Получаем элемент input
            let message = messageInput.value.trim();

            if (!message) {
                messageInput.classList.add('border', 'border-red-500'); // Добавляем красную границу
                setTimeout(() => {
                    messageInput.classList.remove('border', 'border-red-500'); // Удаляем красную границу через 3 секунды
                }, 3000);
                return;
            }

            messageInput.value = '';

            let response = await fetch('./feedback_api/feedback_api.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({
                    action: 'sendMessage',
                    ticketId: currentTicket,
                    message: message,
                    userKey: userKey
                })
            });

            let result = await response.json();
            if (result.status === 'success') {
                openTicket(currentTicket, true);
                wipTicket();
            }
        }


        async function loadTickets(userKey) {
            allTickets = await fetchTickets(userKey);
            filterTickets(allTickets);
        }

        async function fetchTickets(userKey) {
            let response = await fetch('./feedback_api/feedback_api.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({
                    action: 'getTickets',
                    userKey: userKey
                })
            });

            return await response.json();
        }

        function renderTickets(tickets) {
            let filteredTickets;
            if (currentFilter) {
                filteredTickets = tickets.filter(ticket => ticket.status === currentFilter);
            } else {
                filteredTickets = tickets;
            }

            // Очистка листа тикетов
            let ticketsList = document.getElementById('tickets-list');
            ticketsList.innerHTML = '';

            filteredTickets.forEach(ticket => {
                let ticketElement = document.createElement('li');
                ticketElement.className = "ticket p-4 bg-white rounded cursor-pointer flex justify-between items-center";
                ticketElement.id = `ticket-${ticket.id}`;
                let statusBadge = document.createElement('span');

                if (ticket.status === 'new') {
                    statusBadge.innerText = 'Новый';
                    statusBadge.className = 'inline-flex items-center gap-1 py-1 px-2.5 rounded text-md font-medium bg-yellow-400 text-white';
                } else if (ticket.status === 'closed') {
                    statusBadge.innerText = 'Закрыт';
                    statusBadge.className = 'inline-flex items-center gap-1 py-1 px-2.5 rounded text-md font-medium bg-red-500 text-white';
                } else if (ticket.status === 'solved') {
                    statusBadge.innerText = 'Решено';
                    statusBadge.className = 'inline-flex items-center gap-1 py-1 px-2.5 rounded text-md font-medium bg-green-500 text-white';
                } else if (ticket.status === 'wip') {
                    statusBadge.innerText = 'В работе';
                    statusBadge.className = 'inline-flex items-center gap-1 py-1 px-2.5 rounded text-md font-medium bg-blue-500 text-white';
                } else {
                    statusBadge.innerText = ticket.status;
                    statusBadge.className = 'inline-flex items-center gap-1 py-1 px-2.5 rounded text-md font-medium bg-blue-500 text-white';
                }

                let ticketInfo = document.createElement('span');

                const date = new Date(ticket.created_at);

                const day = String(date.getDate()).padStart(2, '0');
                const month = String(date.getMonth() + 1).padStart(2, '0');
                const year = date.getFullYear();
                const hours = String(date.getHours()).padStart(2, '0');
                const minutes = String(date.getMinutes()).padStart(2, '0');

                const parsedDate = `${day}.${month}.${year} ${hours}:${minutes}`;

                ticketInfo.innerHTML = `Обращение № ${ticket.id} <small class="text-gray-500">${parsedDate}</small> `;

                ticketElement.appendChild(ticketInfo);
                ticketElement.appendChild(statusBadge);

                ticketElement.onclick = function() {
                    // Удаляем класс 'bg-gray-300' со всех элементов билетов
                    document.querySelectorAll('.ticket').forEach(ticket => {
                        ticket.classList.remove('bg-gray-300');
                        ticket.classList.add('bg-white'); // Добавляем класс 'bg-white' обратно
                    });

                    // Добавляем класс 'bg-gray-300' только к текущему ticketElement
                    ticketElement.classList.remove('bg-white');
                    ticketElement.classList.add('bg-gray-300');

                    openTicket(ticket.id, false);
                }


                ticketsList.appendChild(ticketElement);
            });
        }

        function clearFilterAndShowAllTickets() {
            const statusFilterSelect = document.getElementById('status-filter');
            statusFilterSelect.value = ''; // Сбрасываем значение в селекте
            currentFilter = ''; // Обнуляем глобальную переменную фильтра
            renderTickets(allTickets); // Вместо filterTickets
        }

        function filterTickets() {
            currentFilter = document.getElementById('status-filter').value; // Устанавливаем значение текущего фильтра из select'а

            renderTickets(allTickets); // Рендерим тикеты с учетом текущего фильтра
        }

        async function loadTicketStats() {
            try {
                const response = await fetch('./feedback_api/stat.php');
                const data = await response.json();
                document.getElementById('newCnt').textContent = data.newCnt ?? 0;
                document.getElementById('closedCnt').textContent = data.closedCnt ?? 0;
                document.getElementById('solvedCnt').textContent = data.solvedCnt ?? 0;
                document.getElementById('wipCnt').textContent = data.wipCnt ?? 0;
            } catch (err) {
            console.error('Ошибка загрузки статистики:', err);
    }
}

// загружаем при открытии страницы
loadTicketStats();

        window.onload = async function() {
            await loadTickets(userKey);
            filterTickets();
        }
    </script>
    <?php
    if ($_SESSION['top-debts']['isAdmin'] == 1) {
        echo  '<script src="./modules/feedback_manage.js"></script>';
    }
    ?>

</body>

</html>