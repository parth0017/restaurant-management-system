<?php
// Every page starts here: settings, helpers, database, session and login checks.
define('ROOT', str_replace('\\', '/', dirname(__DIR__)));

require_once ROOT . '/config/app.php';
require_once ROOT . '/includes/functions.php';
set_exception_handler('show_error_page');
require_once ROOT . '/config/database.php';
require_once ROOT . '/includes/auth.php';

date_default_timezone_set(APP_TIMEZONE);
session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax']);
session_start();
