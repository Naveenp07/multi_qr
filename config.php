<?php
// Adjust to your environment
$DB_HOST = "localhost";
$DB_USER = "root";
$DB_PASS = "";
$DB_NAME = "qr_multitype";
$DB_PORT = 3306;

define('BASE_URL', 'http://localhost/multi_qr_generator/');

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
$conn = new mysqli($DB_HOST, $DB_USER, $DB_PASS, $DB_NAME, $DB_PORT);
$conn->set_charset('utf8mb4');
date_default_timezone_set('Asia/Kolkata');
?>