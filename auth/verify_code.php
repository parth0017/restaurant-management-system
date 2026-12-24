<?php
require __DIR__ . '/../includes/bootstrap.php';

$error = '';
if (is_post()) {
    check_csrf();
    $reset = $_SESSION['reset'] ?? null;
    if ($reset && time() <= $reset['expires'] && $reset['tries'] < 5 && password_verify(input('code'), $reset['code'])) {
        unset($_SESSION['reset']);
        session_regenerate_id(true);
        $_SESSION['reset_ok'] = ['roles' => $reset['roles'], 'expires' => time() + 600];
        redirect('auth/new_password.php');
    }
    if ($reset) {
        $_SESSION['reset']['tries']++;
    }
    $error = 'That code is wrong or has expired. Check it, or request a new one.';
}
$title = 'Enter your code';
require ROOT . '/includes/header.php';
?>
<div class="auth">
    <?php require ROOT . '/includes/auth_card.php'; ?>
    <form method="post">
        <?= csrf_field() ?>
        <label>6-digit code<input name="code" inputmode="numeric" pattern="[0-9]{6}" maxlength="6" autocomplete="one-time-code" required autofocus><small>If the email has an account, the code is in its inbox.</small></label>
        <button class="btn primary">Continue</button>
    </form>
    <p class="auth-links"><a href="forgot_password.php">Request a new code</a></p>
</div>
<?php require ROOT . '/includes/footer.php';
