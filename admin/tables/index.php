<?php
require __DIR__ . '/../../includes/bootstrap.php';
$user = require_role('admin');
$tables = all_tables();
$title = 'Tables';
require ROOT . '/includes/header.php';
?>
<form class="toolbar" action="save.php" method="post">
    <?= csrf_field() ?>
    <label>Seats<input type="number" name="capacity" min="1" max="50" required></label>
    <button class="btn primary">Add table</button>
</form>
<?php if (!$tables): ?><p class="empty">No tables yet. Enter the number of seats to add one.</p><?php else: ?>
<table class="list narrow">
    <thead><tr><th>Table</th><th>Seats</th><th></th></tr></thead>
    <tbody>
    <?php foreach ($tables as $t): $no = e($t['table_no']); ?>
        <tr>
            <td data-label="Table"><strong><?= $no ?></strong><?php if ($t['items'] > 0): ?> <span class="state cooking">In use</span><?php endif; ?></td>
            <td data-label="Seats">
                <form class="inline" action="save.php" method="post">
                    <?= csrf_field() ?><input type="hidden" name="table" value="<?= $no ?>">
                    <input type="number" name="capacity" value="<?= (int) $t['capacity'] ?>" min="1" max="50" aria-label="Seats at <?= $no ?>" required>
                    <button class="btn quiet small" aria-label="Save seats for <?= $no ?>">Save</button>
                </form>
            </td>
            <td class="row-actions">
                <form action="delete.php" method="post" data-confirm="Delete table <?= $no ?>?">
                    <?= csrf_field() ?><input type="hidden" name="table" value="<?= $no ?>">
                    <button class="link danger" aria-label="Delete table <?= $no ?>">Delete</button>
                </form>
            </td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>
<?php endif; ?>
<?php require ROOT . '/includes/footer.php';
