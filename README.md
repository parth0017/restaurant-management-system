# ServeSuite

A restaurant management system in PHP and MySQL. Waiters take orders, the kitchen sees them straight away, and the admin takes payment and prints the bill. It works on computers, tablets and phones.

## What each person can do

- **Waiter:** pick a table, tap dishes to add them, see what is ready to serve
- **Chef:** one ticket for each table, dishes marked done when ready
- **Admin:** all of the waiter's screens, plus checkout, bills, menu, tables, staff and a dashboard

## Run it locally

You need PHP 7.4 or newer with `mysqli`, and MySQL or MariaDB. XAMPP or WAMP includes both.

1. Put this folder in your web root (`htdocs` for XAMPP, `www` for WAMP).
2. In phpMyAdmin, create a database called `restaurant` and import `database/restaurant.sql`. The import replaces any existing tables with the same names.
3. Open `http://localhost/restaurant-management-system/`.

**Already have a database from an earlier version?** Do not import. Back it up, then run `php database/upgrade.php` from this folder. It keeps your data and hashes old passwords.

Database settings default to host `localhost`, user `root` and no password. Change them with the `DB_HOST`, `DB_USER`, `DB_PASS` and `DB_NAME` environment variables. PHP needs write access to `storage/bills` and `uploads/menu`.

### Demo logins

| Role | Email | Password |
|---|---|---|
| Admin | admin@example.com | Admin1234 |
| Waiter | waiter1@example.com | Waiter1234 |
| Chef | chef@example.com | Chef1234 |

## Structure

```
index.php        Sends you to the login page or your start page
home.php         Landing page
auth/            Login, staff registration, logout, password reset
orders/          Table plan, ordering, checkout (admin and waiter)
chef/            Kitchen tickets
admin/
  dashboard.php  Today at a glance
  bills/         Bill history and PDFs
  menu/          Dishes, prices and photos
  tables/        Tables and seats
  staff/         Waiters and chefs
includes/        Shared header, sidebar, login checks, helpers, bill maker
config/          Restaurant name and address, database connection
assets/          One stylesheet, one script, font and logo
database/        Tables with demo data, and the upgrade script
storage/bills/   PDF bills
uploads/menu/    Food photos
lib/fpdf/        FPDF library
docs/            Project report and presentation
```

Files starting with `_` are parts of a page, not pages you open.

**Common changes:** the name and address are in `config/app.php`, the colours are at the top of `assets/css/app.css`, and the side menu is in `includes/sidebar.php`.

## Good to know

- New staff who register need an admin to approve them on the Staff page.
- Password reset emails a 6-digit code. XAMPP and WAMP cannot send email until you set up SMTP. Without it, an admin can set waiter and chef passwords on the Staff page.
- Items in the Drinks category skip the kitchen.

## Known limits

- Login attempts are not limited, so add that before putting it online, and use HTTPS.
- Bills do not include tax.
- The report and presentation in `docs/` show the earlier design.

## Team

Parth Lathiya
