# InventoryOS

InventoryOS is a web app for tracking products, stock quantities, and inventory value across a team. I built it for my second-year, fourth-semester Software Engineering course.

## Features

- **Dashboard** — View total inventory value, units in stock, and the number of distinct products. Inventory value is the sum of quantity × unit price for each product.
- **Inventory** — Add, edit, and delete products. The app checks quantities and prices before saving.
- **Team access** — Managers can link employees to a shared inventory through Settings. Employees without a manager use their own inventory.

## Run locally with XAMPP

The app uses PHP with MySQLi, MySQL or MariaDB, and vanilla JavaScript. No frontend build is required.

1. Open a terminal in your XAMPP `htdocs` folder and clone the repository.

   ```sh
   git clone https://github.com/CptVedant/Inventory_tracker.git
   ```

2. Start Apache and MySQL in the XAMPP Control Panel. The links below use Apache port **8081**. For Apache on port 80, omit `:8081`.
3. Open [phpMyAdmin](http://localhost:8081/phpmyadmin/) and import [database/schema.sql](database/schema.sql) into a fresh installation. The script creates and selects `inventory_tracker` and includes no user accounts or products.
4. Check [php/config.php](php/config.php) against your local MySQL settings. The defaults use `localhost`, port 3306, user `root`, and an empty password. Keep local credentials out of commits.
5. [Create an account](http://localhost:8081/Inventory_tracker/signup.php), then [sign in](http://localhost:8081/Inventory_tracker/login.php).

## Try shared inventory

New accounts start as employees. To set up the first manager, replace the example email with your registered email and run this query in phpMyAdmin.

```sql
UPDATE inventory_tracker.users
SET role = 'manager'
WHERE email = 'manager@example.com';
```

Sign out and back in. Register a second account, then use the manager’s Settings page to link the employee by email. Open the employee account in a separate browser and compare the two dashboards.

For example, adding 100 units at $10 each to an empty shared inventory should give both accounts **$1,000.00** in inventory value, **100** total units, and **1** product.

## Project layout

| Location | Contents |
| --- | --- |
| Root PHP files | Account pages, dashboard, inventory, and settings |
| `php/` | Database connection, validation, and request handlers |
| `js/` and `css/` | Browser interactions and styles |
| `database/schema.sql` | Empty database structure |
| `legacy/` | Earlier HTML version of the course project |
