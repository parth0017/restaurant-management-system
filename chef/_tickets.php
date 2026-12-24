<?php // One ticket for each table with dishes to cook, oldest first. Needs $tickets. ?>
<?php if (!$tickets): ?><p class="empty">Nothing to cook right now. New orders appear here by themselves.</p><?php endif; ?>
<?php foreach ($tickets as $tableNo => $items): ?>
<section class="ticket">
    <h2>Table <?= e($tableNo) ?></h2>
    <ul>
        <?php foreach ($items as $item): ?>
            <li>
                <span class="qty"><?= (int) $item['quantity'] ?></span>
                <strong><?= e($item['item_name']) ?></strong>
                <form action="done.php" method="post">
                    <?= csrf_field() ?>
                    <input type="hidden" name="id" value="<?= (int) $item['oder_id'] ?>">
                    <input type="hidden" name="quantity" value="<?= (int) $item['quantity'] ?>">
                    <button class="btn done" id="done-<?= (int) $item['oder_id'] ?>" aria-label="<?= e($item['item_name']) ?> done"><?= icon('check') ?>Done</button>
                </form>
            </li>
        <?php endforeach; ?>
    </ul>
</section>
<?php endforeach; ?>
