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
    $region = $_GET['region'] ?? null;
    $date = $_GET['date'] ?? null;
    $userdata = $db->getRow("SELECT id,username,isAdmin,region from users where `key`=?s", $user);

    if (empty($region) || $region == "Выбор региона") {
        $regionUser = $db->getOne("Select region from users where `key`= ?s", $user);
    } else {
        $regionUser = $region;
    }

    $dataStat = $db->getAll("SELECT
            ro.region,
            rating.place,
            count(ro.oktmo) as mocnt,
            rogs.cnt orgscnt,
            rogs.sum debtsum,
            rogsbo.cntbo bocnt,
            rogsbo.sumbo bosum
        FROM 
            rating_oktmo as ro
        LEFT JOIN (SELECT count(rogs.name) as cnt, sum(rogs.debt_sum) as sum, rogs.region FROM rating_organisations as rogs WHERE rogs.region = ?s AND rogs.date = ?s) as rogs ON rogs.region = ro.region
        LEFT JOIN (SELECT count(rogs.name) as cntbo, sum(rogs.debt_sum) as sumbo, rogs.region FROM rating_organisations as rogs WHERE rogs.region = ?s AND rogs.date = ?s AND rogs.is_budget = 1) as rogsbo ON rogs.region = ro.region
        LEFT JOIN (SELECT * FROM rating WHERE region_code = ?s AND date = ?s) as rating ON rating.region_code = ro.region
        WHERE
            ro.region = ?s
        AND
            ro.date = ?s", $regionUser, $date, $regionUser, $date, $regionUser, $date, $regionUser, $date);
 
    $dataRegion = $db->getAll("SELECT 
            rr.indicator_id,
            ri.name,
            rr.place,
            rr.value,
            rr.avr_value,
            rr.top_practice
        FROM 
            rating_region AS rr
        LEFT JOIN rating_indicator AS ri ON ri.indicator_id = rr.indicator_id
        WHERE
            rr.region = ?s
        AND
            rr.date = ?s", $regionUser, $date);

    $dataOktmo = $db->getAll("SELECT 
            rd.oktmo,
            ok.name,
            rd.dti_value,
            rd.dti_place,
            rd.debtors_ratio_value,
            rd.debtors_ratio_place,
            rd.budj_ratio_value,
            rd.budj_ratio_place,
            rd.overpaid_ratio_value,
            rd.overpaid_ratio_place,
            rd.overpaid_budj_ratio_value,
            rd.overpaid_budj_ratio_place,
            rd.dynamics_value,
            rd.dynamics_place,     
            rd.budj_dynamics_value,
            rd.budj_dynamics_place,
            rd.debtors_ratio_100_value,
            rd.debtors_ratio_100_place,
            rd.budj_ratio_100_value,
            rd.budj_ratio_100_place,
            rd.comissions_value,
            rd.comissions_place,
            rd.total_place
        FROM 
            rating_oktmo AS rd
        LEFT JOIN (SELECT * FROM oktmo WHERE period = 3) AS ok ON rd.oktmo = ok.code
        WHERE
            region = ?s
        AND
            rd.date = ?s", $regionUser, $date);

    $dataTopDebt = $db->getAll("SELECT * FROM (SELECT 
            ro.oktmo,
            ro.name,
            ro.debt_sum,
            row_number() over (PARTITION BY ro.region ORDER BY ro.debt_sum desc) as num
        FROM 
            rating_organisations AS ro
        WHERE
            ro.region = ?s
        AND
            ro.date = ?s
        AND
            ro.is_budget != 1
        order by
            ro.debt_sum) as res
        WHERE
            res.num < 6
        order by
            res.num", $regionUser, $date);

    $dataDebtBo = $db->getAll("SELECT * FROM (SELECT 
            ro.oktmo,
            ro.name,
            ro.debt_sum,
            row_number() over (PARTITION BY ro.region ORDER BY ro.debt_sum desc) as num
        FROM 
            rating_organisations AS ro
        WHERE
            ro.region = ?s
        AND
            ro.date = ?s
        AND
            ro.is_budget = 1
        order by
            ro.debt_sum) as res
        WHERE
            res.num < 6
        order by
            res.num", $regionUser, $date);

    $dataTop5Max = $db->getAll("SELECT oktmo, name, total_place FROM (SELECT 
            rd.oktmo as oktmo,
            ok.name as name,
            rd.total_place as total_place,
            row_number() over (PARTITION BY rd.region ORDER BY rd.total_place) as num
        FROM 
            rating_oktmo AS rd
        LEFT JOIN (SELECT * FROM oktmo WHERE period = (SELECT id FROM periods WHERE is_active = 1)) AS ok ON rd.oktmo = ok.code
        WHERE
            region = ?s
        AND
            rd.date = ?s) as res
        WHERE
            res.num < 6
        order by
            res.num", $regionUser, $date);

    $dataTop5Min = $db->getAll("SELECT oktmo, name, total_place FROM (SELECT 
            rd.oktmo as oktmo,
            ok.name as name,
            rd.total_place as total_place,
            row_number() over (PARTITION BY rd.region ORDER BY rd.total_place desc) as num
        FROM 
            rating_oktmo AS rd
        LEFT JOIN (SELECT * FROM oktmo WHERE period = (SELECT id FROM periods WHERE is_active = 1)) AS ok ON rd.oktmo = ok.code
        WHERE
            region = ?s
        AND
            rd.date = ?s) as res
        WHERE
            res.num < 6
        order by
            res.num", $regionUser, $date);

    $dataTopDebt2 = $db->getAll("SELECT * FROM (SELECT 
            row_number() over (PARTITION BY org.region ORDER BY ((org.cnt_debt_emp / org.avr_headcnt) * 100) desc) as num,
            org.oktmo,
            org.name,
            (org.cnt_debt_emp / org.avr_headcnt) * 100 as ratio,
            org.sum_debt_emp
        FROM 
            mo_organisations AS org
        WHERE
            org.region = ?s
        AND
            org.debt_date = ?s) as res
        WHERE
            res.num < 6
        order by
            res.num", $regionUser, $date);

    $headerStat = array(
        'Регион',
        'Место',
        'Муниципальных образований',
        'Кол-во организаций',
        'Отриацательное сальдо ЕНС',
        'Кол-во бюджетных организаций',
        'Отриацательное сальдо ЕНС'

    );

    $headerRegion = array(
        '№',
        'Показатель',
        'Место в рейтинге',
        'Значение показателя',
        'Среднее значение по РФ',
        'Передовая практика'
        
    );

    $headerOktmo = array(
        '№',
        'Соотношение долга к поступлениям (DTI) место',
        'Доля должников БО значение',
        'Доля должников БО место',
        'Доля должников в общем количестве НП значение',
        'Доля должников в общем количестве НП место',
        'Доля НП, имеющих переплату значение',
        'Доля НП, имеющих переплату место',
        'Доля НП БО, имеющих переплату, в общем количестве НП БО значение',
        'Доля НП БО, имеющих переплату, в общем количестве НП БО место',
        'Динамика долга за 12 месяцев значение',
        'Динамика долга за 12 месяцев место',
        'Динамика долга БО за 12 месяцев значение',
        'Динамика долга БО за 12 месяцев место',
        'Доля должников к сотрудникам организаций с численностью >100 значение',
        'Доля должников к сотрудникам организаций с численностью >100 место',
        'Доля должников к сотрудникам организаций БО с численностью >100 значение',
        'Доля должников к сотрудникам организаций БО с численностью >100 место',
        'Доля комиссий значение',
        'Доля комиссий место',
        'Рейтинг МО'
    );

    $headerTopDebt = array(
        'Место',
        'ОКТМО',
        'Наименование НП',
        'Сумма долга, тыс.руб.'
    );

    $headerTopMo = array(
        'ОКТМО',
        'Наименование МО',
        'Рейтинг',
    );

    $headerTopDebt2 = array(
        'Место',
        'ОКТМО',
        'Наименование НП',
        'Доля должников',
        'Сумма долга, тыс.руб.'
    );
    foreach ($dataRegion as $index => $row) {
        array_unshift($dataRegion[$index], $index + 1);
    }

    foreach ($dataOktmo as $index => $row) {
        array_unshift($dataOktmo[$index], $index + 1);
    }

    $dataWithHeaderStat = array_merge(array($headerStat), $dataStat);
    $dataWithHeaderRegion = array_merge(array($headerRegion), $dataRegion);
    $dataWithHeaderOktmo = array_merge(array($headerOktmo), $dataOktmo);

    $dataWithHeaderTopDebt = array_merge(array($headerTopDebt), $dataTopDebt);
    $dataWithHeaderTopDebtBo = array_merge(array($headerTopDebt), $dataDebtBo);
    $dataWithHeaderTopMoMax = array_merge(array($headerTopMo), $dataTop5Max);
    $dataWithHeaderTopMoMin = array_merge(array($headerTopMo), $dataTop5Min);
    $dataWithHeaderTopDebt2 = array_merge(array($headerTopDebt2), $dataTopDebt2);

    $xlsx = new SimpleXLSXGen();
    $xlsx->addSheet($dataWithHeaderStat, "Статистика");
    $xlsx->addSheet($dataWithHeaderRegion, "Рейтинг по региону");
    $xlsx->addSheet($dataWithHeaderOktmo, "Рейтинг по ОКТМО");
    $xlsx->addSheet($dataWithHeaderTopDebt, "Топ должников");
    $xlsx->addSheet($dataWithHeaderTopDebtBo, "Топ должников БО");
    $xlsx->addSheet($dataWithHeaderTopMoMax, "Топ МО по наивысшему месту");
    $xlsx->addSheet($dataWithHeaderTopMoMin, "Топ МО по наименьшему месту");
    $xlsx->addSheet($dataWithHeaderTopDebt2, "Топ должников 2-го уровня");
    $filename = 'Выгрузка_по-региону_' . $regionUser . "_" . date('Y-m-d_H-i-s') . '.xlsx';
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
