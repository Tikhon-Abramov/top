Truncate top_debtors.employees;
load data infile 'D:\\ProgramData\\MySQL\\MySQL Server 8.0\\Uploads\\gmo_hoa_2urov_dolg_inn.csv' #Не забываем указать правильное имя файла!
into table top_debtors.employees #Не забываем указать правильное имя таблицы
fields terminated by ';'
enclosed by '"'
lines terminated by '\r\n'
ignore 1 rows
(@a, org_inn, @b, @c, @d, @e, emp_inn, emp_name, emp_kno, @emp_saldo, @f, @g, @org_kpp, @emp_saldo_date)
set id=null,
emp_saldo = replace(@emp_saldo, ',','.')*(-1),
org_kpp = @org_kpp,
emp_saldo_date = STR_TO_DATE(@emp_saldo_date, '%d/%m/%Y %H:%i:%s');