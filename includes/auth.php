<?php
// Accounts and login checks. Each role has its own table in the database.
const ACCOUNTS = [
    'admin'  => ['table' => 'admin',  'id' => 'aid',     'password' => 'apassword',     'name' => 'aname',     'home' => 'admin/dashboard.php', 'label' => 'Admin'],
    'waiter' => ['table' => 'waiter', 'id' => 'wid',     'password' => 'wpassword',     'name' => 'wname',     'home' => 'orders/index.php',    'label' => 'Waiter', 'city' => 'wcity',     'phone' => 'w_con'],
    'chef'   => ['table' => 'chef',   'id' => 'chef_id', 'password' => 'chef_password', 'name' => 'chef_name', 'home' => 'chef/dashboard.php',  'label' => 'Chef',   'city' => 'chef_city', 'phone' => 'chef_cno'],
];
const STAFF_ROLES = ['waiter', 'chef'];

function find_account(string $role, string $email): ?array
{
    $a = ACCOUNTS[$role];
    $active = in_array($role, STAFF_ROLES, true) ? 'active' : '1';
    return db_one("SELECT {$a['id']} AS id, {$a['name']} AS name, {$a['password']} AS password, $active AS active
        FROM {$a['table']} WHERE {$a['id']} = ?", [$email]);
}

// The logged-in person, or null. Checked each time, so removed staff lose access at once.
function current_user(): ?array
{
    static $user = false;
    if ($user === false) {
        $user = null;
        $login = $_SESSION['user'] ?? null;
        if ($login) {
            $account = find_account($login['role'], $login['id']);
            if ($account && $account['active']) {
                $user = ['role' => $login['role'], 'id' => $account['id'], 'name' => $account['name']];
            }
        }
    }
    return $user;
}

// Only lets the given roles continue.
function require_role(string ...$roles): array
{
    $user = current_user();
    if (!$user) {
        redirect('auth/login.php');
    }
    if (!in_array($user['role'], $roles, true)) {
        redirect(ACCOUNTS[$user['role']]['home']);
    }
    return $user;
}

function start_login(string $role, string $id): void
{
    session_regenerate_id(true);
    unset($_SESSION['choose'], $_SESSION['reset'], $_SESSION['reset_ok']);
    $_SESSION['user'] = ['role' => $role, 'id' => $id];
    redirect(ACCOUNTS[$role]['home']);
}

function set_password(string $role, string $id, string $password): void
{
    $a = ACCOUNTS[$role];
    db_run("UPDATE {$a['table']} SET {$a['password']} = ? WHERE {$a['id']} = ?", [password_hash($password, PASSWORD_DEFAULT), $id]);
}

function add_staff(string $role, array $person, string $password, bool $active): void
{
    $a = ACCOUNTS[$role];
    db_run("INSERT INTO {$a['table']} ({$a['id']}, {$a['password']}, {$a['name']}, {$a['city']}, {$a['phone']}, active) VALUES (?, ?, ?, ?, ?, ?)",
        [$person['email'], password_hash($password, PASSWORD_DEFAULT), $person['name'], $person['city'], $person['phone'], (int) $active]);
}

// Reads and checks the staff details from a form. Returns [details, error].
function staff_input(): array
{
    $person = ['name' => input('name'), 'email' => input('email'), 'city' => input('city'), 'phone' => input('phone')];
    $error = '';
    if ($person['name'] === '' || strlen($person['name']) > 30) {
        $error = 'Enter a name of up to 30 characters.';
    } elseif (!filter_var($person['email'], FILTER_VALIDATE_EMAIL) || strlen($person['email']) > 50) {
        $error = 'Enter a valid email address.';
    } elseif (strlen($person['city']) > 20) {
        $error = 'The city can have up to 20 characters.';
    } elseif (!preg_match('/^\d{10}$/', $person['phone'])) {
        $error = 'Enter a 10-digit mobile number.';
    }
    return [$person, $error];
}
