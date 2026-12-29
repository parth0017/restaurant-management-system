<h1 align="center">🍽️ ServeSuite: Restaurant Management System</h1>

<p align="center">
  <b>Waiters take orders, the kitchen sees them straight away, and the admin takes payment and prints the bill.</b><br>
  A complete restaurant system built with PHP and MySQL that works on computers, tablets and phones.
</p>

<p align="center">
  <img src="https://img.shields.io/badge/PHP-7.4+-777BB4?style=for-the-badge&logo=php&logoColor=white" alt="PHP">
  <img src="https://img.shields.io/badge/MySQL-MariaDB-4479A1?style=for-the-badge&logo=mysql&logoColor=white" alt="MySQL">
  <img src="https://img.shields.io/badge/JavaScript-Vanilla-F7DF1E?style=for-the-badge&logo=javascript&logoColor=black" alt="JavaScript">
  <img src="https://img.shields.io/badge/HTML5%20%26%20CSS3-Responsive-E34F26?style=for-the-badge&logo=html5&logoColor=white" alt="HTML and CSS">
</p>

<p align="center">
  <img src="screenshots/ordering.jpg" alt="Taking an order for table T1: dish photos on the left, the current order with live status on the right" width="900">
</p>

---

## 🎯 What it does

Running a busy restaurant on paper means lost orders, slow kitchens and billing mistakes. ServeSuite puts the whole flow on screen:

1. 🧑‍🍳 **The waiter** picks a table and taps dishes to add them
2. 👨‍🍳 **The kitchen** sees the order at once and marks each dish done when it's ready
3. 🔔 **The waiter** sees which dishes are ready to serve
4. 🧾 **The admin** checks out the table, takes payment and prints a PDF bill

## 👥 Features by role

| Role | What they can do |
|---|---|
| **🧑‍🍳 Waiter** | Pick a table, add dishes with one tap, search and filter the menu, see which dishes are ready |
| **👨‍🍳 Chef** | One ticket per table, updated live, and a **Done** button for each dish |
| **🛡️ Admin** | Everything a waiter can do, plus checkout, PDF bills, bill history, the menu with photos, tables and seats, staff approval and a daily dashboard |

## ⭐ Highlights

- ⚡ **Live updates:** order and kitchen screens refresh on their own, with no page reloads
- 🗺️ **Visual table plan:** see at a glance which tables are free, busy and how much they owe
- 🧾 **PDF bills:** generated automatically at checkout and kept in the bill history
- 📊 **Daily dashboard:** money taken today, tables in use, dishes cooking and amount still to pay
- 🔐 **Security:** hashed passwords, CSRF protection, role-based access and admin approval for new staff
- 🔑 **Password reset:** by a 6-digit code sent by email
- 🥤 **Smart routing:** drinks skip the kitchen and go straight to the waiter
- 📱 **Responsive:** works on desktop, tablet and phone

## 🖼️ Screenshots

<table>
  <tr>
    <td width="50%"><img src="screenshots/table-plan.png" alt="Table plan showing busy and free tables"></td>
    <td width="50%"><img src="screenshots/kitchen.png" alt="Kitchen screen with one ticket per table"></td>
  </tr>
  <tr>
    <td align="center"><b>Table plan</b>: busy tables show the bill so far</td>
    <td align="center"><b>Kitchen</b>: one live ticket per table</td>
  </tr>
  <tr>
    <td width="50%"><img src="screenshots/dashboard.png" alt="Admin dashboard with today's numbers"></td>
    <td width="50%"><img src="screenshots/login.png" alt="Login page"></td>
  </tr>
  <tr>
    <td align="center"><b>Admin dashboard</b>: today at a glance</td>
    <td align="center"><b>Login</b>: one page for every role</td>
  </tr>
</table>

## 🚀 Run it locally

**You need:** PHP 7.4 or newer with `mysqli`, and MySQL or MariaDB. [XAMPP](https://www.apachefriends.org/) or WAMP includes both.

1. Put this folder in your web root (`htdocs` for XAMPP, `www` for WAMP).
2. In phpMyAdmin, create a database called `restaurant` and import `database/restaurant.sql`.
   > ⚠️ The import replaces any existing tables with the same names.
3. Open **http://localhost/restaurant-management-system/**

**Upgrading from an earlier version?** Don't import. Back up your database, then run this from the project folder. It keeps your data and hashes old passwords:

```bash
php database/upgrade.php
```

**Settings:** the database defaults to host `localhost`, user `root` and no password. Change them with the `DB_HOST`, `DB_USER`, `DB_PASS` and `DB_NAME` environment variables. PHP needs write access to `storage/bills` and `uploads/menu`.

### 🔑 Demo logins

| Role | Email | Password |
|---|---|---|
| Admin | admin@example.com | Admin1234 |
| Waiter | waiter1@example.com | Waiter1234 |
| Chef | chef@example.com | Chef1234 |

## 🛠️ Tech stack

| Layer | Technology |
|---|---|
| Backend | PHP (no framework) |
| Database | MySQL / MariaDB |
| Frontend | HTML, CSS, vanilla JavaScript |
| PDF bills | [FPDF](http://www.fpdf.org/) |

## 📁 Project structure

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
assets/          Stylesheet, script, font and logo
database/        Tables with demo data, and the upgrade script
storage/bills/   PDF bills
uploads/menu/    Food photos
lib/fpdf/        FPDF library
docs/            Project report and presentation
screenshots/     Images used in this README
```

Files whose names start with `_` are parts of a page, not pages you open.

**Making it yours:** change the restaurant name and address in `config/app.php`, the colours at the top of `assets/css/app.css`, and the side menu in `includes/sidebar.php`.

## 📌 Good to know

- New staff who register need an admin to approve them on the **Staff** page.
- Password reset emails a 6-digit code. XAMPP and WAMP can't send email until you set up SMTP. Until then, an admin can set waiter and chef passwords on the Staff page.
- Items in the **Drinks** category skip the kitchen.

## 🚧 Known limits

- Login attempts aren't rate-limited. Add that, and use HTTPS, before putting it online.
- Bills don't include tax yet.
- The report and presentation in `docs/` show the earlier design.

## 👤 Author

**Parth Lathiya**, Surat, India

[![GitHub](https://img.shields.io/badge/GitHub-parth0017-181717?logo=github)](https://github.com/parth0017)
[![LinkedIn](https://img.shields.io/badge/LinkedIn-Parth%20Lathiya-0A66C2?logo=linkedin)](https://www.linkedin.com/in/parth-lathiya-9667a2351)
[![Email](https://img.shields.io/badge/Email-parthlathiya0017%40gmail.com-EA4335?logo=gmail&logoColor=white)](mailto:parthlathiya0017@gmail.com)

⭐ If you found this useful, consider giving the repo a star!
