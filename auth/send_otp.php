<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../config/database.php';

start_session();
$role  = $_POST['role'] ?? 'admin';
$email = (string) ($_POST['mail'] ?? '');
if (!is_string($role) || !isset(ACCOUNTS[$role])) {
    $role = 'admin';
}

unset($_SESSION['reset'], $_SESSION['reset_ok']);
$account = find_account($con, $role, $email);

// The next page looks the same whether or not the account exists.
if ($account) {
    $otp = (string) random_int(100000, 999999);
    $_SESSION['reset'] = [
        'role'    => $role,
        'id'      => $account['id'],
        'otp'     => password_hash($otp, PASSWORD_DEFAULT),
        'expires' => time() + 600,
        'tries'   => 0,
    ];
    if (!mail($account['id'], 'Your password reset code', "Your code is $otp. It expires in 10 minutes.")) {
        error_log('Password reset email could not be sent. Check the mail settings in php.ini.');
    }
}
header('Location: otp_form.php');
