# ERP Sales Module

A small sales module for an ERP system, built with **Laravel 12** and **Blade + Tailwind CSS**.
It lets a logged-in user record sales for customers, with several products per sale, quantities and discounts.

## Features

- **Authentication** with Laravel Breeze (login, register, password reset, profile)
- **Sales list** with customer, products, amount and date (paginated)
- **Create sale** form:
  - pick a customer
  - add multiple products, each with quantity and discount percentage
  - total amount and sale date (today or later)
  - saved with AJAX and validated on the server (errors returned as JSON)
- **Edit and delete sale** — stock is restored and the total recalculated on update/delete
- Total amount is always calculated on the server from product price, quantity and discount; stock is checked and reduced inside a transaction
- All sales pages and AJAX endpoints require login
- Data model: customers, products (price + stock), sales and sale-product lines
- Sales use soft deletes
- Dummy data seeder for customers and products

## Status

Core sales flow is complete: create, list, edit and delete, with feature tests covering
authentication, server-side totals, stock checks and stock restore.
Customer and product management screens are not built yet; customers and products come from the seeder.

## Tech stack

- PHP 8.2+, Laravel 12, Laravel Breeze
- Blade, Tailwind CSS, Alpine.js, Vite
- SweetAlert2 for alerts
- SQLite by default (MySQL works too)

## Getting started

```bash
git clone https://github.com/xSAMRATx/erp_sales_module.git
cd erp_sales_module

composer install
npm install

cp .env.example .env
php artisan key:generate
php artisan migrate --seed

php artisan serve   # terminal 1
npm run dev         # terminal 2
```

Open http://localhost:8000. The seeder creates a demo admin user (`admin@gmail.com`, password from `ADMIN_PASSWORD`, default `admin123` — change it before any real use) plus 5 customers and 10 products. Seeding again is safe; it does not duplicate data.

## Project structure

- `app/Http/Controllers/SaleController.php` — sales list, create, edit and AJAX product lookup
- `app/Models` — `Customer`, `Product`, `Sale`, `SaleProduct`
- `resources/views/sales` — Blade pages for the sales list, create and edit
- `database/migrations` — table definitions

## Author

**Md. Abdul Aziz Samrat** — [GitHub](https://github.com/xSAMRATx) · [LinkedIn](https://www.linkedin.com/in/aziz-samrat)
