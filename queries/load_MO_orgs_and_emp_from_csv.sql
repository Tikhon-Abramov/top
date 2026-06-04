#Загрузка данных о сотрудниках-должниках по всем организациям
TRUNCATE top_debtors.mo_employees; #Очищаем каждый раз таблицу для хранения только актуальных данных по ФЛ
load data infile 'D:\\ProgramData\\MySQL\\MySQL Server 8.0\\Uploads\\emp.csv' 
into table top_debtors.mo_employees
fields terminated by ';'
enclosed by '$'
lines terminated by '\r\n'
ignore 1 rows
(org_inn,emp_inn,emp_kno,emp_name,@emp_saldo,@emp_saldo_date)
set
emp_saldo = replace(@emp_saldo, ',','.')*(-1),
emp_saldo_date = str_to_date(@emp_saldo_date, '%d.%m.%Y %H:%i:%s'), 
id = null;

#Загрузка данных об организациях (все БО и остальные орг-ии с численностью более 100) для рейтинга МО
load data infile 'D:\\ProgramData\\MySQL\\MySQL Server 8.0\\Uploads\\org_2024-01-12.csv'
into table top_debtors.mo_organisations
fields terminated by ';'
enclosed by '$'
lines terminated by '\r\n'
ignore 1 rows
(inn,kpp,name,address,region,kno,@avr,@oktmo,@isbudget)
set
avr_headcnt = convert(@avr,signed),
oktmo = @oktmo,
oktmo_tl = concat(left(@oktmo,5),'000'),
is_budget = if(@isbudget='1',1,0),
#Надо добавить в csv-дату задолженности
debt_date = '2024-01-12',
id = null;

#Записываем данные о численности должников и сумме их задолженноти из таблицы mo_employees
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
    orgs.sum_debt_emp = res.sum;
