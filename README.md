# Restaurant Management System

A PHP and MySQL web app for running a restaurant's tables, orders, kitchen and billing. It has separate logins for admin, waiter and chef.

## Features

- **Admin:** daily dashboard, orders by table, menu, tables and staff, checkout with PDF bills, bill history by date
- **Waiter:** pick a table, then add, edit or remove items
- **Chef:** live list of pending items, marked done when ready

## Run it locally

You need PHP 7.4 or newer with `mysqli`, and MySQL or MariaDB. XAMPP or WAMP includes both.

1. Put this folder in your web root (`htdocs` for XAMPP, `www` for WAMP).
2. In phpMyAdmin, create a database called `restaurant` and import `database/restaurant.sql`. The import replaces any existing tables with the same names.
3. Open `http://localhost/restaurant-management-system/`.

The defaults are host `localhost`, user `root` and no password. To change them, set the `DB_HOST`, `DB_USER`, `DB_PASS` and `DB_NAME` environment variables, which `config/database.php` reads.

PHP needs write access to `storage/bills` and `uploads/menu`. Keep `output_buffering` on in `php.ini` (the XAMPP and WAMP default), because some pages print text before redirecting.

### Demo logins

| Role | Email | Password |
|---|---|---|
| Admin | admin@example.com | Admin1234 |
| Waiter | waiter1@example.com | Waiter1234 |
| Chef | chef@example.com | Chef1234 |

## Structure

```
index.html     Admin login (start page)
home.html      Landing page
admin/         Admin pages and actions
waiter/        Waiter pages and actions
chef/          Kitchen pages and actions
auth/          Login, registration, logout, password reset
config/        Database connection
includes/      Shared page head
assets/        CSS, JavaScript and images
uploads/menu/  Menu item photos
storage/bills/ Generated PDF bills
lib/fpdf/      FPDF library, used for bills
database/      Schema and demo data
docs/          Project report and presentation
```

## Logins and passwords

- Every admin, waiter and chef page needs a login for that role.
- Passwords are stored hashed. If your database was made before this change, run `php database/hash_passwords.php` once, or nobody will be able to log in.
- Password reset emails a 6-digit code that lasts 10 minutes. PHP must be able to send email, which XAMPP and WAMP cannot do until you set up SMTP. Without it, an admin can still set waiter and chef passwords on the System page.

## Known issues

This is a learning project and is not ready to go online.

- Many order, menu, table and billing queries still use raw user input (SQL injection risk). They now need a login.
- Anyone who can open the site can register as a waiter or chef.
- Menu photo uploads do not check the file type.
- Forms have no CSRF protection, and login attempts are not limited.
- After printing a bill, checkout keeps showing that table for the rest of the session.
- Adding an item again changes its quantity on every table that ordered it.
- Changing a menu item's photo does not upload the new file.
- Bill numbers use only the time (hour and minute), so they can repeat.

## Team

Parth Lathiya
