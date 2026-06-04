<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>Браузер устарел</title>
    <!-- Styles -->
    <style type="text/css">
        body {
            font-family: 'Montesserrat', sans-serif;
            text-align: center;
            background-color: #fafafa;
            color: #0a0a0a;
            line-height: 1.5em;
        }

        h1 {
            font-size: 2.6em;
            line-height: 2em;
        }

        a {
            color: #0a0a0a;
        }
    </style>
</head>

<body style="display: flex; flex-direction: column; align-items: center; justify-content: center; height: 100vh; margin: 0;">
    <h1 style="margin-bottom: 0.5em;"><a href="index.html">Ой, вы открыли ссылку в "лотусе"?</a></h1>
    <p style="margin-top: 0.5em;font-size: 1.2em;">Рекомендуем использовать современный браузер чтобы загрузить страницу.</p>
    <p style="margin-top: 0.5rem;font-size: 1.1em;">Скопируйте ссылку ниже и вставьте в другой браузер</p>
    <p><input style="font-size: 2em;width:950px;" type="text" value="<?= $_SERVER['HTTP_HOST']; ?>/top/"></input></p>

</body>

</html>