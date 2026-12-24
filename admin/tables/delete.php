<?php
require __DIR__ . '/../../includes/bootstrap.php';
require_role('admin');
require_post();
$tableNo = input('table');
if (order_items($tableNo)) {
    flash("Table $tableNo has an open order. Take payment or clear the order first.", 'error');
} else {
    db_run('DELETE FROM tbl WHERE table_no = ?', [$tableNo]);
    flash("Table $tableNo deleted.");
}
redirect('admin/tables/index.php');
