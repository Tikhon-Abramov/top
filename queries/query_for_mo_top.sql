SELECT 
        mo_orgs.oktm,
        o.name,
        mo_orgs.inn,
        count(mo_orgs.inn) as moorgcnt,
        sum(avr_headcnt) as moempcntall,
        sum(empdebtall) as moempdebtall,
        sum(empdebtall) / sum(avr_headcnt) as percentdebt,
        sum(empsaldoall) as moempsaldoall
        from    
        (
        select
            mo.*,
            oktmo_tl as oktm,
            sum(me.emp_saldo) as empsaldoall,
            count(me.id) as empdebtall
            from
                mo_organisations mo
            left join mo_employees me on
                mo.inn = me.org_inn
            WHERE
                region = ?s
            AND 
            	mo.debt_date in (SELECT MAX(orgs.debt_date) FROM mo_organisations as orgs)
            group by
                mo.inn
                ) as mo_orgs
            left join (SELECT * FROM oktmo WHERE date in (SELECT MAX(ok.date) FROM oktmo as ok) = 1) as o on
            mo_orgs.oktm = o.code
            group by
            mo_orgs.oktm
            order by percentdebt, moempsaldoall