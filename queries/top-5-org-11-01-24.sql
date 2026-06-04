Select * from
(
 SELECT
					org.region as reg,
                    org.inn as inn,
                    org.name as name,
                    org.avr_headcnt as all_emps,
					org.cnt_debt_emp as debt_emps,
                    round(((org.cnt_debt_emp / org.avr_headcnt)), 4) as percent,
                    org.sum_debt_emp as sum,
                    org.debt_date as debt_date,
					row_number() over (PARTITION BY org.region ORDER BY org.sum_debt_emp desc) as num

                FROM 
                mo_organisations as org
                where debt_date = (select max(debt_date) from mo_organisations) 
 ) as sub
where sub.num < 6;