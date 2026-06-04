<?php
session_start();
$_SESSION["top-debts"] = null;

header('Location: login.php');
exit;
