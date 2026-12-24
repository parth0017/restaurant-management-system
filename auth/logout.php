<?php
require_once __DIR__ . '/../includes/auth.php';

start_session();
$role = $_GET['role'] ?? 'admin';
if (!is_string($role) || !isset(ACCOUNTS[$role])) {
    $role = 'admin';
}
unset($_SESSION['logged_in'][$role], $_SESSION[ACCOUNTS[$role]['session']]);
session_regenerate_id(true);
header('Location: ' . ACCOUNTS[$role]['login']);
