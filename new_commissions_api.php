<?php
session_start();

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/k.phar';

header('Content-Type: application/json; charset=utf-8');

function newCommissionsRespond($data, $status = 200)
{
    http_response_code($status);
    echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}

function newCommissionsFail($message, $status = 400, $extra = array())
{
    newCommissionsRespond(array_merge(array('status' => 'error', 'message' => $message), $extra), $status);
}

function req($key, $default = null)
{
    if (isset($_POST[$key])) {
        return $_POST[$key];
    }
    if (isset($_GET[$key])) {
        return $_GET[$key];
    }
    return $default;
}

function cleanString($value)
{
    if ($value === null || is_array($value)) {
        return null;
    }
    $value = trim((string)$value);
    return $value === '' ? null : $value;
}

function cleanInn($value)
{
    $value = preg_replace('/\D+/', '', (string)$value);
    return $value === '' ? null : $value;
}

function cleanDecimal($value)
{
    if ($value === null || $value === '' || is_array($value)) {
        return null;
    }
    $value = str_replace(array(' ', ','), array('', '.'), trim((string)$value));
    return is_numeric($value) ? $value : null;
}

function cleanInt($value)
{
    if ($value === null || $value === '' || is_array($value)) {
        return null;
    }
    return (int)$value;
}

function cleanBool($value)
{
    if (is_array($value)) {
        return 0;
    }
    return in_array((string)$value, array('1', 'true', 'on', 'yes', 'да'), true) ? 1 : 0;
}

function activePeriodId($db)
{
    $period = cleanInt(req('period'));
    if ($period) {
        return $period;
    }
    $active = $db->getOne('SELECT `id` FROM `periods` WHERE `is_active` = 1 LIMIT 1');
    return $active ? (int)$active : 0;
}

function currentUser($db)
{
    if (empty($_SESSION['user_id'])) {
        newCommissionsFail('Сессия не найдена. Авторизуйтесь заново.', 401);
    }

    $user = $db->getRow('SELECT `id`, `username`, `isAdmin`, `region` FROM `users` WHERE `id` = ?i LIMIT 1', (int)$_SESSION['user_id']);
    if (!$user) {
        newCommissionsFail('Пользователь не найден.', 401);
    }

    return $user;
}

function selectedRegion($db, $user)
{
    $region = cleanInt(req('region'));
    if ((int)$user['isAdmin'] === 1) {
        return $region ?: null;
    }
    return cleanInt($user['region']);
}

function ensureCanUseInn($db, $user, $inn, $period, $region = null)
{
    if ((int)$user['isAdmin'] === 1) {
        return true;
    }

    $userRegion = cleanInt($user['region']);
    $row = $db->getRow('SELECT `inn`, `region` FROM `new_meta` WHERE `inn` = ?s AND `period` = ?i LIMIT 1', $inn, $period);
    if ($row && (int)$row['region'] !== $userRegion) {
        newCommissionsFail('Нет доступа к записи другого региона.', 403);
    }

    if ($region !== null && (int)$region !== $userRegion) {
        newCommissionsFail('Нельзя создать запись для другого региона.', 403);
    }

    return true;
}

function logNewAction($db, $userId, $action, $inn, $period)
{
    $db->query(
        'INSERT INTO `new_actions` (`date`, `user_id`, `action`, `inn`, `period`) VALUES (NOW(), ?i, ?s, ?s, ?i)',
        (int)$userId,
        $action,
        (string)$inn,
        (int)$period
    );
}

function formatSaldoRows($db, $inn, $period)
{
    $rows = $db->getAll(
        'SELECT `sum_date`, `saldo`, `knsum` FROM `new_saldo` WHERE `inn` = ?s AND `period` = ?i ORDER BY `sum_date` ASC, `id` ASC LIMIT 7',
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

function hydrateRow($db, $metaRow, $period)
{
    $inn = $metaRow['inn'];
    $saldo = formatSaldoRows($db, $inn, $period);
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
        'com_id' => $commission ? $commission['id'] : null,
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

function listRows($db)
{
    $user = currentUser($db);
    $period = activePeriodId($db);
    if (!$period) {
        newCommissionsFail('Не найден активный период.', 400);
    }

    $region = selectedRegion($db, $user);
    $search = cleanString(req('search'));
    $offset = max(0, (int)req('offset', 0));
    $limit = min(500, max(1, (int)req('limit', 100)));

    $where = '`period` = ?i';
    $params = array($period);

    if ($region) {
        $where .= ' AND `region` = ?i';
        $params[] = $region;
    }

    if ($search) {
        $where .= ' AND (`inn` LIKE ?s OR `name` LIKE ?s OR `kno` LIKE ?s OR `address` LIKE ?s)';
        $like = '%' . $search . '%';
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
        $result[] = hydrateRow($db, $row, $period);
    }

    newCommissionsRespond(array('status' => 'success', 'data' => $result, 'period' => $period, 'mode' => 'new'));
}

function getFiles($db, $inn, $period)
{
    return $db->getAll(
        'SELECT `id`, `uploaded_at`, `original_filename`, `new_filename` FROM `new_files` WHERE `inn` = ?s AND `period` = ?i ORDER BY `uploaded_at` DESC, `id` DESC',
        $inn,
        (int)$period
    );
}

function getInfo($db)
{
    $user = currentUser($db);
    $period = activePeriodId($db);
    $inn = cleanInn(req('inn'));
    if (!$inn) {
        newCommissionsFail('ИНН не указан.', 400);
    }

    ensureCanUseInn($db, $user, $inn, $period);

    $meta = $db->getRow('SELECT * FROM `new_meta` WHERE `inn` = ?s AND `period` = ?i LIMIT 1', $inn, (int)$period);
    if (!$meta) {
        newCommissionsFail('Запись не найдена в новой таблице.', 404);
    }

    if ((int)$user['isAdmin'] !== 1 && (int)$meta['region'] !== (int)$user['region']) {
        newCommissionsFail('Нет доступа к записи другого региона.', 403);
    }

    $row = hydrateRow($db, $meta, $period);
    $row['property'] = $db->getRow('SELECT * FROM `new_property` WHERE `inn` = ?s AND `period` = ?i LIMIT 1', $inn, (int)$period);
    $row['measure_info'] = $db->getRow('SELECT * FROM `new_measures` WHERE `inn` = ?s AND `period` = ?i LIMIT 1', $inn, (int)$period);
    $row['employees_summary'] = $db->getRow('SELECT * FROM `new_employees_summary` WHERE `inn` = ?s AND `period` = ?i LIMIT 1', $inn, (int)$period);
    $row['files'] = getFiles($db, $inn, $period);

    $okvedCode = cleanString($meta['okved']);
    if ($okvedCode) {
        $row['okved_info'] = $db->getRow('SELECT * FROM `okved` WHERE `code` = ?s LIMIT 1', $okvedCode);
    }

    newCommissionsRespond(array('status' => 'success', 'data' => $row));
}

function collectSaldoInput()
{
    $dates = req('sum_date', array());
    $saldos = req('saldo', array());
    $knsums = req('knsum', array());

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
        $date = isset($dates[$i]) ? cleanString($dates[$i]) : null;
        $saldo = isset($saldos[$i]) ? cleanDecimal($saldos[$i]) : null;
        $knsum = isset($knsums[$i]) ? cleanDecimal($knsums[$i]) : null;

        if ($date || $saldo !== null || $knsum !== null) {
            $rows[] = array(
                'sum_date' => $date,
                'saldo' => $saldo,
                'knsum' => $knsum,
            );
        }
    }

    return $rows;
}

function upsertProperty($db, $inn, $period)
{
    $countTransport = cleanInt(req('count_transport'));
    $countGround = cleanInt(req('count_ground'));
    $countNedvizh = cleanInt(req('count_nedvizh'));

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

function upsertMeasures($db, $inn, $period)
{
    $isRequirement = cleanBool(req('is_requirement'));
    $isResult46 = cleanBool(req('is_result_46'));
    $resolution47Count = cleanInt(req('resolution_47_count'));
    $resolution47Debt = cleanDecimal(req('resolution_47_debt'));
    $zvspCount = cleanInt(req('zvsp_count'));
    $zvspDebt = cleanDecimal(req('zvsp_debt'));

    $exists = $db->getOne('SELECT `id` FROM `new_measures` WHERE `inn` = ?s AND `period` = ?i LIMIT 1', $inn, (int)$period);
    if ($exists) {
        $db->query(
            'UPDATE `new_measures` SET `is_requirement` = ?i, `is_result_46` = ?i, `resolution_47_count` = ?i, `resolution_47_debt` = ?s, `zvsp_count` = ?i, `zvsp_debt` = ?s WHERE `id` = ?i',
            (int)$isRequirement,
            (int)$isResult46,
            (int)$resolution47Count,
            $resolution47Debt,
            (int)$zvspCount,
            $zvspDebt,
            (int)$exists
        );
    } else {
        $db->query(
            'INSERT INTO `new_measures` (`inn`, `is_requirement`, `is_result_46`, `resolution_47_count`, `resolution_47_debt`, `zvsp_count`, `zvsp_debt`, `period`) VALUES (?s, ?i, ?i, ?i, ?s, ?i, ?s, ?i)',
            $inn,
            (int)$isRequirement,
            (int)$isResult46,
            (int)$resolution47Count,
            $resolution47Debt,
            (int)$zvspCount,
            $zvspDebt,
            (int)$period
        );
    }
}

function upsertEmployeesSummary($db, $inn, $period)
{
    $workersCount = cleanInt(req('workers_count', req('workersWithDebt')));
    $workersDebt = cleanDecimal(req('workers_debt', req('total_emp_saldo')));

    $exists = $db->getOne('SELECT `id` FROM `new_employees_summary` WHERE `inn` = ?s AND `period` = ?i LIMIT 1', $inn, (int)$period);
    if ($exists) {
        $db->query(
            'UPDATE `new_employees_summary` SET `workers_count` = ?i, `workers_debt` = ?s WHERE `id` = ?i',
            (int)$workersCount,
            $workersDebt,
            (int)$exists
        );
    } else {
        $db->query(
            'INSERT INTO `new_employees_summary` (`inn`, `workers_count`, `workers_debt`, `period`) VALUES (?s, ?i, ?s, ?i)',
            $inn,
            (int)$workersCount,
            $workersDebt,
            (int)$period
        );
    }
}

function saveProtocolFileIfExists($db, $inn, $period, $region)
{
    if (empty($_FILES['protocol_file']) || empty($_FILES['protocol_file']['tmp_name'])) {
        return null;
    }

    $file = $_FILES['protocol_file'];
    if (!empty($file['error'])) {
        newCommissionsFail('Ошибка загрузки файла протокола. Код: ' . (int)$file['error'], 400);
    }

    if ((int)$file['size'] > 10 * 1024 * 1024) {
        newCommissionsFail('Файл протокола больше 10 МБ.', 400);
    }

    $originalName = basename($file['name']);
    $ext = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));
    if ($ext !== 'pdf') {
        newCommissionsFail('Можно загрузить только PDF-файл протокола.', 400);
    }

    $periodRow = $db->getRow('SELECT `quartal`, `year` FROM `periods` WHERE `id` = ?i LIMIT 1', (int)$period);
    $periodFolder = $periodRow ? ($periodRow['quartal'] . '-' . $periodRow['year']) : ('period-' . (int)$period);
    $regionFolder = $region ? (string)$region : 'common';
    $uploadDir = __DIR__ . '/uploads/' . $periodFolder . '/' . $regionFolder;

    if (!is_dir($uploadDir) && !mkdir($uploadDir, 0775, true)) {
        newCommissionsFail('Не удалось создать папку для загрузки протокола.', 500);
    }

    $newName = 'new_' . $inn . '_' . date('YmdHis') . '_' . bin2hex(random_bytes(4)) . '.pdf';
    $target = $uploadDir . '/' . $newName;

    if (!move_uploaded_file($file['tmp_name'], $target)) {
        newCommissionsFail('Не удалось сохранить файл протокола.', 500);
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

function saveRow($db, $isUpdate)
{
    $user = currentUser($db);
    $period = activePeriodId($db);
    if (!$period) {
        newCommissionsFail('Не найден период.', 400);
    }

    $inn = cleanInn(req('inn'));
    if (!$inn) {
        newCommissionsFail('ИНН обязателен.', 400);
    }

    $oldInn = cleanInn(req('original_inn', $inn));
    $region = selectedRegion($db, $user);
    if ((int)$user['isAdmin'] === 1) {
        $postedRegion = cleanInt(req('region'));
        if ($postedRegion) {
            $region = $postedRegion;
        }
    }

    ensureCanUseInn($db, $user, $oldInn, $period, $region);

    $name = cleanString(req('name'));
    if (!$name) {
        newCommissionsFail('Наименование обязательно.', 400);
    }

    $exists = $db->getRow('SELECT `inn`, `region` FROM `new_meta` WHERE `inn` = ?s AND `period` = ?i LIMIT 1', $oldInn, (int)$period);
    if (!$isUpdate && $exists) {
        newCommissionsFail('Такая новая запись уже существует в выбранном периоде.', 409);
    }
    if ($isUpdate && !$exists) {
        newCommissionsFail('Запись для редактирования не найдена.', 404);
    }

    $meta = array(
        'name' => $name,
        'region' => $region,
        'kno' => cleanString(req('kno')),
        'okved' => cleanString(req('okved')),
        'avr_headcnt_2024' => cleanInt(req('avr_headcnt_2024')),
        'avr_headcnt' => cleanInt(req('avr_headcnt')),
        'avr_headcnt_prev_year' => cleanInt(req('avr_headcnt_prev_year')),
        'avr_headcnt_prev_prev_year' => cleanInt(req('avr_headcnt_prev_prev_year')),
        'revenue_current_2024' => cleanDecimal(req('revenue_current_2024')),
        'revenue' => cleanDecimal(req('revenue')),
        'revenue_prev_year' => cleanDecimal(req('revenue_prev_year')),
        'revenue_prev_prev_year' => cleanDecimal(req('revenue_prev_prev_year')),
        'address' => cleanString(req('address')),
        'oktmo' => cleanString(req('oktmo')),
    );

    $db->query('START TRANSACTION');
    try {
        if ($isUpdate) {
            $db->query(
                'UPDATE `new_meta` SET `inn` = ?s, `name` = ?s, `region` = ?i, `kno` = ?s, `okved` = ?s, `avr_headcnt_2024` = ?i, `avr_headcnt` = ?i, `avr_headcnt_prev_year` = ?i, `avr_headcnt_prev_prev_year` = ?i, `revenue_current_2024` = ?s, `revenue` = ?s, `revenue_prev_year` = ?s, `revenue_prev_prev_year` = ?s, `address` = ?s, `oktmo` = ?s WHERE `inn` = ?s AND `period` = ?i',
                $inn,
                $meta['name'],
                (int)$meta['region'],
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
                'INSERT INTO `new_meta` (`inn`, `name`, `region`, `kno`, `okved`, `avr_headcnt_2024`, `avr_headcnt`, `avr_headcnt_prev_year`, `avr_headcnt_prev_prev_year`, `revenue_current_2024`, `revenue`, `revenue_prev_year`, `revenue_prev_prev_year`, `address`, `oktmo`, `period`) VALUES (?s, ?s, ?i, ?s, ?s, ?i, ?i, ?i, ?i, ?s, ?s, ?s, ?s, ?s, ?s, ?i)',
                $inn,
                $meta['name'],
                (int)$meta['region'],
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
                (int)$period
            );
        }

        $db->query('DELETE FROM `new_saldo` WHERE `inn` = ?s AND `period` = ?i', $inn, (int)$period);
        foreach (collectSaldoInput() as $saldoRow) {
            $db->query(
                'INSERT INTO `new_saldo` (`inn`, `saldo`, `knsum`, `sum_date`, `period`) VALUES (?s, ?s, ?s, ?s, ?i)',
                $inn,
                $saldoRow['saldo'],
                $saldoRow['knsum'],
                $saldoRow['sum_date'],
                (int)$period
            );
        }

        upsertProperty($db, $inn, $period);
        upsertMeasures($db, $inn, $period);
        upsertEmployeesSummary($db, $inn, $period);

        $db->query(
            'INSERT INTO `new_commissions` (`inn`, `com_date`, `com_events`, `action_date`, `comment`, `period`) VALUES (?s, ?s, ?s, NOW(), ?s, ?i)',
            $inn,
            cleanString(req('interactionDate', req('com_date'))),
            cleanString(req('commissonValue', req('com_events'))),
            cleanString(req('commissionComment', req('comment'))),
            (int)$period
        );

        $db->query(
            'INSERT INTO `new_events` (`inn`, `events`, `measures`, `administration`, `action_date`, `period`) VALUES (?s, ?s, ?i, ?i, NOW(), ?i)',
            $inn,
            cleanString(req('commissionResult', req('events'))),
            cleanBool(req('measures')),
            cleanBool(req('administration')),
            (int)$period
        );

        saveProtocolFileIfExists($db, $inn, $period, $region);
        logNewAction($db, $user['id'], $isUpdate ? 'updateNewCommission' : 'createNewCommission', $inn, $period);

        $db->query('COMMIT');
    } catch (Exception $e) {
        $db->query('ROLLBACK');
        newCommissionsFail('Ошибка сохранения записи: ' . $e->getMessage(), 500);
    }

    newCommissionsRespond(array('status' => 'success', 'message' => $isUpdate ? 'Запись обновлена.' : 'Запись добавлена.', 'inn' => $inn, 'period' => $period));
}

function deleteRow($db)
{
    $user = currentUser($db);
    $period = activePeriodId($db);
    $inn = cleanInn(req('inn'));
    if (!$inn) {
        newCommissionsFail('ИНН не указан.', 400);
    }

    ensureCanUseInn($db, $user, $inn, $period);

    $db->query('START TRANSACTION');
    try {
        $tablesWithInn = array('new_meta', 'new_saldo', 'new_commissions', 'new_events', 'new_files', 'new_property', 'new_measures', 'new_employees_summary');
        foreach ($tablesWithInn as $table) {
            $db->query('DELETE FROM `' . $table . '` WHERE `inn` = ?s AND `period` = ?i', $inn, (int)$period);
        }
        $db->query('DELETE FROM `new_employees` WHERE `org_inn` = ?s AND `period` = ?i', $inn, (int)$period);
        logNewAction($db, $user['id'], 'deleteNewCommission', $inn, $period);
        $db->query('COMMIT');
    } catch (Exception $e) {
        $db->query('ROLLBACK');
        newCommissionsFail('Ошибка удаления записи: ' . $e->getMessage(), 500);
    }

    newCommissionsRespond(array('status' => 'success', 'message' => 'Запись удалена.'));
}

function periodDates($db)
{
    $period = activePeriodId($db);
    $p = $db->getRow('SELECT `quartal_start`, `quartal_end`, `quartal`, `year` FROM `periods` WHERE `id` = ?i LIMIT 1', (int)$period);
    if (!$p) {
        newCommissionsFail('Период не найден.', 404);
    }

    $start = new DateTime($p['quartal_start']);
    $end = new DateTime($p['quartal_end']);
    $dates = array();
    $cursor = clone $start;

    while ($cursor <= $end && count($dates) < 7) {
        $dates[] = $cursor->format('Y-m-d');
        $cursor->modify('+14 day');
    }

    while (count($dates) < 7) {
        $last = count($dates) ? new DateTime($dates[count($dates) - 1]) : clone $start;
        $last->modify('+14 day');
        $dates[] = $last->format('Y-m-d');
    }

    newCommissionsRespond(array('status' => 'success', 'data' => $dates, 'period' => $period));
}

function actionsList($db)
{
    $user = currentUser($db);
    $period = activePeriodId($db);
    $inn = cleanInn(req('inn'));
    if (!$inn) {
        newCommissionsFail('ИНН не указан.', 400);
    }

    ensureCanUseInn($db, $user, $inn, $period);
    $rows = $db->getAll(
        'SELECT a.`date`, a.`action`, u.`username` FROM `new_actions` a LEFT JOIN `users` u ON u.`id` = a.`user_id` WHERE a.`inn` = ?s AND a.`period` = ?i ORDER BY a.`date` DESC, a.`id` DESC LIMIT 100',
        $inn,
        (int)$period
    );

    newCommissionsRespond(array('status' => 'success', 'data' => $rows));
}

if (!isset($db)) {
    newCommissionsFail('Подключение к БД не инициализировано.', 500);
}

$task = req('task', 'table');

switch ($task) {
    case 'table':
    case 'new_table':
        listRows($db);
        break;
    case 'getinfo':
    case 'new_getinfo':
        getInfo($db);
        break;
    case 'create':
    case 'new_create':
        saveRow($db, false);
        break;
    case 'update':
    case 'new_update':
        saveRow($db, true);
        break;
    case 'delete':
    case 'new_delete':
        deleteRow($db);
        break;
    case 'period_dates':
        periodDates($db);
        break;
    case 'get_actions':
        actionsList($db);
        break;
    default:
        newCommissionsFail('Неизвестная задача API: ' . $task, 404);
}
