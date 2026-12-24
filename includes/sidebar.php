<?php
// One menu for everyone. Each link lists the roles that can see it.
$links = [
    ['admin/dashboard.php',    'Dashboard', 'dashboard', ['admin']],
    ['orders/index.php',       'Orders',    'tables',    ['admin', 'waiter']],
    ['admin/bills/index.php',  'Bills',     'bills',     ['admin']],
    ['admin/menu/index.php',   'Menu',      'menu',      ['admin']],
    ['admin/tables/index.php', 'Tables',    'layout',    ['admin']],
    ['admin/staff/index.php',  'Staff',     'staff',     ['admin']],
    ['chef/dashboard.php',     'Kitchen',   'kitchen',   ['chef']],
];
?>
<nav class="sidebar" aria-label="Main">
    <a class="brand" href="<?= url(ACCOUNTS[$user['role']]['home']) ?>">
        <img src="<?= url('assets/images/logo.png') ?>" alt="" width="36" height="38"><?= e(APP_NAME) ?>
    </a>
    <ul>
        <?php foreach ($links as [$path, $label, $iconName, $roles]): ?>
            <?php if (in_array($user['role'], $roles, true)): ?>
                <li><a href="<?= url($path) ?>"<?= dirname($path) === dirname($current) ? ' aria-current="page"' : '' ?>><?= icon($iconName) ?><?= $label ?></a></li>
            <?php endif; ?>
        <?php endforeach; ?>
    </ul>
    <div class="who">
        <p><strong><?= e($user['name']) ?></strong><span><?= ACCOUNTS[$user['role']]['label'] ?></span></p>
        <form action="<?= url('auth/logout.php') ?>" method="post">
            <?= csrf_field() ?>
            <button class="icon-btn" aria-label="Log out" title="Log out"><?= icon('logout') ?></button>
        </form>
    </div>
</nav>
<div class="scrim" data-toggle="nav-open"></div>
