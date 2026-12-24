<?php
require __DIR__ . '/../../includes/bootstrap.php';
require_role('admin');
require_post();
db_run('DELETE FROM menu WHERE item_name = ?', [input('item')]);
flash(input('item') . ' deleted from the menu.');
redirect('admin/menu/index.php');
