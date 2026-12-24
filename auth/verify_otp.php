<?php
require_once __DIR__ . '/../includes/auth.php';

start_session();
$reset = $_SESSION['reset'] ?? null;

if (!$reset || time() > $reset['expires'] || $reset['tries'] >= 5) {
    unset($_SESSION['reset']);
    exit('Wrong or expired OTP. <a href="forgot_password.php">Request a new one</a>');
}
if (!password_verify((string) ($_POST['otp'] ?? ''), $reset['otp'])) {
    $_SESSION['reset']['tries']++;
    exit('Wrong or expired OTP. <a href="otp_form.php">Try again</a>');
}

unset($_SESSION['reset']);
session_regenerate_id(true);
$_SESSION['reset_ok'] = ['role' => $reset['role'], 'id' => $reset['id'], 'expires' => time() + 600];
header('Location: new_password.php');
