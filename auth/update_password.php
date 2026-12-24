<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../config/database.php';

start_session();
$reset = $_SESSION['reset_ok'] ?? null;
if (!$reset || time() > $reset['expires']) {
    unset($_SESSION['reset_ok']);
    header('Location: forgot_password.php');
    exit;
}

$npass = (string) ($_POST['npass'] ?? '');
$cpass = (string) ($_POST['cpass'] ?? '');
if ($npass !== $cpass) {
    exit('Passwords do not match. <a href="new_password.php">Try again</a>');
}
if (!is_strong_password($npass)) {
    exit('Use at least 8 characters with a number, an uppercase and a lowercase letter. <a href="new_password.php">Try again</a>');
}

$a    = ACCOUNTS[$reset['role']];
$hash = password_hash($npass, PASSWORD_DEFAULT);
$stmt = mysqli_prepare($con, "UPDATE {$a['table']} SET {$a['password']} = ? WHERE {$a['id']} = ?");
mysqli_stmt_bind_param($stmt, 'ss', $hash, $reset['id']);
if (mysqli_stmt_execute($stmt)) {
    unset($_SESSION['reset_ok']);
    echo 'Password updated. <a href="' . $a['login'] . '">Log in</a>';
} else {
    echo 'Password not updated';
}
