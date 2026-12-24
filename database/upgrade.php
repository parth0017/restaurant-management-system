<?php
// Updates a database from an earlier version of this project. Back it up first, then run:
//   php database/upgrade.php
// It keeps your data and is safe to run again.
if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit;
}
define('ROOT', dirname(__DIR__));
require ROOT . '/includes/functions.php';
require ROOT . '/config/database.php';
require ROOT . '/includes/auth.php';

foreach (ACCOUNTS as $role => $a) {
    mysqli_query($con, "ALTER TABLE `{$a['table']}` MODIFY `{$a['password']}` varchar(255) NOT NULL");
    if (in_array($role, STAFF_ROLES, true) && !db_all("SHOW COLUMNS FROM `{$a['table']}` LIKE 'active'")) {
        mysqli_query($con, "ALTER TABLE `{$a['table']}` ADD `active` tinyint(1) NOT NULL DEFAULT 1");
    }
    $done = 0;
    foreach (db_all("SELECT {$a['id']} AS id, {$a['password']} AS password FROM {$a['table']}") as $row) {
        if (password_get_info($row['password'])['algoName'] === 'unknown') {
            set_password($role, $row['id'], $row['password']);
            $done++;
        }
    }
    echo ucfirst($role) . ": $done password(s) hashed\n";
}
echo "Database is up to date\n";
