<?php
// The current order for one table. Needs $table, $items and $user.
$count = array_sum(array_column($items, 'quantity'));
$total = order_total($items);
?>
<button class="ticket-bar" type="button" data-toggle="ticket-open">
    <span><?= $count ?> <?= $count === 1 ? 'item' : 'items' ?></span><strong><?= money($total) ?></strong><span class="open-label">View order</span><span class="close-label">Back to menu</span>
</button>
<div class="ticket">
    <h2>Order for <?= e($table['table_no']) ?></h2>
    <?php if (!$items): ?>
        <p class="empty">Nothing ordered yet. Tap a dish to add it.</p>
    <?php endif; ?>
    <ul>
        <?php foreach ($items as $item): $id = (int) $item['oder_id']; ?>
            <li>
                <div>
                    <strong><?= e($item['item_name']) ?></strong>
                    <span class="state <?= $item['status'] ? 'ready' : 'cooking' ?>"><?= $item['status'] ? 'Ready' : 'Cooking' ?></span>
                </div>
                <form class="stepper" action="update.php" method="post" data-order>
                    <?= csrf_field() ?>
                    <input type="hidden" name="table" value="<?= e($table['table_no']) ?>">
                    <input type="hidden" name="item" value="<?= e($item['item_name']) ?>">
                    <input type="hidden" name="id" value="<?= $id ?>">
                    <button id="less-<?= $id ?>" name="action" value="less" aria-label="One less <?= e($item['item_name']) ?>"><?= icon('minus') ?></button>
                    <output><?= (int) $item['quantity'] ?></output>
                    <button id="more-<?= $id ?>" name="action" value="add" aria-label="One more <?= e($item['item_name']) ?>"><?= icon('plus') ?></button>
                </form>
                <span class="line-total"><?= money($item['quantity'] * $item['price']) ?></span>
            </li>
        <?php endforeach; ?>
    </ul>
    <?php if ($items): ?>
        <p class="total"><span>Total</span><strong><?= money($total) ?></strong></p>
        <?php if ($user['role'] === 'admin'): ?>
            <a class="btn primary" href="checkout.php?table=<?= e(rawurlencode($table['table_no'])) ?>">Go to checkout</a>
        <?php endif; ?>
    <?php endif; ?>
</div>
