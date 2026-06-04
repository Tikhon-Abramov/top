<?php
session_start();
require_once '../config.php';
require_once '../k.phar';
require_once('../SimpleXLSXGen.php');

ini_set('display_errors', 1);
error_reporting(E_ALL & ~E_DEPRECATED);

use Shuchkin\SimpleXLSXGen;

    $user = $_GET['user'] ?? null;

    if (empty($user)) {
        exit(json_encode(['success' => false, 'message' => 'Нет ключа.']));
    }

    $userdata = $db->getRow("SELECT id,username,isAdmin,region from users where `key`=?s", $user);
    if (!is_empty($userdata)) {
        $dates = $db->getAll("SELECT 
                                * 
                            FROM 
                                (SELECT
                                    DISTINCT debt_date,
                                    CASE WHEN 
                                        (debt_date = (SELECT 
                                                        MAX(orgs.debt_date) AS date 
                                                    FROM mo_organisations as orgs))
                                    THEN 
                                        1 
                                    ELSE 
                                        0 
                                    END AS is_max 
                                FROM 
                                    mo_organisations
                                ORDER BY 
                                    debt_date DESC)
                            AS dates");
        
        exit(json_encode(['success' => true, 'data' => $dates]));
    } else {
        exit(json_encode(['success' => false, 'message' => "Не найден пользователь."]));
    }
