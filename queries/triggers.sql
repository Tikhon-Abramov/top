CREATE TRIGGER `set_period_for_actions` BEFORE INSERT ON `actions`
 FOR EACH ROW SET NEW.period = (SELECT p.id FROM periods AS p WHERE p.is_active = 1)

CREATE TRIGGER `set_period_for_archive` BEFORE INSERT ON `archive`
 FOR EACH ROW SET NEW.period = (SELECT p.id FROM periods AS p WHERE p.is_active = 1)

CREATE TRIGGER `set_period_for_commissions` BEFORE INSERT ON `commissions`
 FOR EACH ROW SET NEW.period = (SELECT p.id FROM periods AS p WHERE p.is_active = 1)

CREATE TRIGGER `set_period_for_emp_stat` BEFORE INSERT ON `emp_stat`
 FOR EACH ROW SET NEW.period = (SELECT p.id FROM periods AS p WHERE p.is_active = 1)

CREATE TRIGGER `set_period_for_employees` BEFORE INSERT ON `employees`
 FOR EACH ROW SET NEW.period = (SELECT p.id FROM periods AS p WHERE p.is_active = 1)

CREATE TRIGGER `set_period_for_employees_12_23` BEFORE INSERT ON `employees_12_23`
 FOR EACH ROW SET NEW.period = (SELECT p.id FROM periods AS p WHERE p.is_active = 1)

CREATE TRIGGER `set_period_for_events` BEFORE INSERT ON `events`
 FOR EACH ROW SET NEW.period = (SELECT p.id FROM periods AS p WHERE p.is_active = 1)

CREATE TRIGGER `set_period_for_files` BEFORE INSERT ON `files`
 FOR EACH ROW SET NEW.period = (SELECT p.id FROM periods AS p WHERE p.is_active = 1)

CREATE TRIGGER `set_period_for_meta` BEFORE INSERT ON `meta`
 FOR EACH ROW SET NEW.period = (SELECT p.id FROM periods AS p WHERE p.is_active = 1)

CREATE TRIGGER `set_period_for_mo_employees` BEFORE INSERT ON `mo_employees`
 FOR EACH ROW SET NEW.period = (SELECT p.id FROM periods AS p WHERE p.is_active = 1)

CREATE TRIGGER `set_period_for_mo_organisaions` BEFORE INSERT ON `mo_organisations`
 FOR EACH ROW SET NEW.period = (SELECT p.id FROM periods AS p WHERE p.is_active = 1)

CREATE TRIGGER `set_period_for_mo_organisations_test` BEFORE INSERT ON `mo_organisations_test`
 FOR EACH ROW SET NEW.period = (SELECT p.id FROM periods AS p WHERE p.is_active = 1)

CREATE TRIGGER `set_period_for_oktmo` BEFORE INSERT ON `oktmo`
 FOR EACH ROW SET NEW.period = (SELECT p.id FROM periods AS p WHERE p.is_active = 1)

CREATE TRIGGER `set_period_for_okved` BEFORE INSERT ON `okved`
 FOR EACH ROW SET NEW.period = (SELECT p.id FROM periods AS p WHERE p.is_active = 1)

CREATE TRIGGER `set_period_for_saldo` BEFORE INSERT ON `saldo`
 FOR EACH ROW SET NEW.period = (SELECT p.id FROM periods AS p WHERE p.is_active = 1)

CREATE TRIGGER `set_period_for_tickets` BEFORE INSERT ON `tickets`
 FOR EACH ROW SET NEW.period = (SELECT p.id FROM periods AS p WHERE p.is_active = 1)

CREATE TRIGGER `set_period_for_tickets_messages` BEFORE INSERT ON `tickets_messages`
 FOR EACH ROW SET NEW.period = (SELECT p.id FROM periods AS p WHERE p.is_active = 1)
