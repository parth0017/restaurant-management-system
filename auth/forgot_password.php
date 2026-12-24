<?php
require __DIR__ . '/../includes/bootstrap.php';

if (is_post()) {
    check_csrf();
    unset($_SESSION['reset'], $_SESSION['reset_ok']);
    $roles = [];
    foreach (array_keys(ACCOUNTS) as $role) {
        $account = find_account($role, input('email'));
        if ($account) {
            $roles[$role] = $account['id'];
        }
    }
    // The next page looks the same whether or not the account exists.
    if ($roles) {
        $code = (string) random_int(100000, 999999);
        $_SESSION['reset'] = ['roles' => $roles, 'code' => password_hash($code, PASSWORD_DEFAULT), 'expires' => time() + 600, 'tries' => 0];
        if (!mail(current($roles), APP_NAME . ' password code', "Your code is $code. It expires in 10 minutes.")) {
            error_log('Password reset email could not be sent. Check the mail settings in php.ini.');
        }
    }
    redirect('auth/verify_code.php');
}
$title = 'Forgot password';
require ROOT . '/includes/header.php';
?>
<div class="auth">
    <?php require ROOT . '/includes/auth_card.php'; ?>
    <form method="post">
        <?= csrf_field() ?>
        <label>Email<input type="email" name="email" autocomplete="username" required autofocus><small>We will email you a 6-digit code.</small></label>
        <button class="btn primary">Email me a code</button>
    </form>
    <p class="auth-links"><a href="login.php">Back to log in</a></p>
</div>
<?php require ROOT . '/includes/footer.php';
