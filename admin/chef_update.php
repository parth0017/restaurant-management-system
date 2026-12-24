<?php
require_once __DIR__ . '/../includes/auth.php';
require_login('admin');
require_once __DIR__ . '/../config/database.php';

$id    = $_POST['cid'] ?? '';
$oldId = $_POST['ecid'] ?? '';
$name  = $_POST['cname'] ?? '';
$city  = $_POST['ccity'] ?? '';
$phone = $_POST['ccon'] ?? '';
$pass  = $_POST['cpass'] ?? '';

if ($pass === '') {
    // Blank means keep the current password.
    $stmt = mysqli_prepare($con, 'UPDATE chef SET chef_id = ?, chef_name = ?, chef_city = ?, chef_cno = ? WHERE chef_id = ?');
    mysqli_stmt_bind_param($stmt, 'sssss', $id, $name, $city, $phone, $oldId);
} else {
    $hash = password_hash($pass, PASSWORD_DEFAULT);
    $stmt = mysqli_prepare($con, 'UPDATE chef SET chef_id = ?, chef_password = ?, chef_name = ?, chef_city = ?, chef_cno = ? WHERE chef_id = ?');
    mysqli_stmt_bind_param($stmt, 'ssssss', $id, $hash, $name, $city, $phone, $oldId);
}

if (mysqli_stmt_execute($stmt)) {
    header('Location: system.php');
} else {
    echo 'Record not updated';
}
