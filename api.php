<?php
session_start();
require_once 'config.php';
require_once 'k.phar';

ini_set('display_errors', 1);
error_reporting(E_ALL & ~E_DEPRECATED);

function isValid($value)
{
    return !empty($value);
}

function getHashedPassword($password)
{
    return password_hash($password, PASSWORD_DEFAULT);
}

function getUserData($db, $userKey)
{
    return $db->getRow("SELECT id,username,isAdmin,region FROM users WHERE `key` = ?s", $userKey);
}

function userExists($db, $username)
{
    $alreadyCreated = $db->getOne("SELECT id from users where username=?s", $username);
    return !empty($alreadyCreated);
}

function createUser($db, $username, $isAdmin, $region, $password)
{
    $apikey = substr(str_shuffle(str_repeat('0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ', 16)), 0, 16);
    $hash = getHashedPassword($password);
    $db->query("INSERT INTO `users`(`username`, `key`, `isAdmin`, `region`,`password`) VALUES (?s,?s,?i,?s,?s)", $username, $apikey, $isAdmin, $region, $hash);
}


if (!is_empty($_GET['q'])) {
    $task = $_GET['q'];

    /**
     * ADMIN
     */
    // Получение списка пользователей
    if ($task == 'getUsers') {
        // проверка, задана ли задача 'getUsers'

        $userKey = $_GET['user'] ?? null;
        // получение ключа пользователя из GET-запроса. Если он не существует, значение будет null

        if (!isValid($userKey)) {
            // проверка валидности ключа пользователя
            jsonResponse(false, 'Нет ключа.');
            // если ключ недействителен или его нет, функция возвращает ответ JSON с сообщением об ошибке
        }

        $userData = getUserData($db, $userKey);
        // получение данных пользователя из базы данных, используя ключ пользователя

        if (empty($userData)) {
            // проверка, существует ли пользователь
            jsonResponse(false, "Не найден пользователь.");
            // если пользователь не существует, функция возвращает ответ JSON с сообщением об ошибке
        }

        if ($userData['isAdmin'] == 1) {
            $result = $db->getAll("SELECT * FROM `users`");
            // если пользователь является администратором, запрос ко всем пользователям в базе данных
            jsonResponse(true, '', $result);
        }
    }

    if ($task == 'isNews') {
        // проверка, задана ли задача 'getUsers'

        $userKey = $_GET['user'] ?? null;

        $data = $db->getOne("SELECT value FROM `news`");
        jsonResponse(true, '', $data);
    }

    //Создание пользователя
    if ($task == 'createUser') {
        // проверка, задана ли задача 'createUser'

        $userKey = $_GET['user'] ?? null;

        if (!isValid($userKey)) {
            jsonResponse(false, 'Нет ключа.');
        }

        $userData = getUserData($db, $userKey);

        if (empty($userData)) {
            jsonResponse(false, "Не найден пользователь.");
        }

        if ($userData['isAdmin'] == 1) {
            // проверка, является ли пользователь администратором
            $username = $_GET['username'];
            // получение имени нового пользователя из GET-запроса
            if (userExists($db, $username)) {
                // проверка, существует ли пользователь с таким именем
                jsonResponse(false, 'Пользователь уже существует.');
                // если пользователь с таким именем уже существует, функция возвращает ответ JSON с сообщением об ошибке
            } else {
                createUser($db, $username, $_GET['isAdmin'], $_GET['region'], $_GET['password']);
                // создание нового пользователя с указанными параметрами
                jsonResponse(true, 'Успешно создан пользователь');
                // функция возвращает ответ JSON с сообщением о успешном создании пользователя
            }
        }
    }
    /**
     * Обратная связь
     */
    /**
     * Тикет "Решен"
     */
    if ($task == 'solveticket') {
        $userKey = $_GET['apikey'] ?? null;

        if (!isValid($userKey)) {
            jsonResponse(false, 'Нет ключа.');
        }

        $userData = getUserData($db, $userKey);

        if (empty($userData)) {
            jsonResponse(false, "Не найден пользователь.");
        }

        if ($userData['isAdmin'] == 1) {
            if (!is_empty($_GET['ticket'])) {
                try {
                    $db->query("UPDATE `tickets` SET `status`='solved',closed_by=?i WHERE id=?i", $userData['id'], $_GET['ticket']);
                    jsonResponse(true, "Успешно.");
                } catch (\Throwable $th) {
                    //throw $th;
                }
            } else {
                jsonResponse(false, "Не передан ticket.");
            }
        }
    }
    /**
     * Закрытие тикета
     */
    if ($task == 'closeticket') {
        $userKey = $_GET['apikey'] ?? null;

        if (!isValid($userKey)) {
            jsonResponse(false, 'Нет ключа.');
        }

        $userData = getUserData($db, $userKey);

        if (empty($userData)) {
            jsonResponse(false, "Не найден пользователь.");
        }

        if ($userData['isAdmin'] == 1) {
            if (!is_empty($_GET['ticket'])) {
                try {
                    $db->query("UPDATE `tickets` SET `status`='closed',closed_by=?i WHERE id=?i", $userData['id'], $_GET['ticket']);
                    jsonResponse(true, "Успешно.");
                } catch (\Throwable $th) {
                    //throw $th;
                }
            } else {
                jsonResponse(false, "Не передан ticket.");
            }
        }
    }

    if ($task == 'wipticket') {
        $userKey = $_GET['apikey'] ?? null;

        if (!isValid($userKey)) {
            jsonResponse(false, 'Нет ключа.');
        }

        $userData = getUserData($db, $userKey);

        if (empty($userData)) {
            jsonResponse(false, "Не найден пользователь.");
        }

        if ($userData['isAdmin'] == 1) {
            if (!is_empty($_GET['ticket'])) {
                try {
                    $db->query("UPDATE `tickets` SET `status`='wip',closed_by=?i WHERE id=?i", $userData['id'], $_GET['ticket']);
                    jsonResponse(true, "Успешно.");
                } catch (\Throwable $th) {
                    //throw $th;
                }
            } else {
                jsonResponse(false, "Не передан ticket.");
            }
        }
    }

    /**
     * ADMIN
     */

    if ($task == 'table') {
        $user = $_GET['user'] ?? null;

        $region = $_GET['region'] === "null" ? null : $_GET['region'];

        if (empty($user)) {
            jsonResponse(false, 'Нет ключа.');
        }

        $userdata = $db->getRow("SELECT id,username,isAdmin,region from users where `key`=?s", $user);
        if (!empty($userdata)) {

            if (empty($region)) {
                $regionUser = $db->getOne("Select region from users where `key`= ?s", $user);
            } else {
                $regionUser = $region;
            }

            $data = $db->getAll("SELECT t.inn, m.name, m.oktmo,m.kno,m.region, 
            ROUND(MAX(CASE WHEN t.row_num= 1 THEN saldo END)/1000,2) AS saldo_1, 
            ROUND(MAX(CASE WHEN t.row_num= 1 THEN knsum END)/1000,2) AS knsum_1, 
            MAX(CASE WHEN t.row_num= 1 THEN sum_date END) AS sum_date_1, 
            ROUND(MAX(CASE WHEN t.row_num= 2 THEN saldo END)/1000,2) AS saldo_2, 
            ROUND(MAX(CASE WHEN t.row_num= 2 THEN knsum END)/1000,2) AS knsum_2, 
            MAX(CASE WHEN t.row_num= 2 THEN sum_date END) AS sum_date_2, 
            ROUND(MAX(CASE WHEN t.row_num= 3 THEN saldo END)/1000,2) AS saldo_3, 
            ROUND(MAX(CASE WHEN t.row_num= 3 THEN knsum END)/1000,2) AS knsum_3, 
            MAX(CASE WHEN t.row_num= 3 THEN sum_date END) AS sum_date_3, 
            c.com_date, c.com_events, c.action_date, e.events, e.measures, e.action_date,
            CASE WHEN f.inn IS NOT NULL THEN 1 ELSE 0 END AS file_exists
            FROM 
                ( SELECT inn, saldo, knsum, sum_date, ROW_NUMBER() OVER ( PARTITION BY inn ORDER BY sum_date DESC ) AS row_num FROM `saldo` ) AS t 
            LEFT JOIN `meta` AS m ON t.inn = m.inn 
            LEFT JOIN 
                ( SELECT id, inn, events, measures, action_date, ROW_NUMBER() OVER (PARTITION BY inn ORDER BY action_date DESC) AS rne FROM events ) AS e 
                ON t.inn = e.inn AND e.rne = 1 
            LEFT JOIN 
                ( SELECT id, inn, com_date, com_events, action_date, ROW_NUMBER() OVER (PARTITION BY inn ORDER BY action_date DESC) AS rnc FROM commissions ) AS c 
                ON t.inn = c.inn AND c.rnc = 1 
            LEFT JOIN `files` AS f ON t.inn = f.inn 
            WHERE t.row_num<= 3 AND m.region = ?s 
            GROUP BY t.inn 
            ORDER BY sum_date_1 desc, sum_date_2 desc, sum_date_3 desc, knsum_1 desc", $regionUser);

            if (empty($data)) {
                jsonResponse(false, "Нет данных.");
            }
            jsonResponse(true, "", $data);
        } else {
            jsonResponse(false, "Не найден пользователь.");
        }
    }




    if ($task == 'getinfo') {
        $user = $_GET['user'] ?? null;
        $inn = $_GET['inn'] ?? null;

        // Validate the input
        if (empty($user)) {
            jsonResponse(false, 'Нет ключа.');
        }
        if (empty($inn)) {
            jsonResponse(false, 'Не передан ИНН.');
        }


        // Query for the user data
        $userdata = $db->getRow("SELECT id,username,isAdmin,region FROM users WHERE `key`=?s", $user);

        if (empty($userdata)) {
            jsonResponse(false, "Не найден пользователь.");
        }

        // Query for the region regardless of the user type
        $region = $db->getOne("SELECT region FROM `meta` WHERE inn=?s", $inn);

        if ($userdata['isAdmin'] == 1 || $region == $userdata['region']) {
            $dataRows = $db->getRow("SELECT t.inn, m.name,m.oktmo, m.region, m.kno, Concat(ok.code, ' - ', ok.name) as okved, m.avr_headcnt, m.avr_headcnt_prev_year, m.avr_headcnt_prev_prev_year, m.revenue, m.revenue_prev_year, m.revenue_prev_prev_year, m.address, MAX( CASE WHEN t.row_num = 1 THEN saldo END ) AS saldo_1, MAX( CASE WHEN t.row_num = 1 THEN knsum END ) AS knsum_1, MAX( CASE WHEN t.row_num = 1 THEN sum_date END ) AS sum_date_1, MAX( CASE WHEN t.row_num = 2 THEN saldo END ) AS saldo_2, MAX( CASE WHEN t.row_num = 2 THEN knsum END ) AS knsum_2, MAX( CASE WHEN t.row_num = 2 THEN sum_date END ) AS sum_date_2, MAX( CASE WHEN t.row_num = 3 THEN saldo END ) AS saldo_3, MAX( CASE WHEN t.row_num = 3 THEN knsum END ) AS knsum_3, MAX( CASE WHEN t.row_num = 3 THEN sum_date END ) AS sum_date_3, c.com_date, c.com_events, c.action_date, e.events, e.measures, e.action_date FROM ( SELECT inn, saldo, knsum, sum_date, ROW_NUMBER() OVER ( PARTITION BY inn ORDER BY sum_date DESC ) AS row_num FROM `saldo` WHERE inn = ?s ) AS t LEFT JOIN `meta` AS m ON t.inn = m.inn LEFT JOIN ( SELECT id, inn, events, measures, action_date, ROW_NUMBER() OVER ( PARTITION BY inn ORDER BY action_date DESC ) AS rne FROM events ) AS e ON t.inn = e.inn AND e.rne = 1 LEFT JOIN ( SELECT id, inn, com_date, com_events, action_date, ROW_NUMBER() OVER ( PARTITION BY inn ORDER BY action_date DESC ) AS rnc FROM commissions ) AS c ON t.inn = c.inn AND c.rnc = 1 Left join okved as ok on m.okved = ok.code WHERE t.row_num <= 3 GROUP BY t.inn ", $inn);
            # Получим сумму долгов сотрудников
            $workersDebt = $db->getRow("SELECT count(id) as workersWithDebt,org_inn, SUM(emp_saldo) AS total_emp_saldo FROM `employees` where org_inn = ?s", $inn);
            $dataRows['workersWithDebt'] = $workersDebt['workersWithDebt'];
            $dataRows['workersDebt'] = $workersDebt['total_emp_saldo'];
        } else {
            jsonResponse(false, "Нет доступа.");
        }
        if (empty($dataRows)) {
            jsonResponse(false, "Нет данных.");
        } else {
            jsonResponse(true, "", $dataRows);
        }
    }

    //    Получение истории изменений в модальном окне
    if ($task == 'getaction') {
        $inn = $_GET['inn'] ?? null;

        // Validate the input
        if (empty($inn)) {
            jsonResponse(false, 'Не передан ИНН.');
        }

        // Query for the action data
        $actionData = $db->getAll("SELECT actions.id AS action_id, date, user_id, action, users.username FROM actions LEFT JOIN users ON actions.user_id = users.id WHERE inn = ?s", $inn);


        if (empty($actionData)) {
            jsonResponse(false, "Изменения еще не вносились");
        } else {
            jsonResponse(true, "", $actionData);
        }
    }





    /**
     * Получение списка регионов админом
     */
    if ($task == 'get_regions') {
        $user = $_GET['user'] ?? null;

        if (empty($user)) {
            exit(json_encode(['success' => false, 'message' => 'Нет ключа.']));
        }

        $userdata = $db->getRow("SELECT id,username,isAdmin,region from users where `key`=?s", $user);
        if (!is_empty($userdata)) {
            if ($userdata['isAdmin'] == 1) {
                $regions = $db->getAll("SELECT DISTINCT region FROM meta order by region ASC");
                exit(json_encode(['success' => true, 'data' => $regions]));
            } else {
                exit(json_encode(['success' => false, 'message' => 'Нет возможности выбрать регион.']));
            }
        } else {
            exit(json_encode(['success' => false, 'message' => "Не найден пользователь."]));
        }
    }
    /**
     * Сохранение галочек
     */
    if ($task == 'saveChanges') {
        $user = $_GET['user'] ?? null;
        $inn = $_GET['inn'] ?? null;
        $interactionDate = $_GET['interactionDate'] === "null" ? null : $_GET['interactionDate'];
        $region = $_GET['region'] ?? null;
        $commissonValue = $_GET['commissonValue'] ?? null;
        $commissionResult = $_GET['commissionResult'] ?? null;
        $measures = isset($_GET['measures']) ? (int)$_GET['measures'] : null;


        // Validate the input
        if (empty($user)) {
            jsonResponse(false, 'Нет ключа.');
        }
        if (empty($inn)) {
            jsonResponse(false, 'Не передан ИНН.');
        }


        $userdata = $db->getRow("SELECT id,username,isAdmin,region from users where `key`=?s", $user);
        $npdata = $db->getone("Select region from `meta` where `inn` = ?s", $inn);
        if (!empty($userdata)) {
            if (($userdata['isAdmin'] == 1) or ($userdata['region'] == $npdata)) {
                $currentTimestamp = date('Y-m-d H:i:s');
                $db->query("INSERT INTO `commissions`(`inn`, `com_date`, `com_events`, `action_date`) VALUES (?s, ?s, ?s, ?s)", $inn, $interactionDate, $commissonValue, $currentTimestamp);
                $db->query("INSERT INTO `events`(`inn`, `events`, `measures`, `action_date`) VALUES (?s, ?s, ?s, ?s)", $inn, $commissionResult, $measures, $currentTimestamp);
                $db->query("INSERT INTO `actions`(`user_id`, `action`, `inn`) VALUES (?i,'saveChanges',?s)", $userdata['id'], $inn);

                jsonResponse(true, 'Сохранено.');
            } else {
                jsonResponse(false, 'Неверный НП');
            }
        } else {
            jsonResponse(false, 'Не найден пользователь');
        }
    }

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
    /**
     * МУНИЦИПАЛЬНЫЕ ОБРАЗОВАНИЯ
     */
    if ($task == 'mo_get_regions') {
        $user = $_GET['user'] ?? null;

        if (empty($user)) {
            exit(json_encode(['success' => false, 'message' => 'Нет ключа.']));
        }

        $userdata = $db->getRow("SELECT id,username,isAdmin,region from users where `key`=?s", $user);
        if (!is_empty($userdata)) {
            if ($userdata['isAdmin'] == 1) {
                $regions = $db->getAll("SELECT DISTINCT region FROM mo_organisations order by region ASC");
                exit(json_encode(['success' => true, 'data' => $regions]));
            } else {
                exit(json_encode(['success' => false, 'message' => 'Нет возможности выбрать регион.']));
            }
        } else {
            exit(json_encode(['success' => false, 'message' => "Не найден пользователь."]));
        }
    }


    if ($task == 'mo_region_name') {
        $user = $_GET['user'] ?? null;

        $region = $_GET['region'] === "null" ? null : $_GET['region'];

        if (empty($user)) {
            jsonResponse(false, 'Нет ключа.');
        }

        $userdata = $db->getRow("SELECT id,username,isAdmin,region from users where `key`=?s", $user);
        if (!empty($userdata)) {

            if (empty($region)) {
                $regionUser = $db->getOne("Select region from users where `key`= ?s", $user);
            } else {
                $regionUser = $region;
            }

            $data = $db->getAll("SELECT 
                regionName 
            FROM 
                regions 
            WHERE
                regionCode = ?s", $regionUser);
            if (is_empty($data)) {
                jsonResponse(false, "Нет данных.");
            }
            jsonResponse(true, "", $data);
        }
    }

    if ($task == 'mo_table') {
        $user = $_GET['user'] ?? null;

        $region = $_GET['region'] === "null" ? null : $_GET['region'];

        if (empty($user)) {
            jsonResponse(false, 'Нет ключа.');
        }

        $userdata = $db->getRow("SELECT id,username,isAdmin,region from users where `key`=?s", $user);
        if (!empty($userdata)) {

            if (empty($region)) {
                $regionUser = $db->getOne("Select region from users where `key`= ?s", $user);
            } else {
                $regionUser = $region;
            }
            // Проверяем длину строки $regionUser
            //if (strlen($regionUser) == 4) {
                // Отрезаем два последних символа
            //    $regionUser = substr($regionUser, 0, -2);
            //}

            $data = $db->getAll("SELECT 
            mo_orgs.oktm,
            o.name,
            count(mo_orgs.inn) as moorgcnt,
            sum(avr_headcnt) as moempcntall,
            sum(empdebtall) as moempdebtall,
            sum(empdebtall) / sum(avr_headcnt) as percentdebt,
            sum(empsaldoall) as moempsaldoall
            from    
            (
            select
                mo.*,
                oktmo_tl as oktm,
                sum(me.emp_saldo) as empsaldoall,
                count(me.id) as empdebtall
                from
                    mo_organisations mo
                left join mo_employees me on
                    mo.inn = me.org_inn
                WHERE
                    region = ?s
                group by
                    mo.inn
                    ) as mo_orgs
                left join oktmo o on
                mo_orgs.oktm = o.code
                group by
                mo_orgs.oktm
             order by percentdebt, moempsaldoall", $regionUser);
            #d($regionUser);
            if (is_empty($data)) {
                jsonResponse(false, "Нет данных.");
            }
            jsonResponse(true, "", $data);
        } else {
            jsonResponse(false, "Не найден пользователь.");
        }
    }
    /**
     * TODO: закрыть возможность получать любые данные просто по ОКТМО
     */
    if ($task == 'oktmo_info') {
        $user = $_GET['user'] ?? null;
        $oktmo = $_GET['oktmo'] === "null" ? null : $_GET['oktmo'];

        if (is_empty($user)) {
            jsonResponse(false, 'Нет ключа.');
        }
        if (is_empty($oktmo)) {
            jsonResponse(false, 'Нет OKTMO.');
        }

        $userdata = $db->getRow("SELECT id,username,isAdmin,region from users where `key`=?s", $user);
        if (!is_empty($userdata)) {

/*
            $data = $db->getAll("select
            region,
            inn,
            address,
            name,
            #okt.name
            empsaldoall,
            empdebtall,
            org.avr_headcnt as empcntall
        from
            (
                select
                    mo.*,
                    oktmo_tl as oktm,
                    sum(me.emp_saldo) as empsaldoall,
                    count(me.id) as empdebtall
                from
                    mo_organisations mo
                    left join mo_employees me on mo.inn = me.org_inn
                group by
                    mo.inn
            ) as org
            where oktm = ?s", $oktmo);
*/

//Изменил sql-запрос. Можешь чекнуть разницу по времени

$data = $db->getAll("select
            region,
            inn,
            address,
            name,
            #okt.name
            empsaldoall,
            empdebtall,
            org.avr_headcnt as empcntall
        from
            ( select
				mo.*,
				sum(me.emp_saldo) as empsaldoall,
				count(me.id) as empdebtall 
                from
                (select
                    *
                from
                    mo_organisations
                    where oktmo_tl = ?s) as mo 
                    left join mo_employees me on mo.inn = me.org_inn
                group by
                    mo.inn
            ) as org", $oktmo);
           
		   
		   
            if (is_empty($data)) {
                jsonResponse(false, "Нет данных.");
            }
            jsonResponse(true, "", $data);
        } else {
            jsonResponse(false, "Не найден пользователь.");
        }
    }

    if ($task == 'mo_inn_info') {
        $user = $_GET['user'] ?? null;
        $inn = $_GET['inn'] === "null" ? null : $_GET['inn'];

        if (is_empty($user)) {
            jsonResponse(false, 'Нет ключа.');
        }
        if (is_empty($inn)) {
            jsonResponse(false, 'Нет OKTMO.');
        }

        $userdata = $db->getRow("SELECT id,username,isAdmin,region from users where `key`=?s", $user);
        if (!is_empty($userdata)) {

            $data = $db->getRow("SELECT * from `mo_organisations` where `inn`=?s", $inn);
            $data['employees'] = $db->getRow("SELECT count(*) as counter,sum(`emp_saldo`) as saldo FROM `mo_employees` where `org_inn`=?s", $inn);

            if (is_empty($data)) {
                jsonResponse(false, "Нет данных.");
            }
            jsonResponse(true, "", $data);
        } else {
            jsonResponse(false, "Не найден пользователь.");
        }
    }
}
