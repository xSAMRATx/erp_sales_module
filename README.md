# ERP Sales Module

A complete sales module for an ERP system, built with **Laravel 13** and **Blade + Tailwind CSS 4**.
A logged-in user manages customers and products, records multi-product sales with
quantities and discounts, tracks stock, and prints invoices.

## Features

- **Authentication** (Laravel Breeze): login, password reset, profile.
  Public registration is disabled — this is an internal ERP, users are created by the seeder/admin.
- **Dashboard**: total/monthly revenue, sales, customers, products, low-stock count,
  recent sales, top products and low-stock list.
- **Customers**: full CRUD with search and pagination. A customer with sales cannot be deleted.
- **Products**: full CRUD with SKU, price, stock, search, pagination and low-stock highlighting.
  A product used in sales cannot be deleted.
- **Sales**: create, list (search by invoice/customer/product + date filter), details,
  edit and delete. Multi-product lines with quantity and discount percentage.
  - Total is always calculated on the server; the client total is never trusted.
  - Stock is checked and reduced inside a transaction with row locks
    (consistent lock order), and restored on update/delete.
  - Each line stores a `unit_price` snapshot, so old invoices never change
    when a product price changes later.
  - Sales use soft deletes.
- **Invoice**: printable invoice page (browser Print / Save PDF) per sale.
- **Reports**: date-range revenue, orders, average order, top customers,
  top products, sales list and CSV export.
- **Center of truth**: currency, page size and low-stock threshold live in
  `config/erp.php` (env: `ERP_CURRENCY`, `ERP_PER_PAGE`, `ERP_LOW_STOCK_THRESHOLD`).
  Code follows the config, never hardcodes these values.

## Tech stack

- PHP 8.3+, Laravel 13, Laravel Breeze
- Blade, Tailwind CSS 4, Alpine.js, Vite 8
- SweetAlert2 for delete confirmation
- SQLite by default (MySQL works too)

## Getting started

```bash
git clone https://github.com/xSAMRATx/erp_sales_module.git
cd erp_sales_module

composer install
npm install

cp .env.example .env
php artisan key:generate
```

Set the admin credentials in `.env` (no default password is shipped):

```env
ADMIN_EMAIL=admin@gmail.com
ADMIN_PASSWORD=your-strong-password
```

```bash
php artisan migrate --seed
npm run build        # or: npm run dev

php artisan serve
```

Open http://localhost:8000 and log in with the admin credentials above.
The seeder also creates sample customers and products; seeding again is safe
and does not duplicate data.

## Tests

```bash
php artisan test
```

Feature tests cover authentication, closed registration, customer/product CRUD,
search and pagination, server-side totals, stock checks and restore, invoice
price snapshots, dashboard, reports and CSV export.

## Project structure

- `app/Http/Controllers` — dashboard, customers, products, sales, reports
- `app/Services/SaleService.php` — sale save/delete business logic (stock + totals)
- `app/Http/Requests` — customer, product and sale validation
- `app/Models` — `Customer`, `Product`, `Sale`, `SaleProduct`
- `config/erp.php` — currency, pagination and low-stock settings
- `resources/views` — Blade pages; `resources/js/sale-form.js` — sale line editor

## Author

**Md. Abdul Aziz Samrat** — [GitHub](https://github.com/xSAMRATx) · [LinkedIn](https://www.linkedin.com/in/aziz-samrat)
