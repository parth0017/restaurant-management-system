<?php
// Login helpers shared by the auth, admin, waiter and chef pages.

const ACCOUNTS = [
    'admin'  => ['table' => 'admin',  'id' => 'aid',     'password' => 'apassword',     'name' => 'aname',     'session' => 'name',  'home' => '../admin/dashboard.php',  'login' => '../index.html'],
    'waiter' => ['table' => 'waiter', 'id' => 'wid',     'password' => 'wpassword',     'name' => 'wname',     'session' => 'wname', 'home' => '../waiter/dashboard.php', 'login' => '../auth/waiter_login.html'],
    'chef'   => ['table' => 'chef',   'id' => 'chef_id', 'password' => 'chef_password', 'name' => 'chef_name', 'session' => 'cname', 'home' => '../chef/dashboard.php',   'login' => '../auth/chef_login.html'],
];

function start_session(): void
{
    if (session_status() === PHP_SESSION_NONE) {
        session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax']);
        session_start();
    }
}

// Sends anyone who is not logged in with this role to its login page.
function require_login(string $role): void
{
    start_session();
    if (empty($_SESSION['logged_in'][$role])) {
        header('Location: ' . ACCOUNTS[$role]['login']);
        exit;
    }
}

function find_account(mysqli $con, string $role, string $email): ?array
{
    $a = ACCOUNTS[$role];
    $stmt = mysqli_prepare($con, "SELECT {$a['id']} AS id, {$a['password']} AS password, {$a['name']} AS name FROM {$a['table']} WHERE {$a['id']} = ?");
    if (!$stmt) {
        return null;
    }
    mysqli_stmt_bind_param($stmt, 's', $email);
    mysqli_stmt_execute($stmt);
    return mysqli_fetch_assoc(mysqli_stmt_get_result($stmt)) ?: null;
}

function log_in(mysqli $con, string $role, string $email, string $password): void
{
    start_session();
    $account = find_account($con, $role, $email);
    if (!$account || !password_verify($password, $account['password'])) {
        echo 'Please enter correct email or password';
        return;
    }
    session_regenerate_id(true);
    $_SESSION['logged_in'][$role] = true;
    $_SESSION[ACCOUNTS[$role]['session']] = $account['name'];
    header('Location: ' . ACCOUNTS[$role]['home']);
}

// Same rule as the password box on the admin login page.
function is_strong_password(string $password): bool
{
    return strlen($password) >= 8 && preg_match('/[a-z]/', $password)
        && preg_match('/[A-Z]/', $password) && preg_match('/\d/', $password);
}
