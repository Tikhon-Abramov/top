<?php
session_start();

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/k.phar';

header('Content-Type: application/json; charset=utf-8');

ini_set('display_errors', '0');
error_reporting(E_ALL);

register_shutdown_function(function () {
    $error = error_get_last();
    if ($error && in_array($error['type'], array(E_ERROR, E_PARSE, E_CORE_ERROR, E_COMPILE_ERROR), true)) {
        if (!headers_sent()) {
            http_response_code(500);
            header('Content-Type: application/json; charset=utf-8');
        }
        echo json_encode(array(
            'status' => 'error',
            'message' => 'Критическая PHP-ошибка в new_commissions_api.php: ' . $error['message']
        ), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    }
});

function ncRespond($data, $status = 200)
{
    http_response_code($status);
    echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}

function ncFail($message, $status = 400, $extra = array())
{
    ncRespond(array_merge(array('status' => 'error', 'message' => $message), $extra), $status);
}

function ncReq($key, $default = null)
{
    if (isset($_POST[$key])) {
        return $_POST[$key];
    }
    if (isset($_GET[$key])) {
        return $_GET[$key];
    }
    return $default;
}

function ncString($value)
{
    if ($value === null || is_array($value)) {
        return null;
    }
    $value = trim((string)$value);
    return $value === '' ? null : $value;
}

function ncRegion($value)
{
    $value = ncString($value);
    if ($value === null) {
        return null;
    }
    if ($value === 'Выбор региона' || $value === 'null' || $value === 'undefined') {
        return null;
    }
    return $value;
}

function ncInn($value)
{
    $value = preg_replace('/\D+/', '', (string)$value);
    return $value === '' ? null : $value;
}

function ncDecimal($value)
{
    if ($value === null || $value === '' || is_array($value)) {
        return null;
    }
    $value = str_replace(array("\xc2\xa0", ' ', ','), array('', '', '.'), trim((string)$value));
    return is_numeric($value) ? $value : null;
}

function ncInt($value)
{
    if ($value === null || $value === '' || is_array($value)) {
        return null;
    }
    $value = trim((string)$value);
    return preg_match('/^-?\d+$/', $value) ? (int)$value : null;
}

function ncBool($value)
{
    if (is_array($value) || $value === null || $value === '') {
        return 0;
    }
    return in_array((string)$value, array('1', 'true', 'on', 'yes', 'да'), true) ? 1 : 0;
}

function ncActivePeriodId($db)
{
    $period = ncInt(ncReq('period'));
    if ($period) {
        return $period;
    }
    $active = $db->getOne('SELECT `id` FROM `periods` WHERE `is_active` = 1 LIMIT 1');
    return $active ? (int)$active : 0;
}

function ncCurrentUser($db)
{
    $user = null;

    if (!empty($_SESSION['user_id'])) {
        $user = $db->getRow('SELECT `id`, `username`, `isAdmin`, `region` FROM `users` WHERE `id` = ?i LIMIT 1', (int)$_SESSION['user_id']);
    }

    if (!$user) {
        $key = ncString(ncReq('user'));
        if (!$key && !empty($_SESSION['top-debts']['key'])) {
            $key = $_SESSION['top-debts']['key'];
        }
        if ($key) {
            $user = $db->getRow('SELECT `id`, `username`, `isAdmin`, `region` FROM `users` WHERE `key` = ?s LIMIT 1', $key);
        }
    }

    if (!$user && !empty($_SESSION['top-debts']['id'])) {
        $user = $db->getRow('SELECT `id`, `username`, `isAdmin`, `region` FROM `users` WHERE `id` = ?i LIMIT 1', (int)$_SESSION['top-debts']['id']);
    }

    if (!$user) {
        ncFail('Сессия не найдена. Авторизуйтесь заново.', 401);
    }

    return $user;
}

function ncUserRegion($user)
{
    $region = isset($user['region']) ? ncRegion($user['region']) : null;
    if (!$region) {
        ncFail('У пользователя не указан регион. Сохранение и просмотр новой таблицы невозможны.', 403);
    }
    return $region;
}

function ncSelectedRegion($user)
{
    // В новой таблице регион всегда берётся из карточки текущего пользователя.
    // Переданный с фронта region и выбор региона администратором намеренно игнорируются,
    // чтобы запись была привязана к региону создателя и была видна только этому региону.
    return ncUserRegion($user);
}

function ncSameRegion($a, $b)
{
    return ltrim((string)$a, '0') === ltrim((string)$b, '0');
}

function ncEnsureCanUseInn($db, $user, $inn, $period, $region = null)
{
    $userRegion = ncUserRegion($user);

    $row = $db->getRow('SELECT `inn`, `region` FROM `new_meta` WHERE `inn` = ?s AND `period` = ?i LIMIT 1', $inn, (int)$period);
    if ($row && !ncSameRegion($row['region'], $userRegion)) {
        ncFail('Нет доступа к записи другого региона.', 403);
    }

    if ($region !== null && !ncSameRegion($region, $userRegion)) {
        ncFail('Новая запись может быть создана только в регионе текущего пользователя.', 403);
    }

    return true;
}

function ncLogAction($db, $userId, $action, $inn, $period)
{
    $db->query(
        'INSERT INTO `new_actions` (`date`, `user_id`, `action`, `inn`, `period`) VALUES (NOW(), ?i, ?s, ?s, ?i)',
        (int)$userId,
        $action,
        (string)$inn,
        (int)$period
    );
}

function ncSaldoRows($db, $inn, $period)
{
    $rows = $db->getAll(
        'SELECT `sum_date`, `saldo`, `knsum` FROM `new_saldo` WHERE `inn` = ?s AND `period` = ?i ORDER BY `sum_date` DESC, `id` DESC LIMIT 7',
        $inn,
        (int)$period
    );

    $result = array();
    for ($i = 0; $i < 7; $i++) {
        $row = isset($rows[$i]) ? $rows[$i] : null;
        $result['sum_date_' . ($i + 1)] = $row ? $row['sum_date'] : null;
        $result['saldo_' . ($i + 1)] = $row ? $row['saldo'] : null;
        $result['knsum_' . ($i + 1)] = $row ? $row['knsum'] : null;
    }

    return $result;
}

function ncHydrateRow($db, $metaRow, $period)
{
    $inn = $metaRow['inn'];
    $saldo = ncSaldoRows($db, $inn, $period);
    $commission = $db->getRow('SELECT * FROM `new_commissions` WHERE `inn` = ?s AND `period` = ?i ORDER BY `action_date` DESC, `id` DESC LIMIT 1', $inn, (int)$period);
    $event = $db->getRow('SELECT * FROM `new_events` WHERE `inn` = ?s AND `period` = ?i ORDER BY `action_date` DESC, `id` DESC LIMIT 1', $inn, (int)$period);
    $files = $db->getOne('SELECT COUNT(*) FROM `new_files` WHERE `inn` = ?s AND `period` = ?i', $inn, (int)$period);
    $summary = $db->getRow('SELECT `workers_count`, `workers_debt` FROM `new_employees_summary` WHERE `inn` = ?s AND `period` = ?i LIMIT 1', $inn, (int)$period);

    if (!$summary) {
        $summary = $db->getRow(
            'SELECT COUNT(*) AS `workers_count`, SUM(`emp_saldo`) AS `workers_debt` FROM `new_employees` WHERE `org_inn` = ?s AND `period` = ?i',
            $inn,
            (int)$period
        );
    }

    return array_merge($metaRow, $saldo, array(
        'com_date' => $commission ? $commission['com_date'] : null,
        'com_events' => $commission ? $commission['com_events'] : null,
        'com_action_date' => $commission ? $commission['action_date'] : null,
        'comment' => $commission ? $commission['comment'] : null,
        'events' => $event ? $event['events'] : null,
        'measures' => $event ? $event['measures'] : null,
        'administration' => $event ? $event['administration'] : null,
        'event_action_date' => $event ? $event['action_date'] : null,
        'file_count' => (int)$files,
        'workersWithDebt' => $summary && $summary['workers_count'] !== null ? (int)$summary['workers_count'] : 0,
        'total_emp_saldo' => $summary && $summary['workers_debt'] !== null ? $summary['workers_debt'] : 0,
    ));
}

function ncListRows($db)
{
    $user = ncCurrentUser($db);
    $period = ncActivePeriodId($db);
    if (!$period) {
        ncFail('Не найден активный период.', 400);
    }

    $region = ncSelectedRegion($user);
    $search = ncString(ncReq('search'));
    $offset = max(0, (int)ncReq('offset', 0));
    $limit = min(500, max(1, (int)ncReq('limit', 100)));

    $where = '`period` = ?i';
    $params = array($period);

    if ($region) {
        $where .= ' AND `region` = ?s';
        $params[] = $region;
    }

    if ($search) {
        $where .= ' AND (`inn` LIKE ?s OR `name` LIKE ?s OR `kno` LIKE ?s OR `address` LIKE ?s OR `oktmo` LIKE ?s)';
        $like = '%' . $search . '%';
        $params[] = $like;
        $params[] = $like;
        $params[] = $like;
        $params[] = $like;
        $params[] = $like;
    }

    $sql = 'SELECT * FROM `new_meta` WHERE ' . $where . ' ORDER BY `id` DESC LIMIT ' . $limit . ' OFFSET ' . $offset;
    array_unshift($params, $sql);
    $rows = call_user_func_array(array($db, 'getAll'), $params);

    $result = array();
    foreach ($rows as $row) {
        $result[] = ncHydrateRow($db, $row, $period);
    }

    ncRespond(array('status' => 'success', 'data' => $result, 'period' => $period, 'mode' => 'new', 'region_scope' => $region));
}

function ncGetFiles($db, $inn, $period)
{
    return $db->getAll(
        'SELECT `id`, `uploaded_at`, `original_filename`, `new_filename` FROM `new_files` WHERE `inn` = ?s AND `period` = ?i ORDER BY `uploaded_at` DESC, `id` DESC',
        $inn,
        (int)$period
    );
}

function ncGetInfo($db)
{
    $user = ncCurrentUser($db);
    $period = ncActivePeriodId($db);
    $inn = ncInn(ncReq('inn'));
    if (!$inn) {
        ncFail('ИНН не указан.', 400);
    }

    ncEnsureCanUseInn($db, $user, $inn, $period);

    $meta = $db->getRow('SELECT * FROM `new_meta` WHERE `inn` = ?s AND `period` = ?i LIMIT 1', $inn, (int)$period);
    if (!$meta) {
        ncFail('Запись не найдена в новой таблице.', 404);
    }

    if ((int)$user['isAdmin'] !== 1 && !ncSameRegion($meta['region'], $user['region'])) {
        ncFail('Нет доступа к записи другого региона.', 403);
    }

    $row = ncHydrateRow($db, $meta, $period);
    $row['property'] = $db->getRow('SELECT * FROM `new_property` WHERE `inn` = ?s AND `period` = ?i LIMIT 1', $inn, (int)$period);
    $row['measure_info'] = $db->getRow('SELECT * FROM `new_measures` WHERE `inn` = ?s AND `period` = ?i LIMIT 1', $inn, (int)$period);
    $row['employees_summary'] = $db->getRow('SELECT * FROM `new_employees_summary` WHERE `inn` = ?s AND `period` = ?i LIMIT 1', $inn, (int)$period);
    $row['region_scope'] = ncUserRegion($user);
    $row['files'] = ncGetFiles($db, $inn, $period);

    $okvedCode = ncString($meta['okved']);
    if ($okvedCode) {
        $row['okved_info'] = $db->getRow('SELECT * FROM `okved` WHERE `code` = ?s LIMIT 1', $okvedCode);
    }

    ncRespond(array('status' => 'success', 'data' => $row));
}

function ncCollectSaldoInput()
{
    $dates = ncReq('saldo_date', ncReq('sum_date', array()));
    $saldos = ncReq('saldo_value', ncReq('saldo', array()));
    $knsums = ncReq('knsum_value', ncReq('knsum', array()));

    if (!is_array($dates)) {
        $dates = array($dates);
    }
    if (!is_array($saldos)) {
        $saldos = array($saldos);
    }
    if (!is_array($knsums)) {
        $knsums = array($knsums);
    }

    $rows = array();
    for ($i = 0; $i < 7; $i++) {
        $date = isset($dates[$i]) ? ncString($dates[$i]) : null;
        $saldo = isset($saldos[$i]) ? ncDecimal($saldos[$i]) : null;
        $knsum = isset($knsums[$i]) ? ncDecimal($knsums[$i]) : null;

        if ($date || $saldo !== null || $knsum !== null) {
            if (!$date || !preg_match('/^\d{4}-\d{2}-\d{2}$/', $date)) {
                ncFail('Проверьте даты сальдо.', 400);
            }
            $rows[] = array(
                'sum_date' => $date,
                'saldo' => $saldo === null ? 0 : $saldo,
                'knsum' => $knsum === null ? 0 : $knsum,
            );
        }
    }

    return $rows;
}

function ncUpsertProperty($db, $inn, $period)
{
    $countTransport = ncInt(ncReq('count_transport'));
    $countGround = ncInt(ncReq('count_ground'));
    $countNedvizh = ncInt(ncReq('count_nedvizh'));

    $exists = $db->getOne('SELECT `id` FROM `new_property` WHERE `inn` = ?s AND `period` = ?i LIMIT 1', $inn, (int)$period);
    if ($exists) {
        $db->query(
            'UPDATE `new_property` SET `count_transport` = ?i, `count_ground` = ?i, `count_nedvizh` = ?i WHERE `id` = ?i',
            (int)$countTransport,
            (int)$countGround,
            (int)$countNedvizh,
            (int)$exists
        );
    } else {
        $db->query(
            'INSERT INTO `new_property` (`inn`, `count_transport`, `count_ground`, `count_nedvizh`, `period`) VALUES (?s, ?i, ?i, ?i, ?i)',
            $inn,
            (int)$countTransport,
            (int)$countGround,
            (int)$countNedvizh,
            (int)$period
        );
    }
}

function ncUpsertMeasures($db, $inn, $period)
{
    $isRequirement = ncBool(ncReq('is_requirement'));
    $isResult46 = ncBool(ncReq('is_result_46'));
    $resolution47Count = ncInt(ncReq('resolution_47_count'));
    $resolution47Debt = ncDecimal(ncReq('resolution_47_debt'));
    $zvspCount = ncInt(ncReq('zvsp_count'));
    $zvspDebt = ncDecimal(ncReq('zvsp_debt'));

    $exists = $db->getOne('SELECT `id` FROM `new_measures` WHERE `inn` = ?s AND `period` = ?i LIMIT 1', $inn, (int)$period);
    if ($exists) {
        $db->query(
            'UPDATE `new_measures` SET `is_requirement` = ?i, `is_result_46` = ?i, `resolution_47_count` = ?i, `resolution_47_debt` = ?s, `zvsp_count` = ?i, `zvsp_debt` = ?s WHERE `id` = ?i',
            (int)$isRequirement,
            (int)$isResult46,
            (int)$resolution47Count,
            $resolution47Debt === null ? 0 : $resolution47Debt,
            (int)$zvspCount,
            $zvspDebt === null ? 0 : $zvspDebt,
            (int)$exists
        );
    } else {
        $db->query(
            'INSERT INTO `new_measures` (`inn`, `is_requirement`, `is_result_46`, `resolution_47_count`, `resolution_47_debt`, `zvsp_count`, `zvsp_debt`, `period`) VALUES (?s, ?i, ?i, ?i, ?s, ?i, ?s, ?i)',
            $inn,
            (int)$isRequirement,
            (int)$isResult46,
            (int)$resolution47Count,
            $resolution47Debt === null ? 0 : $resolution47Debt,
            (int)$zvspCount,
            $zvspDebt === null ? 0 : $zvspDebt,
            (int)$period
        );
    }
}

function ncUpsertEmployeesSummary($db, $inn, $period)
{
    $workersCount = ncInt(ncReq('workers_count', ncReq('workersWithDebt')));
    $workersDebt = ncDecimal(ncReq('workers_debt', ncReq('total_emp_saldo')));

    $exists = $db->getOne('SELECT `id` FROM `new_employees_summary` WHERE `inn` = ?s AND `period` = ?i LIMIT 1', $inn, (int)$period);
    if ($exists) {
        $db->query(
            'UPDATE `new_employees_summary` SET `workers_count` = ?i, `workers_debt` = ?s WHERE `id` = ?i',
            (int)$workersCount,
            $workersDebt === null ? 0 : $workersDebt,
            (int)$exists
        );
    } else {
        $db->query(
            'INSERT INTO `new_employees_summary` (`inn`, `workers_count`, `workers_debt`, `period`) VALUES (?s, ?i, ?s, ?i)',
            $inn,
            (int)$workersCount,
            $workersDebt === null ? 0 : $workersDebt,
            (int)$period
        );
    }
}

function ncSaveProtocolFileIfExists($db, $inn, $period, $region)
{
    if (empty($_FILES['protocol_file']) || empty($_FILES['protocol_file']['tmp_name'])) {
        return null;
    }

    $file = $_FILES['protocol_file'];
    if (!empty($file['error'])) {
        ncFail('Ошибка загрузки файла протокола. Код: ' . (int)$file['error'], 400);
    }

    if ((int)$file['size'] > 10 * 1024 * 1024) {
        ncFail('Файл протокола больше 10 МБ.', 400);
    }

    $originalName = basename($file['name']);
    $ext = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));
    if ($ext !== 'pdf') {
        ncFail('Можно загрузить только PDF-файл протокола.', 400);
    }

    $periodRow = $db->getRow('SELECT `quartal`, `year` FROM `periods` WHERE `id` = ?i LIMIT 1', (int)$period);
    $periodFolder = $periodRow ? ($periodRow['quartal'] . '-' . $periodRow['year']) : ('period-' . (int)$period);
    $regionFolder = $region ? (string)$region : 'common';
    $uploadDir = __DIR__ . '/uploads/' . $periodFolder . '/' . $regionFolder;

    if (!is_dir($uploadDir) && !mkdir($uploadDir, 0775, true)) {
        ncFail('Не удалось создать папку для загрузки протокола.', 500);
    }

    $newName = 'new_' . $inn . '_' . date('YmdHis') . '_' . bin2hex(random_bytes(4)) . '.pdf';
    $target = $uploadDir . '/' . $newName;

    if (!move_uploaded_file($file['tmp_name'], $target)) {
        ncFail('Не удалось сохранить файл протокола.', 500);
    }

    $db->query(
        'INSERT INTO `new_files` (`uploaded_at`, `original_filename`, `new_filename`, `inn`, `period`) VALUES (NOW(), ?s, ?s, ?s, ?i)',
        $originalName,
        $newName,
        $inn,
        (int)$period
    );

    return $newName;
}

function ncSaveRow($db, $isUpdate)
{
    $user = ncCurrentUser($db);
    $period = ncActivePeriodId($db);
    if (!$period) {
        ncFail('Выберите квартал.', 400);
    }

    $inn = ncInn(ncReq('inn'));
    if (!$inn || !preg_match('/^\d{10}(\d{2})?$/', $inn)) {
        ncFail('Укажите корректный ИНН.', 400);
    }

    $oldInn = ncInn(ncReq('original_inn', $inn));
    $region = ncUserRegion($user);
    if (!$region) {
        ncFail('Не удалось определить регион. Выберите регион перед сохранением записи.', 400);
    }

    ncEnsureCanUseInn($db, $user, $oldInn, $period, $region);

    $name = ncString(ncReq('name'));
    if (!$name) {
        ncFail('Наименование обязательно.', 400);
    }

    $exists = $db->getRow('SELECT `inn`, `region` FROM `new_meta` WHERE `inn` = ?s AND `period` = ?i LIMIT 1', $oldInn, (int)$period);
    if (!$isUpdate && $exists) {
        ncFail('Такая новая запись уже существует в выбранном периоде.', 409);
    }
    if ($isUpdate && !$exists) {
        ncFail('Запись для редактирования не найдена.', 404);
    }
    if ($isUpdate && $oldInn !== $inn) {
        $duplicate = $db->getOne('SELECT `id` FROM `new_meta` WHERE `inn` = ?s AND `period` = ?i LIMIT 1', $inn, (int)$period);
        if ($duplicate) {
            ncFail('Нельзя изменить ИНН: запись с таким ИНН уже есть в новой таблице за выбранный период.', 409);
        }
    }

    $meta = array(
        'name' => $name,
        'region' => $region,
        'kno' => ncString(ncReq('kno')),
        'okved' => ncString(ncReq('okved')),
        'avr_headcnt_2024' => ncInt(ncReq('avr_headcnt_2024')),
        'avr_headcnt' => ncInt(ncReq('avr_headcnt')),
        'avr_headcnt_prev_year' => ncInt(ncReq('avr_headcnt_prev_year')),
        'avr_headcnt_prev_prev_year' => ncInt(ncReq('avr_headcnt_prev_prev_year')),
        'revenue_current_2024' => ncDecimal(ncReq('revenue_current_2024')),
        'revenue' => ncDecimal(ncReq('revenue')),
        'revenue_prev_year' => ncDecimal(ncReq('revenue_prev_year')),
        'revenue_prev_prev_year' => ncDecimal(ncReq('revenue_prev_prev_year')),
        'address' => ncString(ncReq('address')),
        'oktmo' => ncString(ncReq('oktmo')),
    );

    $db->query('START TRANSACTION');
    try {
        if ($isUpdate) {
            $db->query(
                'UPDATE `new_meta` SET `inn` = ?s, `name` = ?s, `region` = ?s, `kno` = ?s, `okved` = ?s, `avr_headcnt_2024` = ?i, `avr_headcnt` = ?i, `avr_headcnt_prev_year` = ?i, `avr_headcnt_prev_prev_year` = ?i, `revenue_current_2024` = ?s, `revenue` = ?s, `revenue_prev_year` = ?s, `revenue_prev_prev_year` = ?s, `address` = ?s, `oktmo` = ?s, `updated_by_user_id` = ?i, `updated_at` = NOW() WHERE `inn` = ?s AND `period` = ?i',
                $inn,
                $meta['name'],
                $meta['region'],
                $meta['kno'],
                $meta['okved'],
                (int)$meta['avr_headcnt_2024'],
                (int)$meta['avr_headcnt'],
                (int)$meta['avr_headcnt_prev_year'],
                (int)$meta['avr_headcnt_prev_prev_year'],
                $meta['revenue_current_2024'],
                $meta['revenue'],
                $meta['revenue_prev_year'],
                $meta['revenue_prev_prev_year'],
                $meta['address'],
                $meta['oktmo'],
                (int)$user['id'],
                $oldInn,
                (int)$period
            );

            if ($oldInn !== $inn) {
                foreach (array('new_saldo', 'new_commissions', 'new_events', 'new_files', 'new_property', 'new_measures') as $table) {
                    $db->query('UPDATE `' . $table . '` SET `inn` = ?s WHERE `inn` = ?s AND `period` = ?i', $inn, $oldInn, (int)$period);
                }
                $db->query('UPDATE `new_employees_summary` SET `inn` = ?s WHERE `inn` = ?s AND `period` = ?i', $inn, $oldInn, (int)$period);
                $db->query('UPDATE `new_employees` SET `org_inn` = ?s WHERE `org_inn` = ?s AND `period` = ?i', $inn, $oldInn, (int)$period);
            }
        } else {
            $db->query(
                'INSERT INTO `new_meta` (`inn`, `name`, `region`, `kno`, `okved`, `avr_headcnt_2024`, `avr_headcnt`, `avr_headcnt_prev_year`, `avr_headcnt_prev_prev_year`, `revenue_current_2024`, `revenue`, `revenue_prev_year`, `revenue_prev_prev_year`, `address`, `oktmo`, `period`, `created_by_user_id`, `created_at`, `updated_by_user_id`, `updated_at`) VALUES (?s, ?s, ?s, ?s, ?s, ?i, ?i, ?i, ?i, ?s, ?s, ?s, ?s, ?s, ?s, ?i, ?i, NOW(), ?i, NOW())',
                $inn,
                $meta['name'],
                $meta['region'],
                $meta['kno'],
                $meta['okved'],
                (int)$meta['avr_headcnt_2024'],
                (int)$meta['avr_headcnt'],
                (int)$meta['avr_headcnt_prev_year'],
                (int)$meta['avr_headcnt_prev_prev_year'],
                $meta['revenue_current_2024'],
                $meta['revenue'],
                $meta['revenue_prev_year'],
                $meta['revenue_prev_prev_year'],
                $meta['address'],
                $meta['oktmo'],
                (int)$period,
                (int)$user['id'],
                (int)$user['id']
            );
        }

        $db->query('DELETE FROM `new_saldo` WHERE `inn` = ?s AND `period` = ?i', $inn, (int)$period);
        foreach (ncCollectSaldoInput() as $saldoRow) {
            $db->query(
                'INSERT INTO `new_saldo` (`inn`, `saldo`, `knsum`, `sum_date`, `period`) VALUES (?s, ?s, ?s, ?s, ?i)',
                $inn,
                $saldoRow['saldo'],
                $saldoRow['knsum'],
                $saldoRow['sum_date'],
                (int)$period
            );
        }

        ncUpsertProperty($db, $inn, $period);
        ncUpsertMeasures($db, $inn, $period);
        ncUpsertEmployeesSummary($db, $inn, $period);

        $db->query(
            'INSERT INTO `new_commissions` (`inn`, `com_date`, `com_events`, `action_date`, `comment`, `period`) VALUES (?s, ?s, ?s, NOW(), ?s, ?i)',
            $inn,
            ncString(ncReq('interactionDate', ncReq('com_date'))),
            ncString(ncReq('commissonValue', ncReq('com_events'))),
            ncString(ncReq('commissionComment', ncReq('comment'))),
            (int)$period
        );

        $db->query(
            'INSERT INTO `new_events` (`inn`, `events`, `measures`, `administration`, `action_date`, `period`) VALUES (?s, ?s, ?i, ?i, NOW(), ?i)',
            $inn,
            ncString(ncReq('commissionResult', ncReq('events'))),
            ncBool(ncReq('measures')),
            ncBool(ncReq('administration')),
            (int)$period
        );

        ncSaveProtocolFileIfExists($db, $inn, $period, $region);
        ncLogAction($db, $user['id'], $isUpdate ? 'updateNewCommission' : 'createNewCommission', $inn, $period);

        $db->query('COMMIT');
    } catch (Throwable $e) {
        $db->query('ROLLBACK');
        ncFail('Ошибка сохранения записи: ' . $e->getMessage(), 500);
    }

    ncRespond(array('status' => 'success', 'message' => $isUpdate ? 'Запись обновлена.' : 'Запись добавлена.', 'inn' => $inn, 'period' => $period));
}

function ncDeleteRow($db)
{
    $user = ncCurrentUser($db);
    $period = ncActivePeriodId($db);
    $inn = ncInn(ncReq('inn'));
    if (!$inn) {
        ncFail('ИНН не указан.', 400);
    }

    ncEnsureCanUseInn($db, $user, $inn, $period);

    $db->query('START TRANSACTION');
    try {
        foreach (array('new_meta', 'new_saldo', 'new_commissions', 'new_events', 'new_files', 'new_property', 'new_measures', 'new_employees_summary') as $table) {
            $db->query('DELETE FROM `' . $table . '` WHERE `inn` = ?s AND `period` = ?i', $inn, (int)$period);
        }
        $db->query('DELETE FROM `new_employees` WHERE `org_inn` = ?s AND `period` = ?i', $inn, (int)$period);
        ncLogAction($db, $user['id'], 'deleteNewCommission', $inn, $period);
        $db->query('COMMIT');
    } catch (Throwable $e) {
        $db->query('ROLLBACK');
        ncFail('Ошибка удаления записи: ' . $e->getMessage(), 500);
    }

    ncRespond(array('status' => 'success', 'message' => 'Запись удалена.'));
}


function ncTableExists($db, $tableName)
{
    $tableName = preg_replace('/[^a-zA-Z0-9_]/', '', (string)$tableName);
    if ($tableName === '') {
        return false;
    }

    try {
        $row = $db->getRow('SHOW TABLES LIKE ?s', $tableName);
        return (bool)$row;
    } catch (Throwable $e) {
        return false;
    }
}

function ncGeneratedPeriodDates($db, $period)
{
    $p = $db->getRow('SELECT `quartal_start`, `quartal_end`, `quartal`, `year` FROM `periods` WHERE `id` = ?i LIMIT 1', (int)$period);
    if (!$p || !$p['quartal_start'] || !$p['quartal_end']) {
        return array();
    }

    $start = new DateTime($p['quartal_start']);
    $end = new DateTime($p['quartal_end']);
    $dates = array();
    $monthCursor = new DateTime($start->format('Y-m-01'));
    $lastMonth = new DateTime($end->format('Y-m-01'));

    while ($monthCursor <= $lastMonth) {
        foreach (array(1, 26) as $day) {
            $date = DateTime::createFromFormat('Y-m-d', $monthCursor->format('Y-m-') . str_pad((string)$day, 2, '0', STR_PAD_LEFT));
            if ($date && $date >= $start && $date <= $end) {
                $dates[$date->format('Y-m-d')] = $date->format('Y-m-d');
            }
        }
        $monthCursor->modify('+1 month');
    }

    if ($end->format('m-d') === '12-31') {
        $dates[$end->format('Y-m-d')] = $end->format('Y-m-d');
    }

    rsort($dates);
    return array_slice(array_values($dates), 0, 7);
}

function ncPeriodDates($db)
{
    $period = ncActivePeriodId($db);
    if (!$period) {
        ncRespond(array('status' => 'success', 'data' => array(), 'period' => 0, 'warning' => 'Период не найден.'));
    }

    $dates = array();

    try {
        if (ncTableExists($db, 'period_dates')) {
            $rows = $db->getAll('SELECT `value_date` FROM `period_dates` WHERE `period_id` = ?i AND `is_active` = 1 ORDER BY `value_date` DESC LIMIT 7', (int)$period);
            foreach ($rows as $row) {
                if (!empty($row['value_date'])) {
                    $dates[] = $row['value_date'];
                }
            }
        }
    } catch (Throwable $e) {
        $dates = array();
    }

    if (!$dates) {
        try {
            $dates = ncGeneratedPeriodDates($db, $period);
        } catch (Throwable $e) {
            $dates = array();
        }
    }

    ncRespond(array('status' => 'success', 'data' => array_values($dates), 'period' => $period));
}

function ncActionsList($db)
{
    $user = ncCurrentUser($db);
    $period = ncActivePeriodId($db);
    $inn = ncInn(ncReq('inn'));
    if (!$inn) {
        ncFail('ИНН не указан.', 400);
    }

    ncEnsureCanUseInn($db, $user, $inn, $period);
    $rows = $db->getAll(
        'SELECT a.`date`, a.`action`, u.`username` FROM `new_actions` a LEFT JOIN `users` u ON u.`id` = a.`user_id` WHERE a.`inn` = ?s AND a.`period` = ?i ORDER BY a.`date` DESC, a.`id` DESC LIMIT 100',
        $inn,
        (int)$period
    );

    ncRespond(array('status' => 'success', 'data' => $rows));
}

if (!isset($db)) {
    ncFail('Подключение к БД не инициализировано.', 500);
}

$task = ncReq('task', 'table');

try {
    switch ($task) {
        case 'table':
        case 'new_table':
            ncListRows($db);
            break;
        case 'getinfo':
        case 'new_getinfo':
            ncGetInfo($db);
            break;
        case 'create':
        case 'new_create':
            ncSaveRow($db, false);
            break;
        case 'update':
        case 'new_update':
            ncSaveRow($db, true);
            break;
        case 'delete':
        case 'new_delete':
            ncDeleteRow($db);
            break;
        case 'period_dates':
            ncPeriodDates($db);
            break;
        case 'get_actions':
            ncActionsList($db);
            break;
        default:
            ncFail('Неизвестная задача API: ' . $task, 404);
    }
} catch (Throwable $e) {
    ncFail('Ошибка API новой таблицы: ' . $e->getMessage(), 500);
}
