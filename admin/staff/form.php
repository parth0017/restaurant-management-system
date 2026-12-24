<?php
// Add a waiter or chef, or edit one with ?role= and ?id=
require __DIR__ . '/../../includes/bootstrap.php';
$user = require_role('admin');

$role = input('role', 'waiter');
if (!in_array($role, STAFF_ROLES, true)) {
    $role = 'waiter';
}
$a = ACCOUNTS[$role];
$oldId = input('id');
$person = ['name' => '', 'email' => '', 'city' => '', 'phone' => ''];
if ($oldId !== '') {
    $person = db_one("SELECT {$a['id']} AS email, {$a['name']} AS name, {$a['city']} AS city, {$a['phone']} AS phone FROM {$a['table']} WHERE {$a['id']} = ?", [$oldId]);
    if (!$person) {
        flash('That person no longer exists.', 'error');
        redirect('admin/staff/index.php');
    }
}
$error = '';
if (is_post()) {
    check_csrf();
    [$person, $error] = staff_input();
    $password = raw_password('password');
    if (!$error && ($password !== '' || $oldId === '') && !is_strong_password($password)) {
        $error = 'Choose a stronger password. ' . PASSWORD_RULE;
    }
    if (!$error) {
        try {
            if ($oldId === '') {
                add_staff($role, $person, $password, true);
            } else {
                db_run("UPDATE {$a['table']} SET {$a['id']} = ?, {$a['name']} = ?, {$a['city']} = ?, {$a['phone']} = ? WHERE {$a['id']} = ?",
                    [$person['email'], $person['name'], $person['city'], $person['phone'], $oldId]);
                if ($password !== '') {
                    set_password($role, $person['email'], $password);
                }
            }
            flash($person['name'] . ($oldId === '' ? ' added.' : ' saved.'));
            redirect('admin/staff/index.php');
        } catch (mysqli_sql_exception $ex) {
            if (!is_duplicate($ex)) {
                throw $ex;
            }
            $error = 'That email is already used by another ' . $role . '.';
        }
    }
}
$title = $oldId === '' ? 'Add staff' : 'Edit ' . $role;
require ROOT . '/includes/header.php';
?>
<form class="panel form" method="post">
    <?= csrf_field() ?>
    <?php if ($error): ?><p class="notice error" role="alert"><?= e($error) ?></p><?php endif; ?>
    <?php if ($oldId === ''): ?>
        <fieldset class="segmented"><legend>Role</legend>
            <?php foreach (STAFF_ROLES as $r): ?><label><input type="radio" name="role" value="<?= $r ?>"<?= $role === $r ? ' checked' : '' ?>><span><?= ACCOUNTS[$r]['label'] ?></span></label><?php endforeach; ?>
        </fieldset>
    <?php else: ?>
        <input type="hidden" name="role" value="<?= $role ?>"><input type="hidden" name="id" value="<?= e($oldId) ?>">
    <?php endif; ?>
    <?php require ROOT . '/includes/staff_fields.php'; ?>
    <label><?= $oldId === '' ? 'Password' : 'New password' ?><input type="password" name="password" autocomplete="new-password"<?= $oldId === '' ? ' required' : '' ?>><small><?= $oldId === '' ? '' : 'Leave empty to keep the current one. ' ?><?= PASSWORD_RULE ?></small></label>
    <div class="actions"><button class="btn primary"><?= $oldId === '' ? 'Add staff' : 'Save changes' ?></button><a class="btn quiet" href="index.php">Cancel</a></div>
</form>
<?php require ROOT . '/includes/footer.php';
