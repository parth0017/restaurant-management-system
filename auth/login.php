<?php
require __DIR__ . '/../includes/bootstrap.php';
if (current_user()) {
    redirect('index.php');
}

$error = '';
if (is_post()) {
    check_csrf();
    $role = input('role');
    if ($role !== '') {
        // Second step, only for people who have more than one role.
        if (isset($_SESSION['choose'][$role])) {
            start_login($role, $_SESSION['choose'][$role]);
        }
        redirect('auth/login.php');
    }

    unset($_SESSION['choose']);
    $matches = [];
    $waiting = false;
    foreach (array_keys(ACCOUNTS) as $r) {
        $account = find_account($r, input('email'));
        if ($account && password_verify(raw_password('password'), $account['password'])) {
            if ($account['active']) {
                $matches[$r] = $account['id'];
            } else {
                $waiting = true;
            }
        }
    }
    if (count($matches) === 1) {
        start_login(key($matches), current($matches));
    } elseif ($matches) {
        session_regenerate_id(true);
        $_SESSION['choose'] = $matches;
    } elseif ($waiting) {
        $error = 'An admin still needs to approve your account.';
    } else {
        $error = 'The email or password is wrong.';
    }
}

$choose = is_post() ? ($_SESSION['choose'] ?? []) : [];
$title = $choose ? 'Continue as' : 'Log in';
require ROOT . '/includes/header.php';
?>
<div class="auth">
    <?php require ROOT . '/includes/auth_card.php'; ?>
    <form method="post">
        <?= csrf_field() ?>
        <?php if ($choose): ?>
            <?php foreach ($choose as $r => $id): ?>
                <button class="btn primary" name="role" value="<?= $r ?>"><?= ACCOUNTS[$r]['label'] ?></button>
            <?php endforeach; ?>
        <?php else: ?>
            <label>Email<input type="email" name="email" value="<?= e(input('email')) ?>" autocomplete="username" required autofocus></label>
            <label>Password<input type="password" name="password" autocomplete="current-password" required></label>
            <button class="btn primary">Log in</button>
        <?php endif; ?>
    </form>
    <p class="auth-links"><a href="forgot_password.php">Forgot password?</a><a href="register.php">Register as staff</a></p>
</div>
<?php require ROOT . '/includes/footer.php';
