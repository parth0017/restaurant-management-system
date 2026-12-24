<?php
require __DIR__ . '/../../includes/bootstrap.php';
$user = require_role('admin');

$day = DateTime::createFromFormat('!Y-m-d', input('date')) ?: null;
$bills = $day ? db_all('SELECT * FROM bill WHERE date IN (?, ?)', [$day->format('j/F/Y'), $day->format('d/F/Y')]) : db_all('SELECT * FROM bill');
foreach ($bills as &$bill) {
    $bill['day'] = DateTime::createFromFormat('!j/F/Y', $bill['date']) ?: null;
}
unset($bill);
usort($bills, function ($a, $b) {
    return [$b['day'], $b['bid']] <=> [$a['day'], $a['bid']];
});

$title = 'Bills';
require ROOT . '/includes/header.php';
?>
<form class="toolbar" method="get">
    <label>Date<input type="date" name="date" value="<?= $day ? $day->format('Y-m-d') : '' ?>"></label>
    <button class="btn quiet">Show bills</button>
    <?php if ($day): ?><a href="index.php">Show all dates</a><?php endif; ?>
    <p class="sum"><?= count($bills) ?> <?= count($bills) === 1 ? 'bill' : 'bills' ?>, <strong><?= money(array_sum(array_column($bills, 'total_amount'))) ?></strong></p>
</form>
<?php if (!$bills): ?>
    <p class="empty"><?= $day ? 'No bills on ' . $day->format('j F Y') . '.' : 'No bills yet. They appear here after checkout.' ?></p>
<?php else: ?>
<table class="list">
    <thead><tr><th>Bill</th><th>Date</th><th>Table</th><th>Paid by</th><th class="num">Total</th><th></th></tr></thead>
    <tbody>
    <?php foreach ($bills as $b): ?>
        <tr>
            <td data-label="Bill"><strong><?= e($b['bid']) ?></strong></td>
            <td data-label="Date"><?= e($b['day'] ? $b['day']->format('j M Y') : $b['date']) ?></td>
            <td data-label="Table"><?= e($b['tid']) ?></td>
            <td data-label="Paid by"><?= e($b['P_Method'] ?: 'Not recorded') ?></td>
            <td data-label="Total" class="num"><?= money($b['total_amount']) ?></td>
            <td class="row-actions"><a href="view.php?bill=<?= e(rawurlencode($b['bid'])) ?>" target="_blank" aria-label="Open bill <?= e($b['bid']) ?>">Open PDF</a></td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>
<?php endif; ?>
<?php require ROOT . '/includes/footer.php';
