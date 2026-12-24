<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../config/database.php';

log_in($con, 'admin', (string) ($_POST['aname'] ?? ''), (string) ($_POST['pwd'] ?? ''));
