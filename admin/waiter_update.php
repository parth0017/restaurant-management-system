<?php
require_once __DIR__ . '/../includes/auth.php';
require_login('admin');
require_once __DIR__ . '/../config/database.php';

$id    = $_POST['wid'] ?? '';
$oldId = $_POST['ewid'] ?? '';
$name  = $_POST['wname'] ?? '';
$city  = $_POST['wcity'] ?? '';
$phone = $_POST['wcon'] ?? '';
$pass  = $_POST['wpass'] ?? '';

if ($pass === '') {
    // Blank means keep the current password.
    $stmt = mysqli_prepare($con, 'UPDATE waiter SET wid = ?, wname = ?, wcity = ?, w_con = ? WHERE wid = ?');
    mysqli_stmt_bind_param($stmt, 'sssss', $id, $name, $city, $phone, $oldId);
} else {
    $hash = password_hash($pass, PASSWORD_DEFAULT);
    $stmt = mysqli_prepare($con, 'UPDATE waiter SET wid = ?, wpassword = ?, wname = ?, wcity = ?, w_con = ? WHERE wid = ?');
    mysqli_stmt_bind_param($stmt, 'ssssss', $id, $hash, $name, $city, $phone, $oldId);
}

if (mysqli_stmt_execute($stmt)) {
    header('Location: system.php');
} else {
    echo 'Record not updated';
}
