<?php
require __DIR__ . '/../includes/bootstrap.php';
$user = require_role('admin', 'waiter');

$table = find_table(input('table'));
if (!$table) {
    flash('That table does not exist.', 'error');
    redirect('orders/index.php');
}
$items = order_items($table['table_no']);
if (isset($_GET['partial'])) {
    require __DIR__ . '/_ticket.php';
    exit;
}

$menu = db_all('SELECT * FROM menu ORDER BY categories, item_name');
$categories = array_values(array_unique(array_column($menu, 'categories')));
$title = 'Table ' . $table['table_no'];
$actions = '<a class="btn quiet" href="index.php">All tables</a>';
require ROOT . '/includes/header.php';
?>
<div class="order">
    <section class="picker" data-filter>
        <div class="filters">
            <label class="search"><?= icon('search') ?><input type="search" placeholder="Search dishes" aria-label="Search dishes"></label>
            <div class="tabs" role="group" aria-label="Category">
                <button type="button" data-category="" aria-pressed="true">All</button>
                <?php foreach ($categories as $category): ?>
                    <button type="button" data-category="<?= e($category) ?>" aria-pressed="false"><?= e($category) ?></button>
                <?php endforeach; ?>
            </div>
        </div>
        <div class="dishes">
            <?php foreach ($menu as $dish): $photo = menu_photo($dish['img']); ?>
                <form action="update.php" method="post" data-order data-name="<?= e($dish['item_name']) ?>" data-category="<?= e($dish['categories']) ?>">
                    <?= csrf_field() ?>
                    <input type="hidden" name="table" value="<?= e($table['table_no']) ?>">
                    <input type="hidden" name="item" value="<?= e($dish['item_name']) ?>">
                    <button class="dish" name="action" value="add" aria-label="Add <?= e($dish['item_name']) ?>, <?= money($dish['price']) ?>">
                        <?php if ($photo): ?><img src="<?= e($photo) ?>" alt="" loading="lazy"><?php else: ?><span class="no-photo"><?= icon('menu') ?></span><?php endif; ?>
                        <span class="dish-name"><?= e($dish['item_name']) ?></span>
                        <span class="dish-price"><?= money($dish['price']) ?></span>
                        <span class="dish-add"><?= icon('plus') ?></span>
                    </button>
                </form>
            <?php endforeach; ?>
        </div>
        <p class="empty" data-none hidden>No dishes match your search.</p>
    </section>
    <aside class="ticket-holder" id="ticket" data-poll="table.php?partial=1&amp;table=<?= e(rawurlencode($table['table_no'])) ?>" data-every="8" aria-label="Current order">
        <?php require __DIR__ . '/_ticket.php'; ?>
    </aside>
</div>
<?php require ROOT . '/includes/footer.php';
