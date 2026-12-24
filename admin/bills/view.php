<?php
require __DIR__ . '/../../includes/bootstrap.php';
require_role('admin');

$bill = db_one('SELECT Bill_name FROM bill WHERE bid = ?', [input('bill')]);
$file = $bill ? ROOT . '/storage/bills/' . basename($bill['Bill_name']) : '';
if (!$bill || !is_file($file)) {
    flash('The PDF for that bill is missing.', 'error');
    redirect('admin/bills/index.php');
}
header('Content-Type: application/pdf');
header('Content-Disposition: inline; filename="' . basename($file) . '"');
readfile($file);
