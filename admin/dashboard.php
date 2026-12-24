<?php
require __DIR__ . '/../includes/bootstrap.php';
$user = require_role('admin');

$today = db_all('SELECT * FROM bill WHERE date = ?', [date('j/F/Y')]);
$tables = all_tables();
$open = array_filter($tables, function ($t) {
    return $t['items'] > 0;
});
$cooking = db_one('SELECT COALESCE(SUM(quantity), 0) AS n FROM cart WHERE status = 0')['n'];
$waiting = db_one('SELECT (SELECT COUNT(*) FROM waiter WHERE active = 0) + (SELECT COUNT(*) FROM chef WHERE active = 0) AS n')['n'];

$title = 'Dashboard';
$actions = '<p class="head-note">' . date('l, j F Y') . '</p>';
require ROOT . '/includes/header.php';
?>
<?php if ($waiting): ?><p class="notice warn"><?= $waiting == 1 ? '1 person is' : "$waiting people are" ?> waiting for approval. <a href="staff/index.php">Review staff</a></p><?php endif; ?>
<section class="today">
    <p class="takings"><span>Taken today</span><strong><?= money(array_sum(array_column($today, 'total_amount'))) ?></strong><span>from <?= count($today) ?> <?= count($today) === 1 ? 'bill' : 'bills' ?></span></p>
    <dl>
        <div><dt>Tables in use</dt><dd><?= count($open) ?> of <?= count($tables) ?></dd></div>
        <div><dt>Dishes cooking</dt><dd><?= (int) $cooking ?></dd></div>
        <div><dt>Still to pay</dt><dd><?= money(array_sum(array_column($open, 'total'))) ?></dd></div>
    </dl>
</section>
<div class="columns">
    <section class="panel">
        <h2>Tables in use</h2>
        <?php if (!$open): ?><p class="empty">Every table is free. <a href="../orders/index.php">Start an order</a></p><?php else: ?>
        <ul class="rows">
            <?php foreach ($open as $t): ?>
                <li><a href="../orders/table.php?table=<?= e(rawurlencode($t['table_no'])) ?>"><strong><?= e($t['table_no']) ?></strong>
                    <span class="state <?= $t['cooking'] ? 'cooking' : 'ready' ?>"><?= $t['cooking'] ? $t['cooking'] . ' cooking' : 'All ready' ?></span>
                    <span class="num"><?= money($t['total']) ?></span></a></li>
            <?php endforeach; ?>
        </ul>
        <?php endif; ?>
    </section>
    <section class="panel">
        <h2>Paid today</h2>
        <?php if (!$today): ?><p class="empty">No bills yet today.</p><?php else: ?>
        <ul class="rows">
            <?php foreach (array_slice(array_reverse($today), 0, 6) as $b): ?>
                <li><a href="bills/view.php?bill=<?= e(rawurlencode($b['bid'])) ?>"><strong><?= e($b['bid']) ?></strong>
                    <span><?= e($b['P_Method'] ?: 'Not recorded') ?></span><span class="num"><?= money($b['total_amount']) ?></span></a></li>
            <?php endforeach; ?>
        </ul>
        <?php endif; ?>
    </section>
</div>
<?php require ROOT . '/includes/footer.php';
