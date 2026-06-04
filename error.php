<?php
session_start();
header("HTTP/1.1 503 Service Unavailable");
?>
<!DOCTYPE html>
<html>

<head>
    <title>Сервис недоступен</title>
    <style>
        body {
            background-color: #f9f9f9;
            color: #333;
            text-align: center;
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
        }

        .container {
            max-width: 600px;
            padding: 20px;
        }

        h1 {
            font-size: 50px;
            line-height: 50px;
        }

        p {
            line-height: 1.6;
        }
    </style>
</head>
<?php
if (!empty($_GET['q'])) {
    $q = $_GET['q'];
    if ($q == 'outage') {
        $h1 = 'Сервис недоступен';
        $text = 'Нам жаль, что так получилось. Пожалуйста, зайдите позже.';
    } elseif ($q == 'maintenance') {
        $h1 = 'Сервисное обслуживание';
        $text = 'В данное время сервис недоступен. Мы добавляем для вас новый функционал. Попробуйте зайти позже';
    } else {
        $h1 = "Неизвестная ошибка.";
        $text = "Попробуйте воспользоваться сервисом позднее.";
    }
}
?>

<body>
    <div class="container">
        <h1><?= $h1 ?></h1>
        <p><?= $text ?></p>
        <p><a href="index.php">Перейти на главную страницу<a></p>
        <p><a href="alogin.php">Вход для администратора<a></p>
    </div>
</body>

</html>