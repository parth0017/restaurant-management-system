<?php
require __DIR__ . '/../../includes/bootstrap.php';
require_role('admin');
require_post();
$role = input('role');
if (in_array($role, STAFF_ROLES, true)) {
    $a = ACCOUNTS[$role];
    db_run("DELETE FROM {$a['table']} WHERE {$a['id']} = ?", [input('id')]);
    flash('Staff member deleted.');
}
redirect('admin/staff/index.php');
