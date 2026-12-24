<?php
require __DIR__ . '/../../includes/bootstrap.php';
$user = require_role('admin');
$menu = db_all('SELECT * FROM menu ORDER BY categories, item_name');
$categories = array_values(array_unique(array_column($menu, 'categories')));
$title = 'Menu';
$actions = '<a class="btn primary" href="form.php">Add dish</a>';
require ROOT . '/includes/header.php';
?>
<?php if (!$menu): ?><p class="empty">The menu is empty. Add your first dish to start taking orders.</p><?php else: ?>
<div data-filter>
    <div class="filters">
        <label class="search"><?= icon('search') ?><input type="search" placeholder="Search dishes" aria-label="Search dishes"></label>
        <div class="tabs" role="group" aria-label="Category">
            <button type="button" data-category="" aria-pressed="true">All</button>
            <?php foreach ($categories as $category): ?><button type="button" data-category="<?= e($category) ?>" aria-pressed="false"><?= e($category) ?></button><?php endforeach; ?>
        </div>
    </div>
    <div class="dishes">
        <?php foreach ($menu as $dish): $photo = menu_photo($dish['img']); ?>
            <article class="dish" data-name="<?= e($dish['item_name']) ?>" data-category="<?= e($dish['categories']) ?>">
                <?php if ($photo): ?><img src="<?= e($photo) ?>" alt="" loading="lazy"><?php else: ?><span class="no-photo"><?= icon('menu') ?></span><?php endif; ?>
                <span class="dish-name"><?= e($dish['item_name']) ?></span>
                <span class="dish-price"><?= money($dish['price']) ?></span>
                <span class="dish-tools">
                    <a href="form.php?item=<?= e(rawurlencode($dish['item_name'])) ?>" aria-label="Edit <?= e($dish['item_name']) ?>">Edit</a>
                    <form action="delete.php" method="post" data-confirm="Delete <?= e($dish['item_name']) ?> from the menu?">
                        <?= csrf_field() ?><input type="hidden" name="item" value="<?= e($dish['item_name']) ?>">
                        <button class="link danger" aria-label="Delete <?= e($dish['item_name']) ?>">Delete</button>
                    </form>
                </span>
            </article>
        <?php endforeach; ?>
    </div>
    <p class="empty" data-none hidden>No dishes match your search.</p>
</div>
<?php endif; ?>
<?php require ROOT . '/includes/footer.php';
