<?php
require __DIR__ . '/../includes/bootstrap.php';
require_post();
$_SESSION = [];
session_regenerate_id(true);
flash('You are logged out.');
redirect('auth/login.php');
