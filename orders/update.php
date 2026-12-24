<?php
// Adds or removes one item on a table's order.
require __DIR__ . '/../includes/bootstrap.php';
$user = require_role('admin', 'waiter');
require_post();

$table = find_table(input('table'));
if (!$table) {
    flash('That table does not exist.', 'error');
    redirect('orders/index.php');
}
$tableNo = $table['table_no'];

if (input('action') === 'less') {
    db_run('UPDATE cart SET quantity = quantity - 1 WHERE oder_id = ? AND table_id = ?', [input('id'), $tableNo]);
    db_run('DELETE FROM cart WHERE oder_id = ? AND table_id = ? AND quantity < 1', [input('id'), $tableNo]);
} elseif (input('action') === 'add') {
    $dish = db_one('SELECT * FROM menu WHERE item_name = ?', [input('item')]);
    if ($dish) {
        // Drinks skip the kitchen. A dish that was already served starts a new line,
        // so the kitchen sees the extra one.
        $status = is_drink($dish['categories']) ? 1 : 0;
        $line = db_one('SELECT oder_id FROM cart WHERE table_id = ? AND item_name = ? AND price = ? AND status = ?',
            [$tableNo, $dish['item_name'], $dish['price'], $status]);
        if ($line) {
            db_run('UPDATE cart SET quantity = quantity + 1 WHERE oder_id = ?', [$line['oder_id']]);
        } else {
            db_run('INSERT INTO cart (table_id, item_name, quantity, price, status) VALUES (?, ?, 1, ?, ?)',
                [$tableNo, $dish['item_name'], $dish['price'], $status]);
        }
    } elseif (($_SERVER['HTTP_X_REQUESTED_WITH'] ?? '') !== 'fetch') {
        flash('That dish is no longer on the menu.', 'error');
    }
}

if (($_SERVER['HTTP_X_REQUESTED_WITH'] ?? '') === 'fetch') {
    $items = order_items($tableNo);
    require __DIR__ . '/_ticket.php';
    exit;
}
redirect('orders/table.php?table=' . rawurlencode($tableNo));
