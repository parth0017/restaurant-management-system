<?php
require_once __DIR__ . '/../config/database.php';

$name  = $_POST['fname'] ?? '';
$city  = $_POST['city'] ?? '';
$num   = $_POST['mobile'] ?? '';
$email = $_POST['email'] ?? '';
$pass  = $_POST['pwd'] ?? '';

if ($email === '' || $pass === '') {
    exit('Email and password are required');
}

$hash = password_hash($pass, PASSWORD_DEFAULT);
$stmt = mysqli_prepare($con, 'INSERT INTO chef (chef_id, chef_password, chef_name, chef_city, chef_cno) VALUES (?, ?, ?, ?, ?)');
mysqli_stmt_bind_param($stmt, 'sssss', $email, $hash, $name, $city, $num);

if (mysqli_stmt_execute($stmt)) {
    header('Location: chef_login.html');
} else {
    echo 'Record not inserted';
}
