<?php
// Add a dish, or edit one with ?item=
require __DIR__ . '/../../includes/bootstrap.php';
$user = require_role('admin');

$old = null;
if (input('item') !== '') {
    $old = db_one('SELECT * FROM menu WHERE item_name = ?', [input('item')]);
    if (!$old) {
        flash('That dish no longer exists.', 'error');
        redirect('admin/menu/index.php');
    }
}
$dish = $old ?: ['item_name' => '', 'price' => '', 'categories' => '', 'img' => ''];
$error = '';

// Checks the photo and moves it into uploads/menu. Returns [file name, error].
function save_photo(): array
{
    $file = $_FILES['photo'] ?? null;
    if (!$file || $file['error'] === UPLOAD_ERR_NO_FILE) {
        return ['', ''];
    }
    if ($file['error'] !== UPLOAD_ERR_OK || $file['size'] > 4 * 1024 * 1024) {
        return ['', 'The photo could not be uploaded. Use one smaller than 4 MB.'];
    }
    $types = [IMAGETYPE_JPEG => 'jpg', IMAGETYPE_PNG => 'png', IMAGETYPE_WEBP => 'webp'];
    $info = @getimagesize($file['tmp_name']);
    if (!$info || !isset($types[$info[2]])) {
        return ['', 'Use a JPG, PNG or WebP photo.'];
    }
    $name = bin2hex(random_bytes(8)) . '.' . $types[$info[2]];
    return move_uploaded_file($file['tmp_name'], ROOT . '/uploads/menu/' . $name) ? [$name, ''] : ['', 'The photo could not be saved. Check that uploads/menu can be written to.'];
}

if (is_post()) {
    check_csrf();
    $dish = ['item_name' => input('name'), 'price' => input('price'), 'categories' => input('category'), 'img' => $dish['img']];
    if ($dish['item_name'] === '' || strlen($dish['item_name']) > 20) {
        $error = 'Enter a name of up to 20 characters.';
    } elseif (!ctype_digit($dish['price']) || (int) $dish['price'] < 1 || (int) $dish['price'] > 99999) {
        $error = 'Enter a price in whole rupees.';
    } elseif ($dish['categories'] === '' || strlen($dish['categories']) > 50) {
        $error = 'Enter a category.';
    } else {
        [$photo, $error] = save_photo();
        $dish['img'] = $photo ?: $dish['img'];
    }
    if (!$error) {
        $values = [$dish['item_name'], (string) (int) $dish['price'], $dish['img'], $dish['categories']];
        try {
            if ($old) {
                db_run('UPDATE menu SET item_name = ?, price = ?, img = ?, categories = ? WHERE item_name = ?', array_merge($values, [$old['item_name']]));
            } else {
                db_run('INSERT INTO menu (item_name, price, img, categories) VALUES (?, ?, ?, ?)', $values);
            }
            flash($dish['item_name'] . ($old ? ' saved.' : ' added to the menu.'));
            redirect('admin/menu/index.php');
        } catch (mysqli_sql_exception $ex) {
            if (!is_duplicate($ex)) {
                throw $ex;
            }
            $error = 'There is already a dish with that name.';
        }
    }
}
$title = $old ? 'Edit dish' : 'Add dish';
$photo = menu_photo($dish['img']);
require ROOT . '/includes/header.php';
?>
<form class="panel form" method="post" enctype="multipart/form-data">
    <?= csrf_field() ?>
    <?php if ($error): ?><p class="notice error" role="alert"><?= e($error) ?></p><?php endif; ?>
    <label>Name<input name="name" value="<?= e($dish['item_name']) ?>" maxlength="20" required></label>
    <label>Price in rupees<input type="number" name="price" value="<?= e($dish['price']) ?>" min="1" max="99999" required></label>
    <label>Category<input name="category" value="<?= e($dish['categories']) ?>" list="categories" maxlength="50" required><small>Items in Drinks skip the kitchen.</small></label>
    <datalist id="categories"><?php foreach (db_all('SELECT DISTINCT categories FROM menu ORDER BY categories') as $c): ?><option value="<?= e($c['categories']) ?>"><?php endforeach; ?></datalist>
    <label>Photo<?php if ($photo): ?><img class="photo-now" src="<?= e($photo) ?>" alt="Current photo"><?php endif; ?>
        <input type="file" name="photo" accept="image/jpeg,image/png,image/webp"><small><?= $photo ? 'Leave empty to keep this photo. ' : '' ?>JPG, PNG or WebP, up to 4 MB.</small></label>
    <div class="actions"><button class="btn primary"><?= $old ? 'Save changes' : 'Add dish' ?></button><a class="btn quiet" href="index.php">Cancel</a></div>
</form>
<?php require ROOT . '/includes/footer.php';
