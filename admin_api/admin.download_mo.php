<?php
session_start();
require_once '../config.php';
require_once '../k.phar';
require_once('../SimpleXLSXGen.php');

ini_set('display_errors', 1);
error_reporting(E_ALL & ~E_DEPRECATED);

use Shuchkin\SimpleXLSXGen;

if (!is_empty($_GET['user'])) {
    $user = $_GET['user'] ?? null;
    $userdata = $db->getRow("SELECT id,username,isAdmin,region from users where `key`=?s", $user);
    if (!empty($userdata)) {
        if ($userdata['isAdmin'] == 1) {
            #
        } else {
            exit();
        }
    } else {
        jsonResponse(false, "Не найден пользователь.");
    }

    /**
     * Получает информацию о компаниях на основе их ИНН.
     *
     * @param string $region Регион для фильтрации результатов запроса.
     * 
     * @return array Массив с данными о компаниях, включая:
     *  - `inn`: ИНН компании.
     *  - `name`: Название компании.
     *  - `region`: Регион компании.
     *  - `kno`: Неопределенное поле (необходимо уточнение).
     *  - `oktmo`: Код и регион ОКТМО.
     *  - `okved`: Код и название отрасли компании.
     *  - `avr_headcnt`: Средний численность работников в компании.
     *  - `avr_headcnt_prev_year`: Средняя численность работников прошлый год
     *  - `avr_headcnt_prev_prev_year`: Средняя численность работников позапрошлый год
     *  - `revenue`: Доход компании.
     *  - `revenue_prev_year`: Доход компании прошлый год.
     *  - `revenue_prev_prev_year`: Доход компании позапрошлый год.
     *  - `address`: Адрес.
     *  - `saldo_1`: Сальдо компании на самую последнюю дату.
     *  - `knsum_1`: Сумма региональной задолженности компании на самую последнюю дату.
     *  - `sum_date_1`: Самая последняя дата.
     *  - `saldo_2`: Сальдо компании на предпоследнюю дату.
     *  - `knsum_2`: Сумма региональной задолженности компании на предпоследнюю дату.
     *  - `sum_date_2`: Предпоследняя дата.
     *  - `saldo_3`: Сальдо компании на третью по счету дату.
     *  - `knsum_3`: Сумма региональной задолженности компании на третью по счету дату.
     *  - `sum_date_3`: Третья по счету дата.
     *  - `com_date`: Дата комиссии.
     *  - `com_events`: События комиссии.
     *  - `events`: События компании.
     *  - `measures`: Меры по событиям компании.
     *
     * @uses `saldo` Таблица содержит информацию о сальдо компаний.
     * @uses `meta` Таблица содержит мета-информацию о компаниях.
     * @uses `commissions` Таблица содержит информацию о комиссиях компаний.
     * @uses `events` Таблица содержит информацию о результатах проведения комиссии и мер воздействия
     * @uses `oktmo` Таблица содержит информацию об ОКТМО.
     * @uses `okved` Таблица содержит информацию об отраслях.
     *
     */
 
    
    $data = $db->getAll("SELECT
    mo_orgs.region,
    COUNT(mo_orgs.inn) AS moorgcnt,
    SUM(avr_headcnt) AS moempcntall,
    SUM(empdebtall) AS moempdebtall,
    SUM(empdebtall) / SUM(avr_headcnt) AS percentdebt,
    SUM(empsaldoall) AS moempsaldoall,
    SUM(empsaldoall) / SUM(empdebtall) AS averagecheck
FROM (
    SELECT
        mo.inn,
        mo.region,
        mo.avr_headcnt,
        mo.oktmo_tl AS oktm,
        SUM(me.emp_saldo) AS empsaldoall,
        COUNT(me.id) AS empdebtall
    FROM
        mo_organisations mo
    LEFT JOIN mo_employees me ON
        mo.inn = me.org_inn
    WHERE
        mo.debt_date = '2025-07-15'
    GROUP BY
        mo.inn, mo.region, mo.avr_headcnt, mo.oktmo_tl
) AS mo_orgs
LEFT JOIN (
    SELECT * FROM oktmo WHERE date = '2025-07-15'
) o ON
    mo_orgs.oktm = o.code
GROUP BY
    mo_orgs.region
ORDER BY
    percentdebt, moempsaldoall");

    for ($i = 0; $i < count($data); $i++){
        foreach($data[$i] as $key => $value) {
            if ($key == 'percentdebt') {
                $data[$i][$key] = round($value * 100, 2);
            }
        }
    }

    

    //Формируем заголовки с учетом дат
    $header = array(
        'Регион',
        'Предприятий',
        'Сотрудников',
        'Должников',
        'Доля должников к общему кол-ву сотрудников',
        'Задолженность',
        'Средний чек'
    );

    $dataWithHeader = array_merge(array($header), $data);
    // d($dataWithHeader);
    // exit();
    $xlsx = SimpleXLSXGen::fromArray($dataWithHeader);
    $filename = 'Выгрузка по всем мо_' . date('Y-m-d_H-i-s') . '.xlsx';
    $filepath = __DIR__ . '/' . $filename;
    $xlsx->saveAs($filepath);

    header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
    header('Content-Disposition: attachment; filename="' . $filename . '"');
    header('Content-Length: ' . filesize($filepath));
    header('Content-Transfer-Encoding: binary');
    header('Cache-Control: must-revalidate');
    header('Pragma: public');

    readfile($filepath);
    unlink($filepath);
}
