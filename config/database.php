<?php
// Database connection. Override any value with an environment variable
// instead of writing a real password in this file.
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

$con = mysqli_connect(
    getenv('DB_HOST') ?: 'localhost',
    getenv('DB_USER') ?: 'root',
    getenv('DB_PASS') ?: '',
    getenv('DB_NAME') ?: 'restaurant'
);
mysqli_set_charset($con, 'utf8mb4');
