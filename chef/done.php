<?php
require __DIR__ . '/../includes/bootstrap.php';
require_role('chef');
require_post();

// The quantity must match what the chef saw, in case more were ordered since.
$stmt = db_run('UPDATE cart SET status = 1 WHERE oder_id = ? AND quantity = ? AND status = 0', [input('id'), input('quantity')]);
if ($stmt->affected_rows === 0) {
    flash('That order changed. Check the ticket again.', 'error');
}
redirect('chef/dashboard.php');
