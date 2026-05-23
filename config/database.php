<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', '1');

define('BASE_URL', '/web');

define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'forum');

date_default_timezone_set('Asia/Jakarta');

$db = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
if ($db->connect_errno) {
    die('Database connection failed: ' . $db->connect_error);
}
$db->set_charset('utf8mb4');

function db()
{
    global $db;
    return $db;
}
