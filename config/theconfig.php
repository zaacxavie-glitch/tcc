<?php
define('DB_HOST', 'localhost');
define('DB_NAME', 'bluecrest');
define('DB_USER', 'root');
define('DB_PASS', '');

$con = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
if ($con->connect_errno) {
    die('Failed to connect to MySQL: ' . $con->connect_error);
}
