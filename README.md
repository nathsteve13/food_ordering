# Food Ordering System

A web app for a small restaurant. Customers can browse the menu, add food to a cart and check out. Admins manage the menu, categories and orders, and see a sales report on the dashboard.

Built with Laravel 10 and MySQL as a group project for a university course in 2025.

## Features

**Customer**
- Browse the menu by category and see the details of each dish
- Cart: add, remove and change the quantity
- Checkout, with the total calculated on the server from the menu prices
- "My Orders" page to follow the status of an order

**Admin**
- Dashboard with a sales report
- Manage food and categories (create, edit, delete, restore deleted items)
- Manage orders: list, detail, edit, delete, restore
- Update the order status (pending, processed, ready)

## Tech

- PHP 8.1+, Laravel 10
- MySQL (SQLite in-memory for tests)
- Blade templates with Bootstrap

## Run it locally

```bash
git clone https://github.com/nathsteve13/food-ordering-system.git
cd food-ordering-system
composer install
cp .env.example .env
php artisan key:generate
```

Create a MySQL database called `food_ordering`, set `DB_USERNAME` and `DB_PASSWORD` in `.env`, then:

```bash
php artisan migrate --seed
php artisan serve
```

Open http://localhost:8000.

### Demo accounts

The seeder creates two accounts:

| Role     | Username   | Password   |
|----------|------------|------------|
| Admin    | `admin`    | `password` |
| Customer | `customer` | `password` |

The admin pages are at `/admin/dashboard`.

## Tests

```bash
php artisan test
```

The tests check that guests and customers can't open admin pages, and that checkout uses the real menu prices.

## Project structure

```
app/Http/Controllers   customer pages, cart and admin controllers
app/Http/Middleware    EnsureUserIsAdmin checks the admin role
app/Models             Eloquent models
database/migrations    database tables
database/seeders       menu, ingredients, sample orders, demo users
resources/views        Blade views (admin/, cart/, menus/, myOrder/ ...)
docs/                  database model (MySQL Workbench)
tests/Feature          feature tests
```

## Team

| Member | Main work |
|--------|-----------|
| [nathsteve13](https://github.com/nathsteve13) | Admin order management (order list, detail modal, status tracking, restore), cart and checkout, routes, models and migrations |
| yen | Home page, menu images, "My Orders" page |
| michaellawrence77 | Admin pagination, category display |
| soykevv | Register, cart checkout, seeders |
| cennialieta | Home page, menu detail, admin pages |
| Meychella P | Cart |

In 2026 I cleaned up the project: fixed the migrations so they run on a fresh database, added demo data, locked the admin pages to admin users, moved the checkout total to the server, and added tests.
