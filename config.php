<?php
ini_set('display_errors', 1);
error_reporting(E_ALL & ~E_DEPRECATED);


require_once('sms.php');
#Данные для работы с базой
require_once('config.inc.php');

try {
	$db = new SafeMySQL($opts);
} catch (Exception $e) {
	header('Location: error.php?q=outage');
	exit();
}
/**
 * Проверяем, есть ли у пользователя сессия
 */
$current_page = basename($_SERVER['PHP_SELF']);  // получаем имя текущего файла
if (is_empty($_SESSION['top-debts']) && $current_page != "login.php" && $current_page != "alogin.php") {
	header("Location: ./login.php");
	exit;
}

/**
 * Проверяем, не включен ли у нас сервисный режим
 */
$maintenance = $db->getOne("SELECT `value` from `settings` where `param`='maintenance'");
if ($maintenance == 1) {
	# Теперь проверим, администратор ли пользователь или нет. Если администратор, то не будем перенаправлять.
	if (!is_empty($_SESSION['top-debts']) && $current_page != "alogin.php") {
		if ($_SESSION['top-debts']['isAdmin'] == '0') {
			header('Location: error.php?q=maintenance');
			exit();
		}
	} elseif ($current_page != "alogin.php") {
		header('Location: error.php?q=maintenance');
		exit();
	}
}

function is_empty(&$var)
{
	return !($var || (is_scalar($var) && strlen($var)));
}

function jsonResponse($success, $message, $data = null)
{
	exit(json_encode(['success' => $success, 'message' => $message, 'data' => $data]));
}
