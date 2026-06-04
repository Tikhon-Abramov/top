<?php
    session_start();
    require_once '../config.php';
    require_once '../k.phar';

    ini_set('display_errors', 1);
    error_reporting(E_ALL & ~E_DEPRECATED);

    if (!is_empty($_GET['q'])) {
        $task = $_GET['q'];

        /**
         * Массовая генерация аккаунтов
         */
        function generateRandomKey($minLength, $maxLength)
        {
            $characters = "ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789";
            $keyLength = rand($minLength, $maxLength);
            $key = "";

            for ($i = 0; $i < $keyLength; $i++) {
                $key .= $characters[rand(0, strlen($characters) - 1)];
            }

            return $key;
        }

        function generateRandomPassword($length)
        {
            $characters = "abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789";
            $password = "";

            for ($i = 0; $i < $length; $i++) {
                $password .= $characters[rand(0, strlen($characters) - 1)];
            }

            return $password;
        }
        if ($task == 'usersmassgen') {
            $userKey = $_GET['user'] ?? null;

            if (!isValid($userKey)) {
                jsonResponse(false, 'Нет ключа.');
            }

            $userData = getUserData($db, $userKey);

            $response = [
                'success' => true,
                'userKey' => $userKey
            ];


            if (empty($userData)) {
                jsonResponse(false, "Не найден пользователь.");
            }

            if ($userData['isAdmin'] == 1) {
                header('Content-Type: application/json');
                $region = $_GET["region"];
                $generate_count = $_GET["generate_count"];

                $dataList = [];
                $generated_users = 0; # Количество сгенерированных учеток

                $i = 1;
                while ($generated_users < $generate_count) {
                    $attempts = 0;
                    while ($attempts < 500) {
                        $username = $region . "_" . $i;
                        $key = generateRandomKey(32, 37);
                        $password = generateRandomPassword(10);
                        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

                        $result = $db->getAll("SELECT username FROM users WHERE username = ?s", $username);
                        if (is_empty($result)) {
                            $success = $db->query(
                                "INSERT INTO users 
                            (username, `key`, region, password)
                            VALUES (?s, ?s, ?s, ?s)",
                                $username,
                                $key,
                                $region,
                                $hashed_password
                            );

                            if ($success) {
                                $dataList[] = [
                                    'region' => $region,
                                    'username' => $username,
                                    'password_plain' => $password
                                ];
                                $generated_users++;
                                break;
                            } else {
                                jsonResponse(false, 'Error while creating an account.');
                                exit();
                            }
                        } else {
                            $i++;
                            $attempts++;
                        }
                    }
                    if ($attempts == 500) {
                        jsonResponse(false, 'Reached max attempts without creating all accounts.');
                        exit();
                    }
                }
                jsonResponse(true, '', $dataList);
            }
        }
    }