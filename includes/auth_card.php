<?php // Logo above the login, register and password forms. ?>
<a class="brand" href="<?= url('home.php') ?>"><img src="<?= url('assets/images/logo.png') ?>" alt="" width="52" height="54"><?= e(APP_NAME) ?></a>
<h1><?= e($title) ?></h1>
<?php if (!empty($error)): ?><p class="notice error" role="alert"><?= e($error) ?></p><?php endif; ?>
