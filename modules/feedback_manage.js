function solveTicket() {
    var ticketId = $('#solve-ticket-button').data('ticketId');
    fetch(`./feedback_api/solve_ticket.php?apikey=${userKey}&ticket=${ticketId}`, {
        method: 'GET',
        headers: {
            'Content-Type': 'application/json',
        },
    })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                console.log('Успешное выполнение:', data.message);

                // Находим нужный тикет в массиве allTickets
                let ticket = allTickets.find(t => t.id === ticketId);
                if (ticket) {
                    ticket.status = 'solved';
                }

                // Вызов функции openTicket после успешного выполнения
                openTicket(ticketId);
                renderTickets(allTickets);
            } else {
                console.error('Ошибка:', data.message);
                // Здесь можно добавить дополнительные действия в случае ошибки
            }
        })
        .catch((error) => {
            console.error('Ошибка при выполнении запроса:', error);
        });
}

function closeTicket() {
    var ticketId = $('#close-ticket-button').data('ticketId');
    fetch(`./feedback_api/close_ticket.php?apikey=${userKey}&ticket=${ticketId}`, {
        method: 'GET',
        headers: {
            'Content-Type': 'application/json',
        },
    })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                console.log('Успешное выполнение:', data.message);

                // Находим нужный тикет в массиве allTickets
                let ticket = allTickets.find(t => t.id === ticketId);
                if (ticket) {
                    ticket.status = 'closed';
                }

                // Вызов функции openTicket после успешного выполнения
                openTicket(ticketId);
                renderTickets(allTickets);
            } else {
                console.error('Ошибка:', data.message);
                // Здесь можно добавить дополнительные действия в случае ошибки
            }
        })
        .catch((error) => {
            console.error('Ошибка при выполнении запроса:', error);
        });
}

function wipTicket() {
    console.log("RUN WIP")
    var ticketId = $('#wip-ticket-button').data('ticketId');
    fetch(`./feedback_api/wip_ticket.php?apikey=${userKey}&ticket=${ticketId}`, {
        method: 'GET',
        headers: {
            'Content-Type': 'application/json',
        },
    })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                console.log('Успешное выполнение:', data.message);

                // Находим нужный тикет в массиве allTickets
                let ticket = allTickets.find(t => t.id === ticketId);
                if (ticket) {
                    ticket.status = 'wip';
                }

                // Вызов функции openTicket после успешного выполнения
                openTicket(ticketId);
                renderTickets(allTickets);
            } else {
                console.error('Ошибка:', data.message);
                // Здесь можно добавить дополнительные действия в случае ошибки
            }
        })
        .catch((error) => {
            console.error('Ошибка при выполнении запроса:', error);
        });
}

function sendQuickReply(value) {
    // Получаем элемент textarea по его id
    let textarea = document.getElementById('message');

    // Определяем текст в зависимости от переданного значения
    let quickReply;
    switch (value) {
        case 1:
            quickReply = 'Добрый день!\nСпасибо за Ваше обращение.\n';
            break;
        case 2:
            quickReply = 'Добрый день!\nДанное предложение будет рассмотрено рабочей группой.\n';
            break;
        default:
            console.error('Неизвестное значение для быстрого ответа');
            return;
    }

    // Добавляем выбранный текст в textarea
    textarea.value = textarea.value ? `${textarea.value}\n${quickReply}` : quickReply;

    // Устанавливаем фокус на textarea и перемещаем курсор в конец
    textarea.focus();
    textarea.selectionStart = textarea.selectionEnd = textarea.value.length;
}

