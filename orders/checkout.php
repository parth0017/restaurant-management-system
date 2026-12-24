<?php
require __DIR__ . '/../includes/bootstrap.php';
$user = require_role('admin');
require ROOT . '/includes/bill.php';

$table = find_table(input('table'));
if (!$table) {
    flash('That table does not exist.', 'error');
    redirect('orders/index.php');
}
$tableNo = $table['table_no'];
$here = 'orders/checkout.php?table=' . rawurlencode($tableNo);
$items = order_items($tableNo);
if (!$items) {
    flash("Table $tableNo has nothing to pay for.", 'error');
    redirect('orders/index.php');
}
$total = order_total($items);

if (is_post()) {
    check_csrf();
    $method = input('method');
    if (!in_array($method, PAYMENT_METHODS, true)) {
        flash('Choose how the guest is paying.', 'error');
        redirect($here);
    }
    if (input('total') !== (string) $total) {
        flash('The order changed while you were here. Check the new total.', 'error');
        redirect($here);
    }
    $billNo = save_bill($tableNo, $items, $total, $method);
    flash("Payment saved. Table $tableNo is free.", 'success', 'admin/bills/view.php?bill=' . $billNo, "Open bill $billNo");
    redirect('orders/index.php');
}

$cooking = count(array_filter($items, function ($item) {
    return !$item['status'];
}));
$title = 'Checkout, table ' . $tableNo;
$actions = '<a class="btn quiet" href="table.php?table=' . e(rawurlencode($tableNo)) . '">Back to order</a>';
require ROOT . '/includes/header.php';
?>
<?php if ($cooking): ?><p class="notice warn"><?= $cooking === 1 ? '1 dish is' : "$cooking dishes are" ?> still cooking for this table.</p><?php endif; ?>
<div class="checkout">
    <div class="ticket">
        <h2>Table <?= e($tableNo) ?></h2>
        <ul>
            <?php foreach ($items as $item): ?>
                <li>
                    <div><strong><?= e($item['item_name']) ?></strong><span><?= (int) $item['quantity'] ?> × <?= money($item['price']) ?></span></div>
                    <span class="line-total"><?= money($item['quantity'] * $item['price']) ?></span>
                </li>
            <?php endforeach; ?>
        </ul>
        <p class="total"><span>Total</span><strong><?= money($total) ?></strong></p>
        <a class="btn quiet" href="preview.php?table=<?= e(rawurlencode($tableNo)) ?>" target="_blank">Print bill for the guest</a>
    </div>
    <form class="panel" method="post">
        <?= csrf_field() ?>
        <input type="hidden" name="total" value="<?= $total ?>">
        <fieldset class="segmented">
            <legend>Paying by</legend>
            <?php foreach (PAYMENT_METHODS as $method): ?>
                <label><input type="radio" name="method" value="<?= $method ?>" required><span><?= $method ?></span></label>
            <?php endforeach; ?>
        </fieldset>
        <button class="btn primary">Take <?= money($total) ?></button>
        <small>This saves the bill and frees the table.</small>
    </form>
</div>
<?php require ROOT . '/includes/footer.php';
