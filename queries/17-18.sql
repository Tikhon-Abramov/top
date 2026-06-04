With ranked_commissions as (
    SELECT INN
    FROM
		(SELECT id, inn, com_events,
				ROW_NUMBER() OVER (PARTITION BY inn ORDER BY action_date DESC, id DESC) AS rnc
		FROM commissions
		WHERE period = 3) as r
	WHERE rnc = 1 and com_events = 'Комиссия проведена'),
first_month_saldo AS (
    SELECT 	inn, saldo
	FROM 
		(select inn, saldo,
			#определяем максимальный возможный месяц в сальдо и для этого месяца определяем минимальную дату
            row_number() over(partition by inn order by extract(YEAR_MONTH from sum_date) desc, sum_date asc) as first_month_date_rank
		from saldo
		where period = 3) as fm
    #оставляем только первое контрольное число в последнем месяце
	WHERE first_month_date_rank = 1),
np_with_files as (
	SELECT distinct inn
	FROM top_debtors.files
	where period = 3),
meta_info as(
	select inn, region
	from meta
	where period = 3)
 
Select 
	m.region,
    count(rc.inn) as cnt_np,
    sum(fms.saldo) as total_ens
FROM ranked_commissions rc
left join np_with_files as nwf 		on rc.inn = nwf.inn
left join meta_info as m 			on rc.inn = m.inn
left join first_month_saldo as fms 	on rc.inn = fms.inn
where nwf.inn is null
group by m.region
order by region