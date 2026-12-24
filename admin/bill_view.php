<?php
require_once __DIR__ . '/../includes/auth.php';
require_login('admin');

$bill = basename((string) ($_GET['bill'] ?? ''));
$path = __DIR__ . '/../storage/bills/' . $bill;
if (!preg_match('/^\w+\.pdf$/', $bill) || !is_file($path)) {
    http_response_code(404);
    exit('Bill not found');
}
header('Content-Type: application/pdf');
header('Content-Disposition: inline; filename="' . $bill . '"');
readfile($path);
