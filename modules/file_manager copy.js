//Работа с файлами
// Обработчик нажатия кнопки "Выбрать файл"
$('#uploadButton').on('click', function () {
    $('#fileInput').click();
});

// Обработчик изменения файла в input
fileInput.addEventListener('change', function () {
    const file = fileInput.files[0];
    let screenWidth = window.screen.width;
    let screenHeight = window.screen.height;

    if (file) {
        // Проверка типа и размера файла
        if (file.type === 'application/pdf' && file.size <= 50 ) {
            const formData = new FormData();
            formData.append('file', file);
            formData.append('inn', currentInn);
            formData.append('width', screenWidth);
            formData.append('height', screenHeight);

            // Отправка файла на сервер
            fetch('fm_upload.php', {
                method: 'POST',
                body: formData
            })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        uploadButton.style.display = 'none';
                        uploadSuccess.style.display = 'block';
                        alert("ИЗМЕНЕНИЕ КНОПКИ");
                        fetchFileList(currentInn);
                    } else {
                        alert('Ошибка загрузки файла.');
                    }
                });
        } else {
            alert('Файл должен быть формата PDF и не более 50 МБ.');
        }
    }

    // Очистка fileInput после обработки
    fileInput.value = null;
});


// Обновление списка файлов
function fetchFileList(inn) {
    fetch(`fm_filelist.php?inn=${inn}`)
        .then(response => response.json())
        .then(data => {
            fileList.innerHTML = '';
            if (data.data.length === 0) {
                showUploadButton();
            } else {
                console.log("ИЗМЕНЕНИЕ КНОПКИ");
                hideUploadButton();
                data.data.forEach(file => {
                    const listItem = document.createElement('li');
                    listItem.innerHTML = `
                    <div class="flex items-center">
                        <button data-id="${file.id}" class="bg-red-500 text-white px-2 py-1 rounded mx-2 delete-button">Удалить</button>
                        <a href="fm_download.php?id=${file.id}" class="bg-blue-500 text-white px-2 py-1 rounded download-button">Скачать</a>
                        <span class="ml-4 whitespace-nowrap flex-grow">${file.original_filename}</span>
                    </div>
                    `;
                    fileList.appendChild(listItem);
                });

                // Обработчики для кнопок "Удалить"
                const deleteButtons = document.querySelectorAll('.delete-button');
                deleteButtons.forEach(button => {
                    button.addEventListener('click', function () {
                        const fileId = button.getAttribute('data-id');
                        if (confirm('Вы уверены, что хотите удалить файл?')) {
                            fetch(`fm_delete.php?id=${fileId}`)
                                .then(response => response.json())
                                .then(data => {
                                    if (data.success) {
                                        fetchFileList(inn);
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

function hideUploadButton() {
    $("#uploadButton").hide();
}
