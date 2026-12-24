<?php
// Bill to show the guest before they pay. Nothing is saved.
require __DIR__ . '/../includes/bootstrap.php';
require_role('admin');
require ROOT . '/includes/bill.php';

$items = order_items(input('table'));
if (!$items) {
    redirect('orders/index.php');
}
header('Content-Type: application/pdf');
echo bill_pdf('Not paid yet', input('table'), $items, order_total($items), '');
