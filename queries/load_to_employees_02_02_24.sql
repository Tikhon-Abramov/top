Truncate top_debtors_test.employees;
load data infile 'D:\\ProgramData\\MySQL\\MySQL Server 8.0\\Uploads\\emp_02_02_24.csv' #Не забываем указать правильное имя файла!
into table top_debtors_test.employees #Не забываем указать правильное имя таблицы
fields terminated by ';'
enclosed by '"'
lines terminated by '\r\n'
ignore 1 rows
(@emp_saldo_date, @a, @b, @c, org_inn,  @d, @org_kpp, @e, @f, @g, @h, emp_inn, emp_name, @j, @emp_saldo)
set id=null,
emp_saldo = replace(@emp_saldo, ',','.')*(-1),
org_kpp = @org_kpp,
emp_saldo_date = STR_TO_DATE(@emp_saldo_date, '%d.%m.%Y %H:%i:%s');