<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../config/database.php';

log_in($con, 'chef', (string) ($_POST['fname'] ?? ''), (string) ($_POST['pwd'] ?? ''));
