UPDATE top_debtors.mo_organisations AS orgs
JOIN (
    SELECT 
    	org.inn as inn,
    	count(emp.emp_inn) as debt_emps,
    	sum(emp.emp_saldo) as sum
	FROM 
    ( 
		SELECT * 
		FROM 	top_debtors.mo_organisations
    		WHERE debt_date = (SELECT max(debt_date) FROM top_debtors.mo_organisations)) AS org 
    	LEFT JOIN top_debtors.mo_employees AS emp ON org.inn = emp.org_inn 
    GROUP BY org.inn) AS res on orgs.inn = res.inn
SET
	orgs.cnt_debt_emp = res.debt_emps,
    orgs.sum_debt_emp = res.sum