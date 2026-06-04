<?php
$env = 'serv';
if ($env == 'mba') {
    $opts = array('host' => '172.16.238.12', 'user' => 'root', 'pass' => '', 'db' => 'top_debtors', 'charset' => 'utf8');
} elseif ($env = 'serv') {
    $opts = array('user' => 'root', 'pass' => 'Uran1101011', 'db' => 'top_debtors', 'charset' => 'utf8');
}
