<?php
session_start();
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL & ~E_DEPRECATED);
require_once('config.php');
if (isset($_POST['username']) && isset($_POST['password'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $user = $db->getRow("SELECT * FROM users WHERE username = ?s", $username);

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['top-debts']['loggedin'] = true;
        $_SESSION['top-debts']['user_id'] = $user['id'];
        $_SESSION['top-debts']['username'] = $user['username'];
        $_SESSION['top-debts']['surname'] = $user['surname'];
        $_SESSION['top-debts']['name'] = $user['name'];
        $_SESSION['top-debts']['patronymic'] = $user['patronymic'];
        $_SESSION['top-debts']['key'] = $user['key'];
        $_SESSION['top-debts']['isAdmin'] = $user['isAdmin'];
        $_SESSION['top-debts']['region'] = $user['region'];

        $today = date("Y-m-d");

        $is_visited_today = $db->getRow("SELECT * FROM visits WHERE userkey = ?s and date = ?s", $user['key'], $today);

        if (empty($is_visited_today)) {
            $db->query("INSERT INTO `visits`(`userkey`, `date`) VALUES (?s, ?s)", $user['key'], $today );
        }

        header('Location: ./');
        exit;
    } else {
        $error = "Неверный логин/пароль.";
    }
}
?>
<!--[if IE ]>
<script type="text/javascript"> window.location.href="outdated.php"</script>
<![endif] -->
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Вход</title>
    <link href="assets/css/compiled.css?v=2" rel="stylesheet">
</head>

<body class="bg-gray-100">
    <div class="min-h-screen flex items-center justify-center">
        <div class="bg-white p-8 rounded-lg shadow-md w-full md:w-1/2 lg:w-1/3">
            <h1 class="text-2xl font-semibold text-center mb-5">Войти</h1>
            <?php if (isset($error)) : ?>
                <div class="bg-red-500 text-white p-4 rounded mb-4"><?= $error; ?></div>
            <?php endif; ?>
            <form method="POST" action="">
                <div class="mb-4">
                    <label for="username" class="block text-gray-700">Имя пользователя:</label>
                    <input type="text" class="mt-1 w-full border border-gray-300 p-2 rounded" id="username" name="username" required>
                </div>
                <div class="mb-4">
                    <label for="password" class="block text-gray-700">Пароль:</label>
                    <input type="password" class="mt-1 w-full border border-gray-300 p-2 rounded" id="password" name="password" required>
                </div>
                <div class="flex justify-center">
                    <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600">Войти</button>
                </div>
            </form>
        </div>
    </div>
</body>

</html>