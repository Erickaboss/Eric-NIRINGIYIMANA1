<?php
// src/config.php
session_start();


$DB_HOST = getenv('DB_HOST') ?: 'db';
$DB_USER = getenv('DB_USER') ?: 'root';
$DB_PASS = getenv('DB_PASS') ?: 'rootpassword';
$DB_NAME = getenv('DB_NAME') ?: '25rp18260_shareride_db';


$mysqli = new mysqli($DB_HOST, $DB_USER, $DB_PASS, $DB_NAME);
if ($mysqli->connect_errno) {
die("Database connection failed: " . $mysqli->connect_error);
}
?>