UPDATE top_debtors.meta as m
JOIN top_debtors.temp_meta as tt on m.inn = tt.inn
set m.kno = tt.kno;