<?php
// ---- Output ----

function e($text): string
{
    return htmlspecialchars((string) $text, ENT_QUOTES, 'UTF-8');
}

function money($amount): string
{
    return '₹' . number_format((float) $amount);
}

// Link from the current page to a path in the project, whatever folder it is installed in.
function url(string $path = ''): string
{
    static $up = null;
    if ($up === null) {
        $script = str_replace('\\', '/', realpath($_SERVER['SCRIPT_FILENAME']));
        $up = str_repeat('../', substr_count(substr($script, strlen(str_replace('\\', '/', realpath(ROOT))) + 1), '/')) ?: './';
    }
    return $up . $path;
}

function redirect(string $path): void
{
    header('Location: ' . url($path));
    exit;
}

function icon(string $name): string
{
    $paths = [
        'dashboard' => '<path d="M4 4h7v9H4zM13 4h7v5h-7zM13 11h7v9h-7zM4 15h7v5H4z"/>',
        'tables'    => '<path d="M3 9h18M5 9l-1 11M19 9l1 11M7 9V5h10v4"/>',
        'menu'      => '<path d="M7 3v7a2.5 2.5 0 0 1-5 0V3M4.5 3v18M17 21V3c-3 1-4 4-4 7v4h4"/>',
        'staff'     => '<circle cx="9" cy="8" r="3.5"/><path d="M2.5 20c0-4 3-6 6.5-6s6.5 2 6.5 6M16 5a3.5 3.5 0 0 1 0 6.5M18 14.5c2.300.8 3.5 2.700 3.5 5.5"/>',
        'bills'     => '<path d="M6 3h12v18l-3-2-3 2-3-2-3 2zM9 8h6M9 12h6"/>',
        'layout'    => '<path d="M4 7h16v6H4zM7 13v6M17 13v6M8 4v0M16 4v0"/>',
        'kitchen'   => '<path d="M6 13a4 4 0 1 1 1-7.9 5 5 0 0 1 10 0A4 4 0 1 1 18 13v7H6zM6 17h12"/>',
        'logout'    => '<path d="M10 4H5v16h5M14 8l4 4-4 4M18 12H9"/>',
        'bars'      => '<path d="M4 7h16M4 12h16M4 17h16"/>',
        'close'     => '<path d="M6 6l12 12M18 6L6 18"/>',
        'search'    => '<circle cx="11" cy="11" r="6"/><path d="M20 20l-4.5-4.5"/>',
        'plus'      => '<path d="M12 5v14M5 12h14"/>',
        'minus'     => '<path d="M5 12h14"/>',
        'check'     => '<path d="M5 12.5l4.5 4.5L19 7.5"/>',
    ];
    return '<svg class="icon" viewBox="0 0 24 24" aria-hidden="true">' . $paths[$name] . '</svg>';
}

// ---- Database ----

function db_run(string $sql, array $params = []): mysqli_stmt
{
    global $con;
    $stmt = mysqli_prepare($con, $sql);
    if ($params) {
        $stmt->bind_param(str_repeat('s', count($params)), ...$params);
    }
    $stmt->execute();
    return $stmt;
}

function db_all(string $sql, array $params = []): array
{
    return db_run($sql, $params)->get_result()->fetch_all(MYSQLI_ASSOC);
}

function db_one(string $sql, array $params = []): ?array
{
    return db_all($sql, $params)[0] ?? null;
}

function is_duplicate(mysqli_sql_exception $error): bool
{
    return $error->getCode() === 1062;
}

// ---- Forms ----

// Text sent by a form or link. Anything that is not plain text becomes ''.
function input(string $key, string $default = ''): string
{
    $value = $_POST[$key] ?? $_GET[$key] ?? $default;
    return is_string($value) ? trim($value) : '';
}

function raw_password(string $key): string
{
    return is_string($_POST[$key] ?? null) ? $_POST[$key] : '';
}

function is_post(): bool
{
    return $_SERVER['REQUEST_METHOD'] === 'POST';
}

function csrf_field(): string
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return '<input type="hidden" name="csrf" value="' . $_SESSION['csrf'] . '">';
}

function check_csrf(): void
{
    if (empty($_SESSION['csrf']) || !hash_equals($_SESSION['csrf'], raw_password('csrf'))) {
        flash('That page had expired. Please try again.', 'error');
        redirect('index.php');
    }
}

// For pages that only change data and have nothing to show.
function require_post(): void
{
    if (!is_post()) {
        redirect('index.php');
    }
    check_csrf();
}

// Message shown once at the top of the next page.
function flash(string $text, string $type = 'success', ?string $link = null, string $linkText = ''): void
{
    $_SESSION['flash'][] = compact('text', 'type', 'link', 'linkText');
}

function is_strong_password(string $password): bool
{
    return strlen($password) >= 8 && preg_match('/[a-z]/', $password)
        && preg_match('/[A-Z]/', $password) && preg_match('/\d/', $password);
}

const PASSWORD_RULE = 'At least 8 characters, with a number, an uppercase and a lowercase letter.';

// ---- Tables and orders ----

function all_tables(): array
{
    $tables = db_all('SELECT t.table_no, t.capacity, COALESCE(SUM(c.quantity), 0) AS items,
            COALESCE(SUM(c.quantity * c.price), 0) AS total, COALESCE(SUM(c.status = 0), 0) AS cooking
        FROM tbl t LEFT JOIN cart c ON c.table_id = t.table_no GROUP BY t.table_no, t.capacity');
    usort($tables, function ($a, $b) {
        return strnatcasecmp($a['table_no'], $b['table_no']);
    });
    return $tables;
}

function find_table(string $tableNo): ?array
{
    return db_one('SELECT * FROM tbl WHERE table_no = ?', [$tableNo]);
}

function order_items(string $tableNo): array
{
    return db_all('SELECT * FROM cart WHERE table_id = ? ORDER BY oder_id', [$tableNo]);
}

function order_total(array $items): int
{
    $total = 0;
    foreach ($items as $item) {
        $total += $item['quantity'] * $item['price'];
    }
    return $total;
}

function is_drink(string $category): bool
{
    return strcasecmp($category, 'Drinks') === 0;
}

function menu_photo(string $file): ?string
{
    return $file !== '' && is_file(ROOT . '/uploads/menu/' . $file) ? url('uploads/menu/' . rawurlencode($file)) : null;
}

// ---- Errors ----

function show_error_page(Throwable $error): void
{
    error_log((string) $error);
    $help = 'Something went wrong. Go back and try again.';
    if ($error instanceof mysqli_sql_exception) {
        if (in_array($error->getCode(), [1044, 1045, 1049, 2002], true)) {
            $help = 'Cannot connect to the database. Check that MySQL is running and the details in config/database.php are correct.';
        } elseif ($error->getCode() === 1054 || $error->getCode() === 1146) {
            $help = 'The database is out of date. Back it up, then run: php database/upgrade.php';
        }
    }
    if (!headers_sent()) {
        http_response_code(500);
    }
    echo '<!DOCTYPE html><meta charset="utf-8"><title>Error</title><p style="font:18px sans-serif;max-width:36em;margin:4em auto;padding:0 1em">' . e($help) . '</p>';
}
