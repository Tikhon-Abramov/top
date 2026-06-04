<?php
session_start();
ini_set('display_errors', 1);
error_reporting(E_ALL & ~E_DEPRECATED);
require_once('../config.php');
require_once('../k.phar');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $requestData = json_decode(file_get_contents('php://input'), true);
    $userKey = $requestData['userKey'];
    $action = $requestData['action'];

    if (!empty($userdata)) {
        $regionTable = "r_" . ($userdata['isAdmin'] == 1 ? $region : $userdata['region']);
        if (empty($regionTable)) {
            jsonResponse(false, "Не выбран регион.");
        }
    }

    if ($action === 'createTicket') {

        $userId = $db->getOne('SELECT id FROM users WHERE `key`=?s', $userKey);
        $db->query('INSERT INTO tickets(user_id) VALUES(?i)', $userId);
        $ticketId = $db->insertId();
        echo json_encode(['id' => $ticketId]);

    } else if ($action === 'getTicketMessages') {

        $ticketId = $requestData['ticketId'];
        $userstatus = $db->getOne('SELECT isAdmin FROM `users` WHERE `key`=?s', $userKey);
        $messages = $db->getAll('SELECT tickets_messages.created_at, tickets_messages.content, CASE WHEN users.username = "support" THEN "Куратор" WHEN users.isAdmin = 1 THEN "Администратор" ELSE users.surname END AS sender FROM tickets_messages LEFT JOIN users ON tickets_messages.user_id = users.id WHERE tickets_messages.ticket_id=?i', $ticketId);
        $status = $db->getOne('SELECT `status` FROM `tickets` WHERE id=?i', $ticketId);
        $category = $db->getOne('SELECT `category` FROM `tickets` WHERE id=?i', $ticketId);
        #Добавим данные о том, кто закрыл заявку
        $closed_by = $db->getOne('SELECT `closed_by` FROM `tickets` WHERE id=?i', $ticketId);
        $closed_by_details = $db->getRow("SELECT username,name,surname from users where id=?i", $closed_by);
        #Выберем, администратор ли смотрит заявку
        $userstatus = $db->getOne('SELECT isAdmin FROM `users` WHERE `key`=?s', $userKey);
        if ($closed_by < 5) {
            $closed_by_details['surname'] = 'Администратор';
            $closed_by_details['name'] = "#" . $closed_by;
        }

        if ($userstatus == '0') {
            $db->query("UPDATE tickets SET is_read = 0 WHERE id = ?s", $ticketId);
        }


        echo json_encode(['messages' => $messages, 'status' => $status, 'category' => $category, 'userStatus' => $userstatus, 'closed_by_id' => $closed_by, 'closed_by_details' => $closed_by_details]);
    } else if ($action === 'openTicket') {

        $ticketId = $requestData['ticketId'];
        $userstatus = $db->getOne('SELECT isAdmin FROM `users` WHERE `key`=?s', $userKey);
        $messages = $db->getAll('SELECT tickets_messages.created_at, tickets_messages.content, CASE WHEN users.username = "support" THEN "Куратор" WHEN users.isAdmin = 1 THEN "Администратор" ELSE users.surname END AS sender FROM tickets_messages LEFT JOIN users ON tickets_messages.user_id = users.id WHERE tickets_messages.ticket_id=?i', $ticketId);
        $status = $db->getOne('SELECT `status` FROM `tickets` WHERE id=?i', $ticketId);
        $category = $db->getOne('SELECT `category` FROM `tickets` WHERE id=?i', $ticketId);
        #Добавим данные о том, кто закрыл заявку
        $closed_by = $db->getOne('SELECT `closed_by` FROM `tickets` WHERE id=?i', $ticketId);
        $closed_by_details = $db->getRow("SELECT username,name,surname from users where id=?i", $closed_by);
        #Выберем, администратор ли смотрит заявку
        $userstatus = $db->getOne('SELECT isAdmin FROM `users` WHERE `key`=?s', $userKey);
        if ($closed_by < 5) {
            $closed_by_details['surname'] = 'Администратор';
            $closed_by_details['name'] = "#" . $closed_by;
        }

        echo json_encode(['messages' => $messages, 'status' => $status, 'category' => $category, 'userStatus' => $userstatus, 'closed_by_id' => $closed_by, 'closed_by_details' => $closed_by_details]);
    
    } else if ($action === 'sendMessage') {

        $userId = $db->getOne('SELECT id FROM `users` WHERE `key`=?s', $userKey);
        $userstatus = $db->getOne('SELECT isAdmin FROM `users` WHERE `key`=?s', $userKey);
        $ticketId = $requestData['ticketId'];
        $message = $requestData['message'];

        // Проверяем, является ли сообщение "Опишите проблему"
        if ($message !== 'Опишите возникшую проблему.' || $message !== '') {
            $db->query('INSERT INTO tickets_messages(ticket_id, user_id, content) VALUES(?i, ?i, ?s)', $ticketId, $userId, $message);
        }
        $is_read = 1;
        if ($userstatus != '0') {
            $is_read = 2;
        }

        $db->query("UPDATE tickets SET is_read = ?s WHERE id = ?s", $is_read, $ticketId);

        echo json_encode(['status' => 'success']);

    } else if ($action === 'getTickets') {
        $userId = $db->getOne('SELECT id FROM `users` WHERE `key`=?s', $userKey);

        $userdata = $db->getRow("SELECT id,username,isAdmin,region from users where `key`=?s", $userKey);
        if ($userdata['isAdmin'] == 1) {
            $tickets = $db->getAll('SELECT * FROM `tickets` ORDER BY tickets.id DESC');
        } else {
            $tickets = $db->getAll('SELECT * FROM `tickets` WHERE `user_id`=?i ORDER BY tickets.id DESC', $userId);
        }

        echo json_encode($tickets);
    }
}
