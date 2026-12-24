<?php
require __DIR__ . '/../includes/bootstrap.php';

$reset = $_SESSION['reset_ok'] ?? null;
if (!$reset || time() > $reset['expires']) {
    unset($_SESSION['reset_ok']);
    redirect('auth/forgot_password.php');
}
$error = '';
if (is_post()) {
    check_csrf();
    $password = raw_password('password');
    if (!is_strong_password($password)) {
        $error = 'Choose a stronger password. ' . PASSWORD_RULE;
    } elseif ($password !== raw_password('confirm')) {
        $error = 'The two passwords do not match.';
    } else {
        foreach ($reset['roles'] as $role => $id) {
            set_password($role, $id, $password);
        }
        unset($_SESSION['reset_ok']);
        flash('Password changed. Log in with your new password.');
        redirect('auth/login.php');
    }
}
$title = 'Choose a new password';
require ROOT . '/includes/header.php';
?>
<div class="auth">
    <?php require ROOT . '/includes/auth_card.php'; ?>
    <form method="post">
        <?= csrf_field() ?>
        <label>New password<input type="password" name="password" autocomplete="new-password" required autofocus><small><?= PASSWORD_RULE ?></small></label>
        <label>Confirm password<input type="password" name="confirm" autocomplete="new-password" required></label>
        <button class="btn primary">Change password</button>
    </form>
</div>
<?php require ROOT . '/includes/footer.php';
