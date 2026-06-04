UPDATE
	meta m,
    `inn-oktmo` as io
SET
	m.oktmo = io.oktmo
WHERE
	m.inn = io.inn
AND
	m.period = (select id from periods where is_active = 1)