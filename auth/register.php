<?php
require __DIR__ . '/../includes/bootstrap.php';

$error = '';
$role = input('role', 'waiter');
$person = ['name' => '', 'email' => '', 'city' => '', 'phone' => ''];
if (is_post()) {
    check_csrf();
    [$person, $error] = staff_input();
    $password = raw_password('password');
    if (!in_array($role, STAFF_ROLES, true)) {
        $error = 'Choose waiter or chef.';
    } elseif (!$error && !is_strong_password($password)) {
        $error = 'Choose a stronger password. ' . PASSWORD_RULE;
    } elseif (!$error && $password !== raw_password('confirm')) {
        $error = 'The two passwords do not match.';
    }
    if (!$error) {
        try {
            add_staff($role, $person, $password, false);
            flash('Registered. You can log in once an admin approves your account.');
            redirect('auth/login.php');
        } catch (mysqli_sql_exception $ex) {
            if (!is_duplicate($ex)) {
                throw $ex;
            }
            $error = 'That email is already registered for this role.';
        }
    }
}
$title = 'Register as staff';
require ROOT . '/includes/header.php';
?>
<div class="auth">
    <?php require ROOT . '/includes/auth_card.php'; ?>
    <form method="post">
        <?= csrf_field() ?>
        <fieldset class="segmented">
            <legend>I am a</legend>
            <?php foreach (STAFF_ROLES as $r): ?>
                <label><input type="radio" name="role" value="<?= $r ?>"<?= $role === $r ? ' checked' : '' ?>><span><?= ACCOUNTS[$r]['label'] ?></span></label>
            <?php endforeach; ?>
        </fieldset>
        <?php require ROOT . '/includes/staff_fields.php'; ?>
        <label>Password<input type="password" name="password" autocomplete="new-password" required><small><?= PASSWORD_RULE ?></small></label>
        <label>Confirm password<input type="password" name="confirm" autocomplete="new-password" required></label>
        <button class="btn primary">Register</button>
    </form>
    <p class="auth-links"><a href="login.php">Back to log in</a></p>
</div>
<?php require ROOT . '/includes/footer.php';
