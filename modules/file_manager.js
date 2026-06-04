//Работа с файлами
// Обработчик нажатия кнопки "Выбрать файл"
$('#uploadButton').on('click', function () {
    $('#fileInput').click();
});

// Обработчик изменения файла в input
fileInput.addEventListener('change', function () {
    const file = fileInput.files[0];
    let period = quartalsSelect.value;
    let screenWidth = window.screen.width;
    let screenHeight = window.screen.height;

    console.log(period);

    if (file) {
        // Проверка типа и размера файла
        if (file.type === 'application/pdf' && file.size <= 10 * 1024 * 1024) {
            const formData = new FormData();
            formData.append('file', file);
            formData.append('inn', currentInn);
            formData.append('width', screenWidth);
            formData.append('height', screenHeight);

            // Отправка файла на сервер
            fetch('./file_manager_api/fm_upload.php', {
                method: 'POST',
                body: formData
            })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        fetchFileList(currentInn, period, false);
                    } else {
                        alert('Ошибка загрузки файла.');
                    }
                });
        } else {
            alert('Файл должен быть формата PDF и не более 10 МБ.');
        }
    }

    // Очистка fileInput после обработки
    fileInput.value = null;
});


// Обновление списка файлов
function fetchFileList(inn, period, isNotPeriod) {
    fetch(`./file_manager_api/fm_filelist.php?inn=${inn}&period=${period}`)
        .then(response => response.json())
        .then(data => {
            fileList.innerHTML = '';
            if (data.data.length === 0) {
                showUploadButton();
            } else {
                data.data.forEach(file => {
                    const listItem = document.createElement('li');
                    let fileDateTime = new Date(file.uploaded_at);
                    let fileDateTimeStr = `${parseDateTime(fileDateTime.getDate())}.${parseDateTime(fileDateTime.getMonth() + 1)}.${parseDateTime(fileDateTime.getFullYear())} в ${parseDateTime(fileDateTime.getHours())}:${parseDateTime(fileDateTime.getMinutes())}:${parseDateTime(fileDateTime.getSeconds())}`
                    if (isNotPeriod) {
                        listItem.innerHTML = `
                        <div class="flex items-center px-4 py-2">
                            <button data-id="${file.id}" class="bg-red-500 text-white px-2 py-1 rounded mx-2 delete-button" disabled>Удалить</button>
                            <a href="./file_manager_api/fm_download.php?id=${file.id}&period=${period}" class="bg-blue-500 text-white px-2 py-1 rounded download-button">Скачать</a>
                            <span class="ml-4 whitespace-nowrap flex-grow">Файл <b>${file.original_filename}</b> загружен в систему ${fileDateTimeStr}</span>
                        </div>
                        `;
                    } else {
                        listItem.innerHTML = `
                        <div class="flex items-center px-4 py-2">
                            <button data-id="${file.id}" name="deleteFile" class="bg-red-500 text-white px-2 py-1 rounded mx-2 delete-button">Удалить</button>
                            <a href="./file_manager_api/fm_download.php?id=${file.id}&period=${period}" name="downloadFile" class="bg-blue-500 text-white px-2 py-1 rounded download-button">Скачать</a>
                            <span class="ml-4 whitespace-nowrap flex-grow">Файл <b>${file.original_filename}</b> загружен в систему ${fileDateTimeStr}</span>
                        </div>
                        `;
                    }

                    fileList.appendChild(listItem);
                });

                // Обработчики для кнопок "Удалить"
                const deleteButtons = document.querySelectorAll('.delete-button');
                deleteButtons.forEach(button => {
                    button.addEventListener('click', function () {
                        const fileId = button.getAttribute('data-id');
                        if (confirm('Вы уверены, что хотите удалить файл?')) {
                            fetch(`./file_manager_api/fm_delete.php?id=${fileId}&period=${period}`)
                                .then(response => response.json())
                                .then(data => {
                                    if (data.success) {
                                        fetchFileList(inn, period, isNotPeriod);
                                    } else {
                                        // Сообщение из API либо стандартное, если его нет
                                        const errorMessage = data.message || 'Ошибка удаления файла.';
                                        alert(errorMessage);
                                    }
                                });
                        }
                    });
                });

            }
        });
}
// Скрываем или показываем кнопку загрузки
function showUploadButton() {
    $("#uploadButton").show();
}

// добавляем 0 в начале часов/минут/секунд и тд, если длина однозначная
function parseDateTime(param) {
    if (`${param}`.length === 1) {
        return `0${param}`;
    }
    return `${param}`;
}
