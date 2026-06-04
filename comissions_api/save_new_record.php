<?php
// TOP_ADD_RECORD_API_FIXED_V2: конфликтующее объявление jsonResponse удалено.

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once '../config.php';
require_once '../k.phar';

ini_set('display_errors', 0);
error_reporting(E_ALL & ~E_DEPRECATED);

function topAddRecordJsonResponse($success, $message = '', $data = []) {
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode([
        'success' => $success,
        'message' => $message,
        'data' => $data
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

function topAddRecordCleanString($value) {
    return trim((string)($value ?? ''));
}

function topAddRecordNormalizeNumber($value, $default = null) {
    if ($value === null) {
        return $default;
    }

    $value = trim((string)$value);
    if ($value === '') {
        return $default;
    }

    $value = str_replace(["\xc2\xa0", ' '], '', $value);
    $value = str_replace(',', '.', $value);

    if (!is_numeric($value)) {
        return false;
    }

    return $value;
}

function topAddRecordNormalizeInt($value, $default = null) {
    if ($value === null) {
        return $default;
    }

    $value = trim((string)$value);
    if ($value === '') {
        return $default;
    }

    if (!preg_match('/^-?\d+$/', $value)) {
        return false;
    }

    return (int)$value;
}

function topAddRecordGetUserAndRegion($db, $userKey, $regionFromRequest = null) {
    $userdata = $db->getRow("SELECT id, username, isAdmin, region FROM users WHERE `key`=?s", $userKey);

    if (empty($userdata)) {
        topAddRecordJsonResponse(false, 'Не найден пользователь.');
    }

    if ((int)$userdata['isAdmin'] !== 1) {
        $region = $userdata['region'];
    } else {
        $region = topAddRecordCleanString($regionFromRequest);
        if ($region === '' || $region === 'Выбор региона' || $region === 'null') {
            $region = $userdata['region'] ?? '';
        }
    }

    if ($region === '' || $region === null) {
        topAddRecordJsonResponse(false, 'Не удалось определить регион. Выберите регион в фильтре перед добавлением записи.');
    }

    return [$userdata, $region];
}

function topAddRecordGetAllowedSaldoDates($db, $period) {
    $periodData = $db->getRow("SELECT quartal_start, quartal_end FROM periods WHERE id = ?s", $period);

    if (empty($periodData) || empty($periodData['quartal_start']) || empty($periodData['quartal_end'])) {
        return [];
    }

    try {
        $start = new DateTime($periodData['quartal_start']);
        $end = new DateTime($periodData['quartal_end']);
    } catch (Exception $e) {
        return [];
    }

    $dates = [];
    $monthCursor = new DateTime($start->format('Y-m-01'));
    $lastMonth = new DateTime($end->format('Y-m-01'));

    while ($monthCursor <= $lastMonth) {
        foreach ([1, 26] as $day) {
            $date = DateTime::createFromFormat('Y-m-d', $monthCursor->format('Y-m-') . str_pad((string)$day, 2, '0', STR_PAD_LEFT));

            if ($date && $date >= $start && $date <= $end) {
                $dates[$date->format('Y-m-d')] = $date->format('Y-m-d');
            }
        }

        $monthCursor->modify('+1 month');
    }

    // Дополнительная выгрузка в конце года для IV квартала.
    if ($end->format('m-d') === '12-31') {
        $dates[$end->format('Y-m-d')] = $end->format('Y-m-d');
    }

    rsort($dates);
    return array_values($dates);
}

function topAddRecordAssertAllowedExistingInn($db, $userdata, $inn, $period) {
    $existingRegion = $db->getOne("SELECT region FROM `meta` WHERE inn = ?s AND period = ?s LIMIT 1", $inn, $period);

    if (!empty($existingRegion) && (int)$userdata['isAdmin'] !== 1 && $existingRegion !== $userdata['region']) {
        topAddRecordJsonResponse(false, 'Нет доступа к изменению НП другого региона.');
    }
}

function topAddRecordSaveEmployeesSummary($db, $inn, $period, $workersCount, $workersDebt, $saldoRows) {
    if ($workersCount === null && $workersDebt === null) {
        return;
    }

    if ($workersCount === false || $workersDebt === false) {
        topAddRecordJsonResponse(false, 'Проверьте поля блока «Сотрудники с задолженностью».');
    }

    $workersCount = $workersCount ?? 0;
    $workersDebt = $workersDebt ?? 0;

    if ($workersCount < 0) {
        topAddRecordJsonResponse(false, 'Количество сотрудников не может быть отрицательным.');
    }

    if ((float)$workersDebt < 0) {
        topAddRecordJsonResponse(false, 'Сумма задолженности сотрудников не может быть отрицательной.');
    }

    $empSaldoDate = null;
    if (!empty($saldoRows)) {
        $empSaldoDate = $saldoRows[0]['date'];
    } else {
        $empSaldoDate = date('Y-m-d');
    }

    $db->query("DELETE FROM `employees` WHERE org_inn = ?s AND period = ?s", $inn, $period);

    if ($workersCount === 0) {
        return;
    }

    // В текущей логике проекта количество сотрудников берётся как COUNT(id),
    // а сумма как SUM(emp_saldo). Поэтому для сводного ввода создаём технические строки.
    // Первая строка хранит общую сумму, остальные нужны только для корректного COUNT(id).
    for ($i = 1; $i <= $workersCount; $i++) {
        $employeeSaldo = ($i === 1) ? $workersDebt : 0;
        $employeeInn = str_pad((string)$i, 12, '0', STR_PAD_LEFT);
        $employeeName = ($i === 1) ? 'Сводная запись по сотрудникам' : 'Сводная запись по сотрудникам #' . $i;

        $db->query(
            "INSERT INTO `employees` (`org_inn`, `org_kpp`, `emp_inn`, `emp_name`, `emp_kno`, `emp_saldo`, `emp_saldo_date`, `period`) VALUES (?s, ?s, ?s, ?s, ?s, ?s, ?s, ?s)",
            $inn,
            '',
            $employeeInn,
            $employeeName,
            '',
            $employeeSaldo,
            $empSaldoDate,
            $period
        );
    }
}

$user = $_POST['user'] ?? '';
$period = $_POST['period'] ?? '';
$selectedRegion = $_POST['region'] ?? null;

if ($user === '') {
    topAddRecordJsonResponse(false, 'Нет ключа.');
}

if ($period === '' || $period === 'null' || $period === 'Выбор квартала') {
    topAddRecordJsonResponse(false, 'Выберите квартал.');
}

[$userdata, $region] = topAddRecordGetUserAndRegion($db, $user, $selectedRegion);

$allowedDates = topAddRecordGetAllowedSaldoDates($db, $period);
if (empty($allowedDates)) {
    topAddRecordJsonResponse(false, 'Для выбранного квартала не найдены доступные даты.');
}
$allowedDatesMap = array_flip($allowedDates);

$inn = preg_replace('/\D+/', '', topAddRecordCleanString($_POST['inn'] ?? ''));
$name = topAddRecordCleanString($_POST['name'] ?? '');
$kno = topAddRecordCleanString($_POST['kno'] ?? '');
$oktmo = topAddRecordCleanString($_POST['oktmo'] ?? '');
$address = topAddRecordCleanString($_POST['address'] ?? '');
$okved = topAddRecordCleanString($_POST['okved'] ?? '');

if (strpos($okved, ' - ') !== false) {
    $okved = trim(explode(' - ', $okved, 2)[0]);
}

if ($inn === '' || !preg_match('/^\d{10}(\d{2})?$/', $inn)) {
    topAddRecordJsonResponse(false, 'Укажите корректный ИНН.');
}

if ($name === '') {
    topAddRecordJsonResponse(false, 'Укажите наименование НП.');
}

if ($kno === '') {
    topAddRecordJsonResponse(false, 'Укажите код НО.');
}

if ($oktmo === '') {
    topAddRecordJsonResponse(false, 'Укажите ОКТМО.');
}

if ($address === '') {
    topAddRecordJsonResponse(false, 'Укажите адрес.');
}

if ($okved === '') {
    topAddRecordJsonResponse(false, 'Укажите ОКВЭД.');
}

topAddRecordAssertAllowedExistingInn($db, $userdata, $inn, $period);

$countNedvizh = topAddRecordNormalizeInt($_POST['count_nedvizh'] ?? null);
$countGround = topAddRecordNormalizeInt($_POST['count_ground'] ?? null);
$countTransport = topAddRecordNormalizeInt($_POST['count_transport'] ?? null);

if ($countNedvizh === false || $countNedvizh === null || $countGround === false || $countGround === null || $countTransport === false || $countTransport === null) {
    topAddRecordJsonResponse(false, 'Заполните количество объектов недвижимости, земельных участков и транспортных средств целыми числами.');
}

$isRequirement = $_POST['is_requirement'] ?? '';
$isResult46 = $_POST['is_result_46'] ?? '';
$resolution47Count = topAddRecordNormalizeInt($_POST['resolution_47_count'] ?? null);
$resolution47Debt = topAddRecordNormalizeNumber($_POST['resolution_47_debt'] ?? null);
$zvspCount = topAddRecordNormalizeInt($_POST['zvsp_count'] ?? null);
$zvspDebt = topAddRecordNormalizeNumber($_POST['zvsp_debt'] ?? null);

if (!in_array($isRequirement, ['0', '1'], true) || !in_array($isResult46, ['0', '1'], true)) {
    topAddRecordJsonResponse(false, 'Заполните наличие требования и решения 46ст.');
}

if ($resolution47Count === false || $resolution47Count === null || $resolution47Debt === false || $resolution47Debt === null || $zvspCount === false || $zvspCount === null || $zvspDebt === false || $zvspDebt === null) {
    topAddRecordJsonResponse(false, 'Заполните все поля блока «Меры взыскания».');
}

$workersCount = topAddRecordNormalizeInt($_POST['workers_count'] ?? null, null);
$workersDebt = topAddRecordNormalizeNumber($_POST['workers_debt'] ?? null, null);

if ($workersCount === false || $workersDebt === false) {
    topAddRecordJsonResponse(false, 'Проверьте поля блока «Сотрудники с задолженностью».');
}

$revenueCurrent2024 = topAddRecordNormalizeNumber($_POST['revenue_current_2024'] ?? null, null);
$revenue = topAddRecordNormalizeNumber($_POST['revenue'] ?? null, null);
$revenuePrevYear = topAddRecordNormalizeNumber($_POST['revenue_prev_year'] ?? null, null);
$revenuePrevPrevYear = topAddRecordNormalizeNumber($_POST['revenue_prev_prev_year'] ?? null, null);
$avrHeadcnt2024 = topAddRecordNormalizeInt($_POST['avr_headcnt_2024'] ?? null, null);
$avrHeadcnt = topAddRecordNormalizeInt($_POST['avr_headcnt'] ?? null, null);
$avrHeadcntPrevYear = topAddRecordNormalizeInt($_POST['avr_headcnt_prev_year'] ?? null, null);
$avrHeadcntPrevPrevYear = topAddRecordNormalizeInt($_POST['avr_headcnt_prev_prev_year'] ?? null, null);

foreach ([$revenueCurrent2024, $revenue, $revenuePrevYear, $revenuePrevPrevYear, $avrHeadcnt2024, $avrHeadcnt, $avrHeadcntPrevYear, $avrHeadcntPrevPrevYear] as $optionalValue) {
    if ($optionalValue === false) {
        topAddRecordJsonResponse(false, 'Проверьте числовые поля выручки и среднесписочной численности.');
    }
}

$saldoDates = $_POST['saldo_date'] ?? [];
$saldoValues = $_POST['saldo_value'] ?? [];
$knsumValues = $_POST['knsum_value'] ?? [];
$saldoRows = [];

foreach ($saldoDates as $idx => $date) {
    $date = topAddRecordCleanString($date);
    if (!isset($allowedDatesMap[$date])) {
        topAddRecordJsonResponse(false, 'Выбрана недоступная дата сальдо для текущего квартала.');
    }

    $saldoValue = topAddRecordNormalizeNumber($saldoValues[$idx] ?? null, null);
    $knsumValue = topAddRecordNormalizeNumber($knsumValues[$idx] ?? null, null);

    if ($saldoValue === false || $knsumValue === false) {
        topAddRecordJsonResponse(false, 'Проверьте значения сальдо и задолженности перед регионом.');
    }

    if ($saldoValue !== null || $knsumValue !== null) {
        $saldoRows[] = [
            'date' => $date,
            'saldo' => $saldoValue ?? 0,
            'knsum' => $knsumValue ?? 0
        ];
    }
}

if (empty($saldoRows)) {
    topAddRecordJsonResponse(false, 'Заполните хотя бы одну строку сальдо/задолженности по разрешённой дате.');
}

$currentTimestamp = date('Y-m-d H:i:s');

try {
    $db->query('START TRANSACTION');

    $metaId = $db->getOne("SELECT id FROM `meta` WHERE inn = ?s AND period = ?s LIMIT 1", $inn, $period);
    if ($metaId) {
        $db->query(
            "UPDATE `meta` SET `name`=?s, `oktmo`=?s, `region`=?s, `kno`=?s, `okved`=?s, `avr_headcnt`=?s, `avr_headcnt_2024`=?s, `avr_headcnt_prev_year`=?s, `avr_headcnt_prev_prev_year`=?s, `revenue_current_2024`=?s, `revenue`=?s, `revenue_prev_year`=?s, `revenue_prev_prev_year`=?s, `address`=?s WHERE id=?i",
            $name,
            $oktmo,
            $region,
            $kno,
            $okved,
            $avrHeadcnt,
            $avrHeadcnt2024,
            $avrHeadcntPrevYear,
            $avrHeadcntPrevPrevYear,
            $revenueCurrent2024,
            $revenue,
            $revenuePrevYear,
            $revenuePrevPrevYear,
            $address,
            $metaId
        );
    } else {
        $db->query(
            "INSERT INTO `meta` (`inn`, `name`, `oktmo`, `region`, `kno`, `okved`, `avr_headcnt`, `avr_headcnt_2024`, `avr_headcnt_prev_year`, `avr_headcnt_prev_prev_year`, `revenue_current_2024`, `revenue`, `revenue_prev_year`, `revenue_prev_prev_year`, `address`, `period`) VALUES (?s, ?s, ?s, ?s, ?s, ?s, ?s, ?s, ?s, ?s, ?s, ?s, ?s, ?s, ?s, ?s)",
            $inn,
            $name,
            $oktmo,
            $region,
            $kno,
            $okved,
            $avrHeadcnt,
            $avrHeadcnt2024,
            $avrHeadcntPrevYear,
            $avrHeadcntPrevPrevYear,
            $revenueCurrent2024,
            $revenue,
            $revenuePrevYear,
            $revenuePrevPrevYear,
            $address,
            $period
        );
    }

    $propertyId = $db->getOne("SELECT id FROM `property` WHERE inn = ?s AND period = ?s LIMIT 1", $inn, $period);
    if ($propertyId) {
        $db->query("UPDATE `property` SET count_transport=?s, count_ground=?s, count_nedvizh=?s WHERE id=?i", $countTransport, $countGround, $countNedvizh, $propertyId);
    } else {
        $db->query("INSERT INTO `property` (`inn`, `period`, `count_transport`, `count_ground`, `count_nedvizh`) VALUES (?s, ?s, ?s, ?s, ?s)", $inn, $period, $countTransport, $countGround, $countNedvizh);
    }

    $measureId = $db->getOne("SELECT id FROM `measures` WHERE inn = ?s AND period = ?s LIMIT 1", $inn, $period);
    if ($measureId) {
        $db->query("UPDATE `measures` SET is_requirement=?s, is_result_46=?s, resolution_47_count=?s, resolution_47_debt=?s, zvsp_count=?s, zvsp_debt=?s WHERE id=?i", $isRequirement, $isResult46, $resolution47Count, $resolution47Debt, $zvspCount, $zvspDebt, $measureId);
    } else {
        $db->query("INSERT INTO `measures` (`inn`, `period`, `is_requirement`, `is_result_46`, `resolution_47_count`, `resolution_47_debt`, `zvsp_count`, `zvsp_debt`) VALUES (?s, ?s, ?s, ?s, ?s, ?s, ?s, ?s)", $inn, $period, $isRequirement, $isResult46, $resolution47Count, $resolution47Debt, $zvspCount, $zvspDebt);
    }

    foreach ($saldoRows as $saldoRow) {
        $db->query("DELETE FROM `saldo` WHERE inn = ?s AND period = ?s AND sum_date = ?s", $inn, $period, $saldoRow['date']);
        $db->query("INSERT INTO `saldo` (`inn`, `saldo`, `knsum`, `sum_date`, `period`) VALUES (?s, ?s, ?s, ?s, ?s)", $inn, $saldoRow['saldo'], $saldoRow['knsum'], $saldoRow['date'], $period);
    }

    topAddRecordSaveEmployeesSummary($db, $inn, $period, $workersCount, $workersDebt, $saldoRows);

    $interactionDate = topAddRecordCleanString($_POST['interactionDate'] ?? '');
    $commissonValue = topAddRecordCleanString($_POST['commissonValue'] ?? '');
    $commissionResult = topAddRecordCleanString($_POST['commissionResult'] ?? '');
    $commissionComment = topAddRecordCleanString($_POST['commissionComment'] ?? '');
    $measuresImpact = isset($_POST['measures']) && $_POST['measures'] === '1' ? '1' : '0';
    $administration = isset($_POST['administration']) && $_POST['administration'] === '1' ? '1' : '0';

    if ($interactionDate !== '' || $commissonValue !== '' || $commissionComment !== '') {
        $db->query("INSERT INTO `commissions`(`inn`, `com_date`, `com_events`, `action_date`, `comment`, `period`) VALUES (?s, ?s, ?s, ?s, ?s, ?s)", $inn, $interactionDate !== '' ? $interactionDate : null, $commissonValue, $currentTimestamp, $commissionComment, $period);
    }

    if ($commissionResult !== '' || $measuresImpact === '1' || $administration === '1') {
        $db->query("INSERT INTO `events`(`inn`, `events`, `measures`, `administration`, `action_date`, `period`) VALUES (?s, ?s, ?s, ?s, ?s, ?s)", $inn, $commissionResult, $measuresImpact, $administration, $currentTimestamp, $period);
    }

    $db->query("INSERT INTO `actions`(`user_id`, `action`, `inn`) VALUES (?i, 'addNewRecord', ?s)", $userdata['id'], $inn);

    $db->query('COMMIT');

    topAddRecordJsonResponse(true, 'Запись добавлена.', ['inn' => $inn]);
} catch (Throwable $e) {
    $db->query('ROLLBACK');
    topAddRecordJsonResponse(false, 'Ошибка сохранения записи: ' . $e->getMessage());
}
