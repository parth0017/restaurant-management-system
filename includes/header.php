<?php
// Set $title before including this file. Set $user as well on pages that need a login.
$user = $user ?? null;
$current = str_replace('\\', '/', substr(realpath($_SERVER['SCRIPT_FILENAME']), strlen(realpath(ROOT)) + 1));
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($title) ?> | <?= e(APP_NAME) ?></title>
    <link rel="icon" href="<?= url('assets/images/logo.png') ?>">
    <link rel="stylesheet" href="<?= url('assets/css/app.css') ?>">
    <script src="<?= url('assets/js/app.js') ?>" defer></script>
</head>
<body class="<?= $user ? 'app' : 'plain' ?>">
<?php if ($user): ?>
<?php require ROOT . '/includes/sidebar.php'; ?>
<main class="content" id="content">
    <header class="page-head">
        <button class="icon-btn nav-toggle" type="button" data-toggle="nav-open" aria-label="Open menu"><?= icon('bars') ?></button>
        <h1><?= e($title) ?></h1>
        <?= $actions ?? '' ?>
    </header>
<?php else: ?>
<main id="content">
<?php endif; ?>
<?php foreach ($_SESSION['flash'] ?? [] as $message): ?>
    <p class="notice <?= e($message['type']) ?>" role="status">
        <?= e($message['text']) ?>
        <?php if ($message['link']): ?><a href="<?= e(url($message['link'])) ?>"><?= e($message['linkText']) ?></a><?php endif; ?>
    </p>
<?php endforeach; unset($_SESSION['flash']); ?>
