# Groupe Abbatiello - Franchise Admin

Laravel 12 + Filament 5 admin application for managing franchise data:
- Brands
- Stores (restaurants)
- Users
- Themes

The admin panel is available at `/admin`.

## Features

- Multi-language UI (French / English)
- Language switch from the profile menu
- Theme management
- Dashboard widgets (stats, recent users/stores, project chart)
- Soft deletes on key entities

## Tech Stack

- PHP 8.4
- Laravel 12
- Filament 5.3
- MySQL (recommended for local XAMPP setup)
- Vite / Node.js for frontend assets

## Prerequisites

- PHP 8.4+
- Composer
- Node.js + npm
- MySQL (or MariaDB)

## Local Setup

### 1) Clone and install dependencies

```bash
composer install
npm install
```

### 2) Create environment file

```bash
copy .env.example .env
```

### 3) Create database

Create a MySQL database:

```sql
CREATE DATABASE groupe_abbatiello CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

### 4) Configure `.env`

Set database values in `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=groupe_abbatiello
DB_USERNAME=root
DB_PASSWORD=
```

### 5) Generate app key, migrate, and seed

```bash
php artisan key:generate
php artisan migrate --seed
```

### 6) Build Filament and frontend assets

```bash
php artisan filament:assets
npm run build
```

## Run the Project

### Option A: simple run

```bash
php artisan serve
```

Open: `http://127.0.0.1:8000` (redirects to `/admin`).

### Option B: full dev workflow (recommended)

```bash
composer run dev
```

This starts server, queue listener, logs, and Vite dev server together.

## Default Admin Account (seeded)

After `php artisan migrate --seed`:

- Email: `admin@example.com`
- Password: `password`

## Localization

- Supported locales: `fr`, `en`
- Locale is persisted per user and in session
- Switch endpoint: `/locale/{locale}`

## Tests

Run all tests:

```bash
php artisan test
```

Run only feature example test:

```bash
php artisan test tests/Feature/ExampleTest.php
```

## Useful Commands

```bash
php artisan optimize:clear
php artisan route:list
php artisan route:list --name=locale.switch
```

## Notes

- Filament generated assets are machine-generated and can be rebuilt with `php artisan filament:assets`.
- If logos or styles look outdated after pulling changes, rebuild assets and clear cache.
