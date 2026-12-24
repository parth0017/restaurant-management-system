<?php // The table plan. Needs $tables. Refreshed on its own by app.js. ?>
<?php if (!$tables): ?><p class="empty">No tables yet. An admin can add them on the Tables page.</p><?php endif; ?>
<?php foreach ($tables as $t):
    $busy = $t['items'] > 0;
    $top = (int) ceil(min($t['capacity'], 12) / 2);
    $bottom = min($t['capacity'], 12) - $top;
?>
<a class="table-tile<?= $busy ? ' busy' : '' ?>" id="table-<?= e($t['table_no']) ?>" href="table.php?table=<?= e(rawurlencode($t['table_no'])) ?>">
    <span class="seats" aria-hidden="true"><?= str_repeat('<i></i>', $top) ?></span>
    <span class="table-top">
        <strong><?= e($t['table_no']) ?></strong>
        <?php if ($busy): ?>
            <span><?= money($t['total']) ?></span>
            <span class="state <?= $t['cooking'] ? 'cooking' : 'ready' ?>"><?= $t['cooking'] ? $t['cooking'] . ' cooking' : 'All ready' ?></span>
        <?php else: ?>
            <span class="state free">Free, seats <?= (int) $t['capacity'] ?></span>
        <?php endif; ?>
    </span>
    <span class="seats" aria-hidden="true"><?= str_repeat('<i></i>', $bottom) ?></span>
</a>
<?php endforeach; ?>
