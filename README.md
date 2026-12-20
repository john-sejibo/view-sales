# Leo Sale: Sales, Inventory and Profit (Laravel 12 + Bootstrap 5)

Requirements: **PHP 8.2 or newer (works on 8.4)**, Composer 2, MySQL 8 / MariaDB 10.6+.
Required PHP extensions: mbstring, openssl, pdo_mysql, tokenizer, xml, ctype, json, fileinfo.

## 1. Install
```bash
unzip leo-sale.zip && cd leo-sale
bash setup.sh          # Windows: setup.bat
```
(This runs `composer install`, creates `.env` and generates the app key.)

## 2. Choose your admin login (optional)
In `.env` add before seeding:
```
SEED_ADMIN_EMAIL=you@yourbusiness.com
SEED_ADMIN_PASSWORD=UseAStrongPassword#2026
```
If you skip this, the default is `admin@example.com` / `ChangeMe#2026`. **Change it right after first sign-in.**

## 3. Create the database
```sql
CREATE DATABASE leo_sale CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE USER 'leo_user'@'localhost' IDENTIFIED BY 'A-strong-password-here';
GRANT ALL PRIVILEGES ON leo_sale.* TO 'leo_user'@'localhost';
FLUSH PRIVILEGES;
```
Put the same user and password in `.env` (`DB_USERNAME`, `DB_PASSWORD`).

## 4. Tables and first data
```bash
php artisan migrate --seed
php artisan db:seed --class=DemoDataSeeder   # optional: 15 products, 30 days of sales, expenses
php artisan serve
```
Open http://127.0.0.1:8000

Demo logins (only if you ran DemoDataSeeder): `manager@example.com` and `cashier@example.com`, password `Demo#Pass2026`.
**Never run DemoDataSeeder on the client's live system.**

## Roles
| Role | Can do |
|---|---|
| Admin | Everything, plus users, audit log, settings |
| Manager | Products, purchases, stock, expenses, returns, reports, profit |
| Cashier | POS sales, own sales list, view products (no cost prices), add customers |

## How profit is worked out
- Net sales = sales total (after discounts) minus refunds
- Cost of goods sold = cost of what was sold minus cost of what was returned
- Gross profit = net sales minus cost of goods sold
- Net profit = gross profit minus expenses

The cost of each item is saved on the sale line when it is sold, so changing a product's cost later never alters old profit.
Purchases update a product's cost with a weighted average of old and new cost.

## Security built in
Hashed passwords, strong password rules, login lockout (5 tries / 5 min), session regeneration, encrypted sessions, CSRF on every form,
role checks on every route, prices and totals always calculated on the server, database transactions with row locks (no overselling),
audit log of changes and logins, security headers incl. a strict Content-Security-Policy (no external scripts or CDNs),
CSV export protected against formula injection, and `no-store` caching for signed-in pages.

## Going live checklist
1. `APP_ENV=production`, `APP_DEBUG=false`, `SESSION_SECURE_COOKIE=true`, and serve only over HTTPS.
2. Point the web server document root to the `public/` folder. Never expose the project root or `.env`.
3. `php artisan config:cache && php artisan route:cache && php artisan view:cache`
4. Set real mail settings (`MAIL_MAILER=smtp`, host, user, password) so low-stock emails reach the admin.
5. Back up the database daily. Remove the default admin password.

## Folder guide
- `app/Services`: business rules (sales, purchases, returns, stock, profit)
- `app/Http/Controllers`: screens. `ResourceController` powers Products, Categories, Suppliers, Customers, Expenses and Users
- `resources/views`: pages. `public/css/app.css` and `public/js/app.js`: design and POS logic
- `database/migrations`, `database/seeders`
