WITH m AS
    (SELECT
        *
    FROM 
        `meta`
    WHERE
        `period` = ?s
    AND 
        region = ?s
    ),
sss AS
    (SELECT
        s.inn AS saldo_inn,
        max(CASE WHEN row_num = 1 then saldo end) AS saldo_1,
        max(CASE WHEN row_num = 1 then sum_date end) AS sum_date_1,
        max(CASE WHEN row_num = 2 then saldo end) AS saldo_2,
        max(CASE WHEN row_num = 2 then sum_date end) AS sum_date_2,
        max(CASE WHEN row_num = 3 then saldo end) AS saldo_3,
        max(CASE WHEN row_num = 3 then sum_date end) AS sum_date_3,
        max(CASE WHEN row_num = 4 then saldo end) AS saldo_4,
        max(CASE WHEN row_num = 4 then sum_date end) AS sum_date_4,
        max(CASE WHEN row_num = 5 then saldo end) AS saldo_5,
        max(CASE WHEN row_num = 5 then sum_date end) AS sum_date_5,
        max(CASE WHEN row_num = 6 then saldo end) AS saldo_6,
        max(CASE WHEN row_num = 6 then sum_date end) AS sum_date_6
    FROM 
        (SELECT 
            *,
            row_number() OVER (PARTITION BY inn ORDER BY sum_date desc) AS row_num
    FROM
        saldo
    WHERE
        period = ?s) AS s
    GROUP BY 
        inn),
c AS 
    (SELECT
        inn,
        com_date,
        com_events,
        action_date
    FROM
        (SELECT
            inn,
            com_date,
            com_events,
            action_date,
            ROW_NUMBER() OVER (PARTITION BY inn ORDER BY action_date DESC) AS rnc
        FROM
            commissions 
        WHERE
            `period` = ?s
        ) AS sub1
    WHERE
        rnc = 1),
e AS 
    (SELECT
        inn,
        events,
        measures
    FROM 
        (SELECT
            inn,
            events,
            measures,
            ROW_NUMBER() OVER (PARTITION BY inn ORDER BY action_date DESC) AS rne 
        FROM
            events 
        WHERE
            `period` = ?s
        )AS sub1
    WHERE
        rne = 1),
f AS 
    (SELECT
        ff.inn,
        COUNT(ff.id) AS file_count
    FROM 
        files AS ff
    WHERE
        ff.period = ?s
    GROUP BY
    inn),

w AS 
    (SELECT
        count(id) AS workersWithDebt,
        org_inn, 
        SUM(emp_saldo) AS total_emp_saldo 
    FROM
        employees
    WHERE
        period = ?s
    GROUP BY
        org_inn)

SELECT
    m.inn,
    m.name,
    m.oktmo,
    m.kno,
    m.region,
    sss.*,
    c.com_date,
    c.com_events,
    c.action_date,
    e.events,
    e.measures,
    f.file_count,
    w.total_emp_saldo,
    w.workersWithDebt
FROM 
    m
LEFT JOIN sss ON m.inn = sss.saldo_inn
LEFT JOIN e ON m.inn = e.inn 
LEFT JOIN c ON m.inn = c.inn 
LEFT JOIN f ON m.inn = f.inn 
LEFT JOIN w ON m.inn = w.org_inn
ORDER BY sss.sum_date_1 desc, sss.saldo_1 desc
