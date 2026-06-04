<?php
session_start();
require_once('config.php');
require_once('k.phar');
ini_set('display_errors', 1);
error_reporting(E_ALL & ~E_DEPRECATED);
$session = $_SESSION['top-debts'];
if (isset($session['isAdmin'], $session['id']) && !$session['isAdmin'] && in_array($session['user_id'], [1, 4])) {
    header("Location: ./404.php");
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

<body class="bg-white h-screen">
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
                <h1 class="text-3xl font-bold tracking-tight text-gray-900 ml-36">Администрирование</h1>
                <a href="#" id='download_excel' class="ml-4 text-white bg-blue-500 hover:bg-blue-600 rounded-md px-3 py-2 text-base font-medium">Скачать статистику всех регионов</a>
                <a href="./admin_api/admin.archive.php" class="ml-4 text-white bg-red-500 hover:bg-red-600 rounded-md px-3 py-2 text-base font-medium">Архивирование</a>
                <a href="./admin_api/admin.massgen.php" class="ml-4 text-white bg-blue-500 hover:bg-blue-600 rounded-md px-3 py-2 text-base font-medium">Сгенерировать аккаунты</a>
                <button id="settings_button" class="ml-4 text-white bg-red-500 hover:bg-red-600 rounded-md px-3 py-2 text-base font-medium">Включить режим сервисного обслуживания</button>
                <button id="news_button" class="ml-4 text-white bg-red-500 hover:bg-red-600 rounded-md px-3 py-2 text-base font-medium">Включить режим сообщения о новости</button>
                <button id="clear_feedback" class="ml-4 text-white bg-red-500 hover:bg-red-600 rounded-md px-3 py-2 text-base font-medium">Удалить пустые обращения</button>
            </div>
            <h1 class="text-sm font-semibold tracking-tight text-gray-900 text-left mx-2 ">Отдел сопровождения и развития внешних сервисов и <br>внедрения технологических процессов МИ ФНС России по управлению долгом</h1>
        </div>
    </header>

    <div class="md:container md:mx-auto">                  
        <form action="admin.php?q=test" method="GET" class="mb-6 mt-8 mx-auto px-8">
            <h2 class="text-lg font-bold mb-2">Добавление пользователя</h2>
            <div class="flex">
                <div class="mr-4">
                    <label for="username" class="block text-sm font-medium mb-2 ">Username</label>
                    <input type="text" id="username" name="username" class="py-3 px-4 block w-full border-gray-200 rounded-md text-sm focus:border-blue-500 focus:ring-blue-500   " required>
                    <p class="text-sm text-gray-500 mt-2" id="hs-input-helper-text">Имя нового пользователя.</p>
                </div>
                <div class="mr-4">
                    <label for="password" class="block text-sm font-medium mb-2 ">Password</label>
                    <div class="relative">
                        <input type="text" id="password" name="password" class="py-3 px-4 block w-full border-gray-200 rounded-md text-sm focus:border-blue-500 focus:ring-blue-500   " required>
                        <button type="button" id="generatePassword" class="absolute top-0 right-0 h-full px-3">
                            <svg xmlns="http://www.w3.org/2000/svg" class="text-gray-400 icon icon-tabler icon-tabler-dice-6" width="18" height="18" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                                <path d="M3 3m0 2a2 2 0 0 1 2 -2h14a2 2 0 0 1 2 2v14a2 2 0 0 1 -2 2h-14a2 2 0 0 1 -2 -2z"></path>
                                <circle cx="8.5" cy="7.5" r=".5" fill="currentColor"></circle>
                                <circle cx="15.5" cy="7.5" r=".5" fill="currentColor"></circle>
                                <circle cx="8.5" cy="12" r=".5" fill="currentColor"></circle>
                                <circle cx="15.5" cy="12" r=".5" fill="currentColor"></circle>
                                <circle cx="15.5" cy="16.5" r=".5" fill="currentColor"></circle>
                                <circle cx="8.5" cy="16.5" r=".5" fill="currentColor"></circle>
                            </svg>
                        </button>
                    </div>
                </div>
                <div class="mr-4">
                    <label for="isAdmin" class="block mb-1">Админ:</label>
                    <select id="isAdmin" name="isAdmin" class="py-3 px-4 pr-9 block w-full border-gray-200 rounded-md text-sm focus:border-blue-500 focus:ring-blue-500   " required>
                        <option value="0">Нет</option>
                        <option value="1">Да</option>
                    </select>
                </div>
                <div>
                    <label for="region" class="block mb-1">Регион:</label>
                    <div>
                        <div class="relative">
                            <input type="text" id="region" name="region" class="py-3 px-4 pr-11 block w-full border-gray-200 shadow-sm rounded-md text-sm focus:z-10 focus:border-blue-500 focus:ring-blue-500   " placeholder="xxxx">
                            <div class="absolute inset-y-0 right-0 flex items-center pointer-events-none z-20 pr-4">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-gray-400" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                    <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                                    <path d="M3 12a9 9 0 1 0 18 0a9 9 0 0 0 -18 0"></path>
                                    <path d="M3.6 9h16.8"></path>
                                    <path d="M3.6 15h16.8"></path>
                                    <path d="M11.5 3a17 17 0 0 0 0 18"></path>
                                    <path d="M12.5 3a17 17 0 0 1 0 18"></path>
                                </svg>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="mt-2">
                <button type="submit" class="py-3 px-4 inline-flex justify-center items-center gap-2 rounded-md border border-transparent font-semibold bg-blue-500 text-white hover:bg-blue-600 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition-all text-sm">Создать</button>
            </div>
        </form>

        <h2 class="text-lg font-bold mb-2">Список пользователей</h2>
        <table id="userTable" class="border-collapse w-full">
            <thead>
                <tr>
                    <th class="border p-2">ID</th>
                    <th class="border p-2">Username</th>
                    <th class="border p-2">Админ</th>
                    <th class="border p-2">Регион</th>
                    <th class="border p-2">Действия</th>
                </tr>
            </thead>
            <tbody id="userTableBody">
            </tbody>
        </table>
    </div>
    <script src="./assets/js/preline.js"></script>
    <script src="./assets/js/darkmode.js"></script>
    <script src="./assets/js/toasts.js"></script>

    <script>
        toastInit();
        var userKey = '<?= $_SESSION['top-debts']['key'] ?>'

        let settingsValueUrl = `./admin_api/admin.getsettingvalue.php?user=${userKey}`;
        let newsValueUrl = `./admin_api/admin.getnewsvalue.php?user=${userKey}`;
        let settingsButton = document.getElementById("settings_button");
        let currentServiceStatus;
        let currentNewsStatus;
        let newsButton = document.getElementById("news_button");
        let clearFeedbackButton = document.getElementById("clear_feedback");
        
        fetch(settingsValueUrl)
                .then(response => response.json())
                .then(data => {
                    let value = data.data.value;
                    currentServiceStatus = value;
                    if (value == 1) {
                        settingsButton.innerHTML = "Отключить режим сервисного обслуживания";
                    } else {
                        settingsButton.innerHTML = "Включить режим сервисного обслуживания";
                    }
                });

        fetch(newsValueUrl)
            .then(response => response.json())
            .then(data => {
                let value = data.data.value;
                currentNewsStatus = value;
                if (value == 1) {
                    newsButton.innerHTML = "Отключить режим сообщения о новости";
                } else {
                    newsButton.innerHTML = "Включить режим сообщения о новости";
                }
            });

        settingsButton.onclick = function() {
            let changeStatusUrl = `./admin_api/admin.service.php?user=${userKey}&value=${currentServiceStatus}`;
            fetch(changeStatusUrl)
                .then(response => response.json())
                .then(data => {
                    if (!data.success) {
                        alert('Ошибка смены статуса тех.работ!');
                    } else {
                        fetch(settingsValueUrl)
                            .then(response => response.json())  
                            .then(data => {
                                let valueData = data.data.value;
                                currentServiceStatus = valueData;
                                if (valueData == 1) {
                                    settingsButton.innerHTML = "Отключить режим сервисного обслуживания";
                                } else {
                                    settingsButton.innerHTML = "Включить режим сервисного обслуживания";
                                }
                            });
                    }
                });
        }

        newsButton.onclick = function() {
            let changeNewsUrl = `./admin_api/admin.news.php?user=${userKey}&value=${currentNewsStatus}`;
            fetch(changeNewsUrl)
                .then(response => response.json())
                .then(data => {
                    if (!data.success) {
                        alert('Ошибка смены статуса новостей!');
                    } else {
                        fetch(newsValueUrl)
                            .then(response => response.json())  
                            .then(data => {
                                let valueData = data.data.value;
                                currentNewsStatus = valueData;
                                if (valueData == 1) {
                                    newsButton.innerHTML = "Отключить режим сообщения о новости";
                                } else {
                                    newsButton.innerHTML = "Включить режим сообщения о новости";
                                }
                            });
                    }
                });
        }

        clearFeedbackButton.onclick = function() {
            let changeNewsUrl = `./admin_api/admin.clear_feedback.php?user=${userKey}`;
            fetch(changeNewsUrl)
                .then(response => response.json())
                .then(data => {
                    if (!data.success) {
                        alert('Ошибка удаления пустых обращений!');
                    } else {
                        alert('Пустые обращения удалены!');
                    }
                });
        }
        
        //Выгрузка статистики по всем регионам
        document.getElementById('download_excel').addEventListener('click', () => {
            let url = `./admin_api/admin.download.php?user=${userKey}`;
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
                        // console.log(blob);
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
        });
        const form = document.querySelector('form');
        const tableBody = document.getElementById('userTableBody');

        // Function to fetch users from the API
        async function fetchUsers() {
            try {
                const response = await fetch('./api.php?q=getUsers&user=<?= $_SESSION['top-debts']['key'] ?>');
                const data = await response.json();

                tableBody.innerHTML = '';

                if (data.success && data.data.length > 0) {
                    data.data.forEach(user => {
                        const row = createTableRow(user);
                        tableBody.appendChild(row);
                    });
                } else {
                    const row = createNoUsersRow();
                    tableBody.appendChild(row);
                }
            } catch (error) {
                console.error('Error:', error);
            }
        }

        // Function to create a table row for a user
        function createTableRow(user) {
            const row = document.createElement('tr');
            row.innerHTML = `
                <td class="border p-2">${user.id}</td>
                <td class="border p-2">${user.username}</td>
                <td class="border p-2">${user.isAdmin == 1 ? 'Да' : 'Нет'}</td>
                <td class="border p-2">${user.region}</td>
                <td class="border p-2">
                    <button class="bg-red-400 hover:bg-red-400 text-white py-1 px-2 rounded mr-2 cursor-not-allowed" onclick="deleteUser(${user.id})" disabled>Деактивировать</button>
                   <button class="bg-green-400 hover:bg-green-400 text-white py-1 px-2 rounded cursor-not-allowed" onclick="editUser(${user.id})">Изменить</button>
                </td>
            `;
            return row;
        }


        // Function to create a table row for no users found
        function createNoUsersRow() {
            const row = document.createElement('tr');
            row.innerHTML = `<td colspan="5" class="border p-2">No users found.</td>`;
            return row;
        }

        // Call the fetchUsers function to populate the table initially
        fetchUsers();

        // Function to delete a user
        function deleteUser(userId) {
            // Add your logic to delete the user from the API
            console.log(`Deleting user with ID: ${userId}`);
        }

        // Function to edit a user
        function editUser(userId) {
            // Add your logic to edit the user in the API
            console.log(`Editing user with ID: ${userId}`);
        }

        form.addEventListener('submit', event => handleFormSubmit(event));

        const handleFormSubmit = async event => {
            event.preventDefault();

            const formData = new FormData(event.target);

            const params = new URLSearchParams([...formData]);
            params.append('q', 'createUser');
            params.append('user', '<?= $_SESSION['top-debts']['key'] ?>');
            const url = `api.php?${params.toString()}`;

            try {
                const response = await fetch(url);
                const data = await response.json();

                if (data.success) {
                    toast('Успешная операция.', 'Пользователь создан', toastStyles.success)
                    fetchUsers();
                } else {
                    toast('Ошибка', data.message, toastStyles.error);
                }
            } catch (error) {
                toast('Ошибка', error, toastStyles.error, 50000);
            }
        };


        function generateRandomPassword(length) {
            const characters = 'ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789';
            let password = '';
            for (let i = 0; i < length; i++) {
                const randomIndex = Math.floor(Math.random() * characters.length);
                password += characters.charAt(randomIndex);
            }
            return password;
        }

        function insertRandomPassword() {
            const passwordInput = document.getElementById('password');
            const randomPassword = generateRandomPassword(6);
            passwordInput.value = randomPassword;
        }

        const generatePasswordButton = document.getElementById('generatePassword');
        generatePasswordButton.addEventListener('click', insertRandomPassword);
    </script>
</body>

</html>