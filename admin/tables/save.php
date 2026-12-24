<?php
// Adds a table, or changes the seats when a table is given.
require __DIR__ . '/../../includes/bootstrap.php';
require_role('admin');
require_post();

$seats = filter_var(input('capacity'), FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 50]]);
if (!$seats) {
    flash('Enter between 1 and 50 seats.', 'error');
} elseif (input('table') !== '') {
    db_run('UPDATE tbl SET capacity = ? WHERE table_no = ?', [$seats, input('table')]);
    flash('Table ' . input('table') . " now has $seats seats.");
} else {
    $last = 0;
    foreach (db_all('SELECT table_no FROM tbl') as $t) {
        $last = max($last, (int) preg_replace('/\D/', '', $t['table_no']));
    }
    $tableNo = 'T' . ($last + 1);
    db_run('INSERT INTO tbl (table_no, capacity) VALUES (?, ?)', [$tableNo, $seats]);
    flash("Table $tableNo added.");
}
redirect('admin/tables/index.php');
