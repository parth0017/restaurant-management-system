<?php
// Run once on a database made before passwords were hashed:
//   php database/hash_passwords.php
// It is safe to run again. Already hashed passwords are skipped.
if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit;
}
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../config/database.php';

if (!$con) {
    exit("Could not connect to the database\n");
}
foreach (ACCOUNTS as $a) {
    if (!mysqli_query($con, "ALTER TABLE `{$a['table']}` MODIFY `{$a['password']}` varchar(255) NOT NULL")) {
        exit("Could not update table {$a['table']}: " . mysqli_error($con) . "\n");
    }
    $rows = mysqli_fetch_all(mysqli_query($con, "SELECT {$a['id']} AS id, {$a['password']} AS password FROM {$a['table']}"), MYSQLI_ASSOC);
    $stmt = mysqli_prepare($con, "UPDATE {$a['table']} SET {$a['password']} = ? WHERE {$a['id']} = ?");
    $done = 0;
    foreach ($rows as $row) {
        if (password_get_info($row['password'])['algoName'] !== 'unknown') {
            continue;
        }
        $hash = password_hash($row['password'], PASSWORD_DEFAULT);
        mysqli_stmt_bind_param($stmt, 'ss', $hash, $row['id']);
        mysqli_stmt_execute($stmt);
        $done++;
    }
    echo "{$a['table']}: $done password(s) hashed\n";
}
