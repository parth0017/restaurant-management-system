<?php
// Database connection. Override any value with an environment variable
// instead of writing a real password in this file.
$server   = getenv('DB_HOST') ?: 'localhost';
$user     = getenv('DB_USER') ?: 'root';
$password = getenv('DB_PASS') ?: '';
$db       = getenv('DB_NAME') ?: 'restaurant';

// The pages check query results themselves. PHP 8.1+ would otherwise stop
// with an exception on the first failed query.
mysqli_report(MYSQLI_REPORT_OFF);

$con = mysqli_connect($server, $user, $password, $db);

if (!$con) {
    ?>
    <script>
        alert("connection unsuccesful");
    </script>
    <?php
}
