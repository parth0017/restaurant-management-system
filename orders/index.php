<?php
require __DIR__ . '/../includes/bootstrap.php';
$user = require_role('admin', 'waiter');
$tables = all_tables();

if (isset($_GET['partial'])) {
    require __DIR__ . '/_tables.php';
    exit;
}
$title = 'Orders';
require ROOT . '/includes/header.php';
?>
<div class="floor" data-poll="index.php?partial=1" data-every="8">
    <?php require __DIR__ . '/_tables.php'; ?>
</div>
<?php require ROOT . '/includes/footer.php';
