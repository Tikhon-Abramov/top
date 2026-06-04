WITH m_np AS (
SELECT
	m.inn,
	m.region
FROM
	meta m
WHERE
	period = (3)
    AND region = ('0200')
),
saldo_np AS (
SELECT
	s.inn,
	s.saldo,
	s.sum_date
FROM
	saldo s
WHERE 
	period = (3) 
),
emp_stats AS (
SELECT
	es.inn_org AS inn,
	es.cnt_debt_emp,
	es.sum_debt_emp,
	es.debt_date
FROM
	emp_stat es
WHERE 
	period = (3) -- Выбранный квартал
),
comm_states AS (
SELECT 
	inn,
	com_date,
    com_events
FROM
(
SELECT *
, row_number() over(partition by inn order by action_date desc) AS r
FROM
	commissions c
WHERE
	period = (3)
) AS sub1
WHERE r = 1
)
SELECT

	mnp.region,
    r.regionName,
    count(mnp.inn) AS cnt_np,
	round(sum(snp2.saldo)/1000000,2) AS saldo_new,
	round(sum(snp1.saldo)/1000000,2) AS saldo_old,
    sum(CASE WHEN cs.com_events = 'Комиссия проведена' THEN 1 ELSE 0 END) AS cnt_com,
    sum(es.cnt_debt_emp) AS cnt_debt_emp,
    round(sum(es.sum_debt_emp)/1000000,2) AS sum_debt_emp
FROM
	m_np AS mnp
LEFT JOIN regions r			on mnp.region = r.regionCode
LEFT JOIN saldo_np snp1		on mnp.inn = snp1.inn	AND snp1.sum_date = (SELECT min(sum_date) FROM saldo_np)
LEFT JOIN saldo_np snp2		on mnp.inn = snp2.inn	AND snp2.sum_date = (SELECT max(sum_date)r FROM saldo_np)
LEFT JOIN emp_stats es		on mnp.inn = es.inn AND debt_date = (SELECT max(debt_date) FROM emp_stats)
LEFT JOIN comm_states cs	on mnp.inn = cs.inn
GROUP BY region