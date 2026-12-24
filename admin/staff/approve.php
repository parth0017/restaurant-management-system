<?php
require __DIR__ . '/../../includes/bootstrap.php';
require_role('admin');
require_post();
$role = input('role');
if (in_array($role, STAFF_ROLES, true)) {
    $a = ACCOUNTS[$role];
    db_run("UPDATE {$a['table']} SET active = 1 WHERE {$a['id']} = ?", [input('id')]);
    flash('Approved. They can log in now.');
}
redirect('admin/staff/index.php');
