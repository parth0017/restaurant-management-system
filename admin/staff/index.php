<?php
require __DIR__ . '/../../includes/bootstrap.php';
$user = require_role('admin');

$staff = [];
foreach (STAFF_ROLES as $role) {
    $a = ACCOUNTS[$role];
    foreach (db_all("SELECT {$a['id']} AS id, {$a['name']} AS name, {$a['city']} AS city, {$a['phone']} AS phone, active FROM {$a['table']} ORDER BY {$a['name']}") as $person) {
        $staff[] = $person + ['role' => $role];
    }
}
usort($staff, function ($a, $b) {
    return $a['active'] <=> $b['active'];
});
$title = 'Staff';
$actions = '<a class="btn primary" href="form.php">Add staff</a>';
require ROOT . '/includes/header.php';
?>
<?php if (!$staff): ?><p class="empty">No waiters or chefs yet.</p><?php else: ?>
<table class="list">
    <thead><tr><th>Name</th><th>Role</th><th>Email</th><th>Mobile</th><th>City</th><th></th></tr></thead>
    <tbody>
    <?php foreach ($staff as $p): ?>
        <tr>
            <td data-label="Name"><strong><?= e($p['name']) ?></strong><?php if (!$p['active']): ?> <span class="state cooking">Waiting for approval</span><?php endif; ?></td>
            <td data-label="Role"><?= ACCOUNTS[$p['role']]['label'] ?></td>
            <td data-label="Email"><?= e($p['id']) ?></td>
            <td data-label="Mobile"><?= e($p['phone']) ?></td>
            <td data-label="City"><?= e($p['city']) ?></td>
            <td class="row-actions">
                <?php if (!$p['active']): ?>
                    <form action="approve.php" method="post"><?= csrf_field() ?><input type="hidden" name="role" value="<?= $p['role'] ?>"><input type="hidden" name="id" value="<?= e($p['id']) ?>"><button class="btn primary small">Approve</button></form>
                <?php endif; ?>
                <a href="form.php?role=<?= $p['role'] ?>&amp;id=<?= e(rawurlencode($p['id'])) ?>" aria-label="Edit <?= e($p['name']) ?>">Edit</a>
                <form action="delete.php" method="post" data-confirm="Delete <?= e($p['name']) ?>? They will not be able to log in.">
                    <?= csrf_field() ?><input type="hidden" name="role" value="<?= $p['role'] ?>"><input type="hidden" name="id" value="<?= e($p['id']) ?>">
                    <button class="link danger" aria-label="Delete <?= e($p['name']) ?>">Delete</button>
                </form>
            </td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>
<?php endif; ?>
<?php require ROOT . '/includes/footer.php';
