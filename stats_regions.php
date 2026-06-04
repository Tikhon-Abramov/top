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
    <title>Статистика регионов - Сервис "Комиссии"</title>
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
                            </div>
                            <div class="border-l border-white">&nbsp;</div>
                            <a href="./feedback.php" class="text-gray-300 hover:bg-gray-700 hover:text-white rounded-md px-3 py-2 text-sm font-medium">Обратная связь</a>
                            <?php if ($_SESSION['top-debts']['isAdmin'] == 1) : ?>
                                <div class="hs-dropdown [--strategy:static] sm:[--strategy:fixed] [--adaptive:none] sm:[--trigger:hover]">
                                    <button type="button" class="flex items-center text-gray-300 hover:bg-gray-700 hover:text-white rounded-md px-3 py-2 text-sm font-medium">
                                        Часто задаваемые вопросы
                                        <svg class="ml-2 w-2.5 h-2.5 text-gray-300" width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M2 5L8.16086 10.6869C8.35239 10.8637 8.64761 10.8637 8.83914 10.6869L15 5" stroke="currentColor" stroke-width="2" stroke-linecap="round"></path>
                                        </svg>
                                    </button>

                                    <div class="hs-dropdown-menu transition-[opacity,margin] duration-[0.1ms] sm:duration-[150ms] hs-dropdown-open:opacity-100 opacity-0 sm:w-48 hidden z-10 bg-white sm:shadow-md rounded-lg p-2  sm:border before:absolute top-full sm:border before:-top-5 before:left-0 before:w-full before:h-5">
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
                                        <a href="./stats_regions.php" class="flex items-center gap-x-3.5 py-2 px-3 rounded-md text-sm text-gray-800 hover:bg-gray-100 focus:ring-2 focus:ring-blue-500 dark:text-gray-400 dark:hover:bg-gray-700 dark:hover:text-gray-300">
                                            Статистика регионов
                                        </a>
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
                                <?= $_SESSION['top-debts']['surname'] ?>
                                <?= $_SESSION['top-debts']['name'] ?> - Выйти
                            </a>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </nav>

    <header class="bg-white shadow">
        <div class="flex justify-between mx-auto max-w-8xl px-4 py-4 sm:px-6 lg:px-8">
            <h1 class="text-3xl font-bold tracking-tight text-gray-900 ml-36">Статистика регионов </h1>
            <h1 class="text-sm font-semibold tracking-tight text-gray-900 text-left">Отдел сопровождения и развития
                внешних сервисов и <br>внедрения технологических процессов МИ ФНС России по управлению долгом</h1>
        </div>
    </header>

    <div class="container mx-auto">
        <table class="min-w-full divide-y divide-gray-200 shadow-lg rounded-lg mt-2">
            <thead>
                <tr>
                    <th class="px-4 py-2 bg-gray-800 text-white">Документ</th>
                    <th class="px-4 py-2 bg-gray-800 text-white">Ссылка на скачивание</th>
                </tr>
            </thead>

            <tbody class="bg-white">
                <tr>
                    <td class="px-4 py-4 border">Статистика комиссий</td>
                    <td class="px-4 py-4 border flex">
                        <button id="download_excel_comissions" class="py-3 px-4 inline-flex justify-center items-center gap-2 rounded-md border font-medium bg-white text-gray-700 shadow-sm align-middle hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-offset-white focus:ring-blue-600 transition-all text-sm cursor-pointer">
                            <img src="./assets/excelicon.png" width="24" height="24" class="mr-2"> Статистика комиссий.xlsx
                            <span id="saving_animation_comissions" class="animate-spin inline-block w-5 h-5 border-[3px] border-current border-t-transparent text-blue rounded-full" role="status" aria-label="loading" style="display:none"></span>
                        </button>
                    </td>
                </tr>
                <tr>
                    <td class="px-4 py-4 border">Статистика МО</td>
                    <td class="px-4 py-4 border flex">
                        <button id="download_excel_mo" class="py-3 px-4 inline-flex justify-center items-center gap-2 rounded-md border font-medium bg-white text-gray-700 shadow-sm align-middle hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-offset-white focus:ring-blue-600 transition-all text-sm cursor-pointer">
                            <img src="./assets/excelicon.png" width="24" height="24" class="mr-2"> Статистика МО.xlsx
                            <span id="saving_animation_mo" class="animate-spin inline-block w-5 h-5 border-[3px] border-current border-t-transparent text-blue rounded-full" role="status" aria-label="loading" style="display:none"></span>
                        </button>
                    </td>
                </tr>
                <tr>
                    <td class="px-4 py-4 border">Долг второго уровня. Сводная по всем регионам.</td>
                    <td class="px-4 py-4 border flex">
                        <button id="download_excel_regions" class="py-3 px-4 inline-flex justify-center items-center gap-2 rounded-md border font-medium bg-white text-gray-700 shadow-sm align-middle hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-offset-white focus:ring-blue-600 transition-all text-sm cursor-pointer">
                            <img src="./assets/excelicon.png" width="24" height="24" class="mr-2">Долг второго уровня. Сводная по всем регионам.xlsx
                            <span id="saving_animation_regions" class="animate-spin inline-block w-5 h-5 border-[3px] border-current border-t-transparent text-blue rounded-full" role="status" aria-label="loading" style="display:none"></span>
                        </button>
                    </td>
                </tr>
                <tr>
                    <td class="px-4 py-4 border">Долг второго уровня. Сводная по всем ОКТМО.</td>
                    <td class="px-4 py-4 border flex">
                        <button id="download_excel_oktmo" class="py-3 px-4 inline-flex justify-center items-center gap-2 rounded-md border font-medium bg-white text-gray-700 shadow-sm align-middle hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-offset-white focus:ring-blue-600 transition-all text-sm cursor-pointer">
                            <img src="./assets/excelicon.png" width="24" height="24" class="mr-2">Долг второго уровня. Сводная по всем ОКТМО.xlsx
                            <span id="saving_animation_oktmo" class="animate-spin inline-block w-5 h-5 border-[3px] border-current border-t-transparent text-blue rounded-full" role="status" aria-label="loading" style="display:none"></span>
                        </button>
                    </td>
                </tr>
                <tr>
                    <td class="px-4 py-4 border">Долг второго уровня. Топ-5.</td>
                    <td class="px-4 py-4 border flex">
                        <button id="download_excel_top" class="py-3 px-4 inline-flex justify-center items-center gap-2 rounded-md border font-medium bg-white text-gray-700 shadow-sm align-middle hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-offset-white focus:ring-blue-600 transition-all text-sm cursor-pointer">
                            <img src="./assets/excelicon.png" width="24" height="24" class="mr-2">Долг второго уровня. Топ-5.xlsx
                            <span id="saving_animation_top" class="animate-spin inline-block w-5 h-5 border-[3px] border-current border-t-transparent text-blue rounded-full" role="status" aria-label="loading" style="display:none"></span>
                        </button>
                    </td>
                </tr>
                <tr>
                    <td class="px-4 py-4 border">Сборная статистика комиссий</td>
                    <td class="px-4 py-4 border flex">
                        <button id="download_excel_stat" class="py-3 px-4 inline-flex justify-center items-center gap-2 rounded-md border font-medium bg-white text-gray-700 shadow-sm align-middle hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-offset-white focus:ring-blue-600 transition-all text-sm cursor-pointer">
                            <img src="./assets/excelicon.png" width="24" height="24" class="mr-2"> Сборная статистика комиссий.xlsx
                            <span id="saving_animation_stat" class="animate-spin inline-block w-5 h-5 border-[3px] border-current border-t-transparent text-blue rounded-full" role="status" aria-label="loading" style="display:none"></span>
                        </button>
                        <select id="period_select" class="ml-4 block border-gray-200 rounded-full text-sm focus:border-blue-500 focus:ring-blue-500">
                            <option selected>Выбор периода отчета</option>
                        </select>
                        <select style="display: none;" id="date_select" class="ml-4 block border-gray-200 rounded-full text-sm focus:border-blue-500 focus:ring-blue-500">
                            <option selected>Выбор даты отчета</option>
                        </select>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>

    <script>
        toastInit();

        const userKey = '<?= $_SESSION['top-debts']['key'] ?>';
        const periodSelect = document.getElementById('period_select');
        const datesSelect = document.getElementById('date_select');

        const allDownloadButtons = [
            document.getElementById('download_excel_comissions'),
            document.getElementById('download_excel_mo'),
            document.getElementById('download_excel_regions'),
            document.getElementById('download_excel_oktmo'),
            document.getElementById('download_excel_top'),
            document.getElementById('download_excel_stat')
        ];

        function setButtonsDisabled(isDisabled) {
            allDownloadButtons.forEach(button => {
                if (!button) return;
                if (isDisabled) {
                    button.setAttribute('disabled', '');
                } else {
                    button.removeAttribute('disabled');
                }
            });
        }

        function getFileNameFromDisposition(contentDisposition) {
            let fileName = 'file.xlsx';

            if (!contentDisposition) {
                return fileName;
            }

            const utf8Match = contentDisposition.match(/filename\*\s*=\s*UTF-8''([^;\n]+)/i);
            if (utf8Match && utf8Match[1]) {
                try {
                    return decodeURIComponent(utf8Match[1]);
                } catch (e) {
                    return utf8Match[1];
                }
            }

            const fileNameMatch = contentDisposition.match(/filename[^;=\n]*=((['"]).*?\2|[^;\n]*)/i);
            if (fileNameMatch && fileNameMatch[1]) {
                return fileNameMatch[1].replace(/['"]/g, '');
            }

            return fileName;
        }

        async function getErrorMessage(response) {
            const contentType = response.headers.get('Content-Type') || '';

            try {
                if (contentType.includes('application/json')) {
                    const data = await response.json();
                    return data.message || data.error || `HTTP ${response.status}`;
                }

                const text = await response.text();
                return text || `HTTP ${response.status}`;
            } catch (error) {
                return `HTTP ${response.status}`;
            }
        }

        async function downloadFile({
            url,
            animationId,
            fallbackFileName = 'file.xlsx',
            validate = null
        }) {
            const savingAnimation = document.getElementById(animationId);

            try {
                if (typeof validate === 'function') {
                    validate();
                }

                setButtonsDisabled(true);
                if (savingAnimation) {
                    savingAnimation.style.display = 'inline-block';
                }

                const response = await fetch(url);
                const contentType = response.headers.get('Content-Type') || '';

                if (!response.ok) {
                    throw new Error(await getErrorMessage(response));
                }

                if (
                    contentType &&
                    !contentType.includes('application/vnd.openxmlformats-officedocument.spreadsheetml.sheet') &&
                    !contentType.includes('application/octet-stream')
                ) {
                    throw new Error(await getErrorMessage(response));
                }

                const blob = await response.blob();

                if (!blob || blob.size === 0) {
                    throw new Error('Сервер вернул пустой файл.');
                }

                const contentDisposition = response.headers.get('Content-Disposition');
                const fileName = getFileNameFromDisposition(contentDisposition) || fallbackFileName;

                const blobUrl = URL.createObjectURL(blob);
                const link = document.createElement('a');

                link.href = blobUrl;
                link.setAttribute('download', fileName);
                link.style.display = 'none';

                document.body.appendChild(link);
                link.click();
                document.body.removeChild(link);

                URL.revokeObjectURL(blobUrl);
            } catch (error) {
                console.error('Ошибка скачивания:', error);

                if (typeof showToast === 'function') {
                    showToast(error.message || 'Ошибка при скачивании файла', 'error');
                } else {
                    alert(error.message || 'Ошибка при скачивании файла');
                }
            } finally {
                if (savingAnimation) {
                    savingAnimation.style.display = 'none';
                }
                setButtonsDisabled(false);
            }
        }

        fetch(`./admin_api/admin.getsaldoperiods.php?user=${encodeURIComponent(userKey)}`)
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    while (periodSelect.options.length > 0) {
                        periodSelect.remove(0);
                    }

                    data.data.forEach(item => {
                        const option = document.createElement('option');
                        option.value = item.id;
                        option.text = `${item.quartal} квартал ${item.year} года`;

                        if (item.is_active == "1") {
                            option.classList.add('font-bold');
                            option.selected = true;
                        }

                        periodSelect.appendChild(option);
                    });

                    if (periodSelect.value) {
                        loadDates(periodSelect.value);
                    }
                }
            })
            .catch(error => {
                console.log('Error:', error);
            });

        periodSelect.addEventListener('change', function () {
            loadDates(periodSelect.value);
        });

        function loadDates(periodId) {
            const today = new Date();

            fetch(`./admin_api/admin.getsaldodates.php?user=${encodeURIComponent(userKey)}&period=${encodeURIComponent(periodId)}`)
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        while (datesSelect.options.length > 0) {
                            datesSelect.remove(0);
                        }

                        datesSelect.style.display = 'inline-block';

                        data.data.forEach(item => {
                            const option = document.createElement('option');
                            option.value = item.saldo_date;

                            const parts = item.saldo_date.split('-');
                            option.text = `${parts[2]}.${parts[1]}.${parts[0]}`;

                            const itemMonth = parseInt(parts[1], 10);
                            if (itemMonth === (today.getMonth() + 1)) {
                                option.classList.add('font-bold');
                                option.selected = true;
                            }

                            datesSelect.appendChild(option);
                        });

                        if (datesSelect.options.length > 0 && datesSelect.selectedIndex === -1) {
                            datesSelect.selectedIndex = 0;
                        }
                    }
                })
                .catch(error => {
                    console.log('Error:', error);
                });
        }

        document.getElementById('download_excel_comissions').addEventListener('click', () => {
            downloadFile({
                url: `./admin_api/admin.download.php?user=${encodeURIComponent(userKey)}`,
                animationId: 'saving_animation_comissions',
                fallbackFileName: 'Статистика комиссий.xlsx'
            });
        });

        document.getElementById('download_excel_mo').addEventListener('click', () => {
            downloadFile({
                url: `./admin_api/admin.download.php?user=${encodeURIComponent(userKey)}`,
                animationId: 'saving_animation_mo',
                fallbackFileName: 'Статистика МО.xlsx'
            });
        });

        document.getElementById('download_excel_regions').addEventListener('click', () => {
            downloadFile({
                url: `./admin_api/admin.download_regions.php?user=${encodeURIComponent(userKey)}`,
                animationId: 'saving_animation_regions',
                fallbackFileName: 'Долг второго уровня. Сводная по всем регионам.xlsx'
            });
        });

        document.getElementById('download_excel_oktmo').addEventListener('click', () => {
            downloadFile({
                url: `./admin_api/admin.download_oktmo.php?user=${encodeURIComponent(userKey)}`,
                animationId: 'saving_animation_oktmo',
                fallbackFileName: 'Долг второго уровня. Сводная по всем ОКТМО.xlsx'
            });
        });

        document.getElementById('download_excel_top').addEventListener('click', () => {
            downloadFile({
                url: `./admin_api/admin.download_top.php?user=${encodeURIComponent(userKey)}`,
                animationId: 'saving_animation_top',
                fallbackFileName: 'Долг второго уровня. Топ-5.xlsx'
            });
        });

        document.getElementById('download_excel_stat').addEventListener('click', () => {
            downloadFile({
                url: `./admin_api/admin.comissionsstat.php?user=${encodeURIComponent(userKey)}&period=${encodeURIComponent(periodSelect.value)}&date=${encodeURIComponent(datesSelect.value)}`,
                animationId: 'saving_animation_stat',
                fallbackFileName: 'Сборная статистика комиссий.xlsx',
                validate: () => {
                    if (!periodSelect.value || periodSelect.value === 'Выбор периода отчета') {
                        throw new Error('Выберите период отчета.');
                    }

                    if (!datesSelect.value || datesSelect.value === 'Выбор даты отчета') {
                        throw new Error('Выберите дату отчета.');
                    }
                }
            });
        });
    </script>

    <script src="./assets/js/preline.js"></script>
    <script src="./assets/js/darkmode.js"></script>
    <script src="./assets/js/jquery-3.7.1.min.js"></script>
</body>

</html>