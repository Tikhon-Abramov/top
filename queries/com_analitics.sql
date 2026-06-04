WITH

m_np as (
select
	m.inn,
	m.region
FROM
	meta m
WHERE
	period = 3 
),
saldo_np as (
SELECT
	s.inn,
	s.saldo,
	s.sum_date
FROM
	saldo s
WHERE 
	period = 3 
),
min_sum_date as ( 
SELECT 
	MIN(sum_date) 
FROM 
	saldo_np
),
emp_stats as (
SELECT
	es.inn_org as inn,
	es.cnt_debt_emp,
	es.sum_debt_emp,
	es.debt_date
FROM
	emp_stat es
WHERE 
	period = 3 -- Выбранный квартал
),
comm_states as (
SELECT 
	inn,
	com_date,
    com_events
FROM
(
SELECT *
, row_number() over(partition by inn order by action_date desc) as r
FROM
	commissions c
WHERE
	period = 3			and action_date < '2024-02-01'
) as sub1
WHERE r = 1
),
events_satus as (
SELECT 
	inn,
	events,
    measures,
    administration
FROM
(
SELECT *
, row_number() over(partition by inn order by action_date desc) as r
FROM
	events e
WHERE
	period = 3 			and action_date < '2024-02-01'
) as sub1
WHERE r = 1
),
files_stats as (
SELECT 
	inn,
    original_filename
FROM 
	top_debtors.files
where 
	period = 3
	and uploaded_at < '2024-02-01'
group by 
	inn
)

SELECT

ggg.g1,
ggg.g2,
ggg.g3,
ggg.g4,
ggg.g3_1,
ggg.g4_1,
ggg.g5,
ggg.g6,
ggg.g9+ggg.g13 as g7,
ggg.g10+ggg.g14 as g8,
ggg.g9,
ggg.g10,
ggg.g11,
ggg.g12,
ggg.g13,
ggg.g14,
ggg.g15,
ggg.g16,
ggg.g17,
ggg.g18,
ggg.g19,
ggg.g20,
ggg.g19_1,
ggg.g20_1,
ROUND(ifnull((ggg.g9+ggg.g15)/(ggg.g3-ggg.g5)*100,0),2) as g21,
ROUND(ifnull((ggg.g10+ggg.g16)/(ggg.g4-ggg.g6)*100,0),2) as g22,
ROUND(ifnull((ggg.g19)/(ggg.g3-ggg.g5)*100,0),2) as g23,
ROUND(ifnull((ggg.g20)/(ggg.g4-ggg.g6)*100,0),2) as g24,
ROUND(ifnull((ggg.g17)/(ggg.g9+ggg.g13),0),2) as g25,
ROUND(ifnull((ggg.g18)/(ggg.g10+ggg.g14),0),2) as g26,
ROUND(ifnull((ggg.g19_1)/(ggg.g3_1),0),2) as g27,
ROUND(ifnull((ggg.g20_1)/(ggg.g4_1),0),2) as g28

FROM
(
SELECT
region as g1,
sonoName as g2,
count(inn) as g3,
sum(saldo_q) as g4,
sum(cnt_debt_emp_q) as g3_1,
sum(sum_debt_emp_q) as g4_1,
sum(CASE WHEN com_events = 'Не требуется проведение комиссии' AND saldo_current = 0.00 THEN  1 ELSE 0 END) as g5,
sum(CASE WHEN com_events = 'Не требуется проведение комиссии' AND saldo_current = 0.00 THEN  saldo_q ELSE 0.00 END) as g6,
sum(CASE WHEN com_events = 'Комиссия проведена' AND com_date BETWEEN '2024-01-01' and '2024-02-01' THEN  1 ELSE 0 END) as g9,
sum(CASE WHEN com_events = 'Комиссия проведена' AND com_date BETWEEN '2024-01-01' and '2024-02-01' THEN  saldo_current ELSE 0.00 END) as g10,
sum(CASE WHEN com_events = 'Комиссия проведена' AND com_date BETWEEN '2024-01-01' and '2024-02-01' AND saldo_current = 0.00 THEN  1 ELSE 0 END) as g11,
sum(CASE WHEN com_events = 'Комиссия проведена' AND com_date BETWEEN '2024-01-01' and '2024-02-01' AND saldo_current = 0.00 THEN  saldo_q ELSE 0.00 END) as g12,
sum(CASE WHEN com_events = 'Неявка на комиссию' AND com_date BETWEEN '2024-01-01' and '2024-02-01' THEN  1 ELSE 0 END) as g13,
sum(CASE WHEN com_events = 'Неявка на комиссию' AND com_date BETWEEN '2024-01-01' and '2024-02-01' THEN  saldo_current ELSE 0.00 END) as g14,
sum(CASE WHEN com_events = 'Неявка на комиссию' AND com_date BETWEEN '2024-01-01' and '2024-02-01' AND saldo_current = 0.00 THEN  1 ELSE 0 END) as g15,
sum(CASE WHEN com_events = 'Неявка на комиссию' AND com_date BETWEEN '2024-01-01' and '2024-02-01' AND saldo_current = 0.00 THEN  saldo_q ELSE 0.00 END) as g16,
sum(CASE WHEN com_events = 'Комиссия проведена' AND com_date BETWEEN '2024-01-01' and '2024-02-01' AND ofl is null THEN  1 ELSE 0 END) as g17,
sum(CASE WHEN com_events = 'Комиссия проведена' AND com_date BETWEEN '2024-01-01' and '2024-02-01' AND ofl is null THEN saldo_current ELSE 0.00 END) as g18,
sum(CASE WHEN saldo_current > 0.00 THEN 1 ELSE 0 END) as g19,
sum(CASE WHEN saldo_current > 0.00 THEN saldo_current ELSE 0.00 END) as g20,
sum(cnt_debt_emp_cur) as g19_1,
sum(sum_debt_emp_cur) as g20_1
FROM
(
SELECT
	r.sonoName,
	mnp.*,
    snp.saldo as saldo_current,
    snp2.saldo as saldo_q,
    es.sum_debt_emp as cnt_debt_emp_cur,
    es.cnt_debt_emp as sum_debt_emp_cur,
	es2.cnt_debt_emp as cnt_debt_emp_q,
    es2.sum_debt_emp as sum_debt_emp_q,
    cs.com_events,
    cs.com_date,
    f.original_filename as ofl
FROM m_np mnp

LEFT JOIN  	saldo_np snp 		ON mnp.inn = snp.inn and snp.sum_date = '2024-02-01'
LEFT JOIN  	saldo_np snp2 		ON mnp.inn = snp2.inn and snp2.sum_date = (SELECT * FROM min_sum_date)
LEFT JOIN 	emp_stats es		ON mnp.inn = es.inn  and es.debt_date = '2024-02-05'
LEFT JOIN 	emp_stats es2		ON mnp.inn = es2.inn  and es2.debt_date = '2024-01-15'
LEFT JOIN 	comm_states cs		ON mnp.inn = cs.inn 
LEFT JOIN 	files_stats f		ON mnp.inn = f.inn
LEFT JOIN 	regions r			on mnp.region = r.regionCode  			
) as sub1
group by region
order by region
) as ggg