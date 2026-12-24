<?php
require __DIR__ . '/../includes/bootstrap.php';
$user = require_role('chef');

$tickets = [];
foreach (db_all('SELECT * FROM cart WHERE status = 0 ORDER BY oder_id') as $item) {
    $tickets[$item['table_id']][] = $item;
}
if (isset($_GET['partial'])) {
    require __DIR__ . '/_tickets.php';
    exit;
}
$title = 'Kitchen';
require ROOT . '/includes/header.php';
?>
<div class="kitchen" data-poll="dashboard.php?partial=1" data-every="5" aria-live="polite">
    <?php require __DIR__ . '/_tickets.php'; ?>
</div>
<?php require ROOT . '/includes/footer.php';
