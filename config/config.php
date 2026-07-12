<?php

// Production-safe runtime settings.
$isLocal = in_array($_SERVER['HTTP_HOST'] ?? '', ['localhost','127.0.0.1'], true);
ini_set('display_errors', $isLocal ? '1' : '0');
ini_set('log_errors', '1');
ini_set('error_log', dirname(__DIR__).'/storage-error.log');
error_reporting(E_ALL);

if(session_status() !== PHP_SESSION_ACTIVE){
    ini_set('session.use_strict_mode', '1');
    ini_set('session.cookie_httponly', '1');
    ini_set('session.cookie_samesite', 'Lax');
    if(!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ini_set('session.cookie_secure', '1');
    session_start();
}

date_default_timezone_set("Asia/Kolkata");

define("SITE_NAME", "Laksh CRM");

define("BASE_URL", "http://localhost/laksh-crm/");

include "database.php";
require_once __DIR__."/security.php";

?>
