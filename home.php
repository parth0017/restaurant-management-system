<?php
require __DIR__ . '/includes/bootstrap.php';
$title = 'Restaurant management';
$photos = array_filter(array_map('menu_photo', array_column(db_all('SELECT img FROM menu ORDER BY CAST(price AS UNSIGNED) DESC LIMIT 4'), 'img')));
require ROOT . '/includes/header.php';
?>
<div class="home">
    <header class="home-head">
        <span class="brand"><img src="<?= url('assets/images/logo.png') ?>" alt="" width="44" height="46"><?= e(APP_NAME) ?></span>
        <a class="btn quiet" href="<?= url('auth/login.php') ?>">Log in</a>
    </header>
    <section class="home-lead">
        <div>
            <h1>From the table to the kitchen to the bill</h1>
            <p>Waiters take orders on a phone or tablet, the kitchen sees them straight away, and the bill is ready when the guests are.</p>
            <a class="btn primary" href="<?= url('auth/login.php') ?>">Log in</a>
            <a class="btn quiet" href="<?= url('auth/register.php') ?>">Register as staff</a>
        </div>
        <div class="home-photos">
            <?php foreach ($photos as $photo): ?><img src="<?= e($photo) ?>" alt=""><?php endforeach; ?>
        </div>
    </section>
    <section class="home-roles">
        <div><h2>Waiters</h2><p>Pick a table, tap dishes to add them, and see what is ready to serve.</p></div>
        <div><h2>Chefs</h2><p>See one ticket for each table and mark dishes done as they leave the kitchen.</p></div>
        <div><h2>Admins</h2><p>Take payments, print bills, and manage the menu, tables and staff.</p></div>
    </section>
</div>
<?php require ROOT . '/includes/footer.php';
