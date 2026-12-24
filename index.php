<?php
require __DIR__ . '/includes/bootstrap.php';

$user = current_user();
redirect($user ? ACCOUNTS[$user['role']]['home'] : 'auth/login.php');
