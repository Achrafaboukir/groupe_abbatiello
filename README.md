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

## Diagramme de classes

```mermaid
classDiagram
    direction TB

    class Theme {
        +bigint id
        +string name
        +string font_family
        +string background_color
        +string primary_color
        +string secondary_color
        +string text_color
        +timestamp deleted_at
        +timestamp created_at
        +timestamp updated_at
    }

    class Brand {
        +bigint id
        +string name
        +string tag
        +string logo
        +string favicon
        +json design_config
        +bigint theme_id
        +json links
        +string sms_phone_number
        +string email_from_address
        +string email_from_name
        +timestamp deleted_at
        +timestamp created_at
        +timestamp updated_at
    }

    class Store {
        +bigint id
        +bigint brand_id
        +bigint core_store_id
        +string name
        +string slug
        +string franchise_number
        +string primary_color
        +string secondary_color
        +string logo
        +string address
        +string city
        +string state
        +string zip_code
        +string phone
        +string email
        +boolean is_active
        +string project_type
        +date start_date
        +date expected_opening_date
        +timestamp deleted_at
        +timestamp created_at
        +timestamp updated_at
    }

    class User {
        +bigint id
        +bigint brand_id
        +bigint store_id
        +string first_name
        +string last_name
        +string email
        +timestamp email_verified_at
        +string password
        +string role
        +string user_code
        +boolean is_active
        +date hired_at
        +date terminated_at
        +string termination_reason
        +boolean is_work_stoppage
        +date work_stoppage_start_date
        +date work_stoppage_end_date
        +date birth_date
        +string locale
        +string remember_token
        +timestamp deleted_at
        +timestamp created_at
        +timestamp updated_at
    }

    class PasswordResetToken {
        +string email
        +string token
        +timestamp created_at
    }

    class Session {
        +string id
        +bigint user_id
        +string ip_address
        +text user_agent
        +longtext payload
        +integer last_activity
    }

    class Cache {
        +string key
        +mediumtext value
        +integer expiration
    }

    class CacheLock {
        +string key
        +string owner
        +integer expiration
    }

    class Job {
        +bigint id
        +string queue
        +longtext payload
        +tinyint attempts
        +integer reserved_at
        +integer available_at
        +integer created_at
    }

    class JobBatch {
        +string id
        +string name
        +integer total_jobs
        +integer pending_jobs
        +integer failed_jobs
        +longtext failed_job_ids
        +mediumtext options
        +integer cancelled_at
        +integer created_at
        +integer finished_at
    }

    class FailedJob {
        +bigint id
        +string uuid
        +text connection
        +text queue
        +longtext payload
        +longtext exception
        +timestamp failed_at
    }

    Theme "1" --> "0..*" Brand : theme_id
    Brand "1" --> "0..*" Store : brand_id
    Brand "1" --> "0..*" User : brand_id
    Store "1" --> "0..*" User : store_id
    Store "0..1" --> "0..*" Store : core_store_id
    User "0..1" --> "0..*" Session : user_id
```

### Relations

| Table | Foreign Key | References | On Delete |
|-------|-------------|------------|-----------|
| `brands` | `theme_id` | `themes.id` | SET NULL |
| `stores` | `brand_id` | `brands.id` | CASCADE |
| `stores` | `core_store_id` | `stores.id` (self) | SET NULL |
| `users` | `brand_id` | `brands.id` | SET NULL |
| `users` | `store_id` | `stores.id` | SET NULL |
| `sessions` | `user_id` | `users.id` | — |

### Contraintes d'unicité

| Table | Colonne(s) unique(s) |
|-------|----------------------|
| `brands` | `tag` |
| `stores` | `slug` |
| `users` | `email`, `user_code` |
| `password_reset_tokens` | `email` |
| `failed_jobs` | `uuid` |

## Notes

- Filament generated assets are machine-generated and can be rebuilt with `php artisan filament:assets`.
- If logos or styles look outdated after pulling changes, rebuild assets and clear cache.
