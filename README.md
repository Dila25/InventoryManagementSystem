# InventoryMS — Inventory Management System

A full-stack web application built with **Laravel 11** for managing inventory items and companies. Features a dark-themed UI, AJAX-powered tables with API pagination, CSRF protection, layered error handling, and a toast notification system.

---

## Table of Contents

- [Overview](#overview)
- [Features](#features)
- [Tech Stack](#tech-stack)
- [Project Structure](#project-structure)
- [Database Design](#database-design)
- [Security](#security)
- [Error Handling](#error-handling)
- [Requirements](#requirements)
- [Installation & Setup](#installation--setup)
- [Default Credentials](#default-credentials)
- [API Endpoints](#api-endpoints)
- [Viewing Logs](#viewing-logs)

---

## Overview

InventoryMS is an admin-only inventory management system. After logging in, the admin can manage two core entities:

- **Companies** — the suppliers / manufacturers of products
- **Inventory Items (Products)** — linked to companies via a foreign key

All data tables load via **JSON API calls** (10 records per page) with live search and smart pagination, without full page reloads.

---

## Features

### Authentication
- Admin login using seeded credentials
- Session-based authentication (Laravel `auth` middleware)
- CSRF protection on all forms and AJAX requests
- Session expiry handled with a custom 419 page + countdown redirect
- Login spinner feedback while authenticating

### Inventory Management
- View all products in a paginated table (10 per page)
- Live search by product name or category (300ms debounce)
- Add new products via AJAX form with field-level validation errors
- Delete products with a confirmation modal
- Quantity badges — green (>10), yellow (1–10), red (0)

### Company Management
- View all companies with their linked product count
- Add companies via inline AJAX form (no page reload)
- Edit companies via modal with pre-filled fields
- Delete companies — blocked if products are linked (business rule + DB constraint)
- Full CRUD with validation on all fields

### Toast Notification System
- Appears top-right on every action (success / error / warning / info)
- Auto-dismisses after 4 seconds with a progress bar
- Manually dismissable with ✕ button
- Covers: login success, login failure, CRUD operations, session expiry, network errors

### API-Based Pagination
- Backend returns JSON: `{ data, total, current_page, last_page, per_page }`
- Frontend renders rows and pagination controls via JavaScript
- Smart pagination with ellipsis for large page counts
- Showing `N–M of Total` info label

---

## Tech Stack

| Layer | Technology |
|---|---|
| Backend Framework | Laravel 11 (PHP 8.2+) |
| Database | MySQL 8 |
| ORM | Eloquent |
| Templating | Blade |
| Frontend | Vanilla JavaScript (fetch API) |
| Styling | Custom CSS (dark theme, no external CSS framework) |
| Auth | Laravel built-in session auth |
| Logging | Laravel Log facade → `storage/logs/laravel.log` |

---

## Project Structure

```
project/
├── app/
│   ├── Http/
│   │   └── Controllers/
│   │       ├── AuthController.php       # Login, logout
│   │       ├── ProductController.php    # Inventory CRUD + JSON API
│   │       └── CompanyController.php    # Company CRUD + JSON API
│   ├── Models/
│   │   ├── User.php                     # Auth user model
│   │   ├── Company.php                  # hasMany products
│   │   └── Product.php                  # belongsTo company
│   └── Console/
│       └── Commands/
│           └── SetupDatabase.php        # php artisan db:setup
│
├── database/
│   ├── migrations/
│   │   ├── 0001_01_01_000000_create_users_table.php
│   │   ├── 2026_07_21_173614_create_companies_table.php
│   │   └── 2026_07_21_173615_create_products_table.php   ← FK here
│   └── seeders/
│       ├── DatabaseSeeder.php
│       ├── UserSeeder.php               # Admin user
│       ├── CompanySeeder.php            # 5 demo companies
│       └── ProductSeeder.php            # 12 demo products
│
├── resources/views/
│   ├── layouts/
│   │   └── app.blade.php               # Sidebar layout + toast system + api() helper
│   ├── auth/
│   │   └── login.blade.php             # Login page with toast
│   ├── inventory/
│   │   ├── index.blade.php             # AJAX product table
│   │   └── create.blade.php            # Add product form (AJAX submit)
│   ├── companies/
│   │   └── index.blade.php             # AJAX company table + add/edit/delete
│   └── errors/
│       └── 419.blade.php               # Session expired page
│
├── routes/
│   └── web.php                         # All routes (page + JSON API)
│
└── storage/
    └── logs/
        └── laravel.log                 # All errors logged here
```

---

## Database Design

### Tables & Primary Keys

| Table | Primary Key | Type |
|---|---|---|
| `users` | `id` | BIGINT UNSIGNED AUTO_INCREMENT |
| `companies` | `id` | BIGINT UNSIGNED AUTO_INCREMENT |
| `products` | `id` | BIGINT UNSIGNED AUTO_INCREMENT |
| `password_reset_tokens` | `email` | VARCHAR (string PK) |

### Foreign Key

```
products.company_id  →  companies.id  (CASCADE ON DELETE)
```

**Migration:** `database/migrations/2026_07_21_173615_create_products_table.php` line 19:
```php
$table->foreignId('company_id')->constrained('companies')->cascadeOnDelete();
```

### Eloquent Relationships

```php
// Company.php — one company has many products
public function products() {
    return $this->hasMany(Product::class);
}

// Product.php — one product belongs to one company
public function company() {
    return $this->belongsTo(Company::class);
}
```

### Entity Relationship

```
users (1) ──────────────── (manages the system)

companies (1) ──────────── (many) products
    id PK                           id PK
    name                            name
    email                           category
    phone                           quantity
    address                         company_id FK
    timestamps                      description
                                    timestamps
```

---

## Security

### CSRF Protection

**HTML Forms** — every form uses `@csrf` Blade directive:
```blade
<form method="POST">
    @csrf   {{-- renders hidden _token input --}}
    ...
</form>
```

**AJAX Requests** — token stored in meta tag, sent as HTTP header on every fetch call:
```html
<!-- layouts/app.blade.php line 6 -->
<meta name="csrf-token" content="{{ csrf_token() }}">
```
```js
// All AJAX goes through the api() helper which attaches:
'X-CSRF-TOKEN': CSRF
```

If the token is missing or expired → Laravel returns **HTTP 419** → custom page (`errors/419.blade.php`) redirects to login after 5 seconds.

### Mass Assignment Protection

All models declare `$fillable` — only listed fields can be set via `create()` or `update()`:
```php
// Product.php
protected $fillable = ['name', 'category', 'quantity', 'company_id', 'description'];
```

### Auth Middleware

All inventory and company routes are protected:
```php
Route::middleware('auth')->group(function () {
    // all routes here require login
});
```

Unauthenticated requests are redirected to `/login`.

### Password Hashing

Passwords are never stored as plain text. Laravel's `hashed` cast applies `bcrypt` automatically:
```php
// User.php
protected function casts(): array {
    return ['password' => 'hashed'];
}
```

---

## Error Handling

Three layers of error handling on the server side:

### Layer 1 — Input Validation (422)
```php
$request->validate([
    'name'       => ['required', 'string', 'max:255'],
    'company_id' => ['required', 'exists:companies,id'],
]);
// Auto-returns 422 JSON with field errors if validation fails
```

### Layer 2 — Business Rule Check (422)
```php
// CompanyController@destroy
if ($company->products()->exists()) {
    return response()->json(['message' => 'Cannot delete — has products linked.'], 422);
}
```

### Layer 3 — try/catch (500)
```php
try {
    $product = Product::create($validated);
    return response()->json(['message' => 'Product added successfully.'], 201);

} catch (QueryException $e) {
    Log::error('DB error', ['error' => $e->getMessage()]);
    return response()->json(['message' => 'Database error while saving product.'], 500);

} catch (Exception $e) {
    Log::error('Unexpected error', ['error' => $e->getMessage()]);
    return response()->json(['message' => 'Unexpected error. Please try again.'], 500);
}
```

All unexpected errors are logged to `storage/logs/laravel.log`. Users **never** see raw error messages.

---

## Requirements

- PHP >= 8.2
- Composer
- MySQL 8.0+
- Node.js (optional — only if using Vite assets)

---

## Installation & Setup

### 1. Clone the repository

```bash
git clone <repository-url>
cd InventoryManagementSystem/project
```

### 2. Install PHP dependencies

```bash
composer install
```

### 3. Copy environment file

```bash
cp .env.example .env
```

### 4. Configure the database in `.env`

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=inven
DB_USERNAME=root
DB_PASSWORD=
```

### 5. Generate application key

```bash
php artisan key:generate
```

### 6. Auto-create database, run migrations, and seed data

```bash
php artisan db:setup
```

This single command:
1. Creates the MySQL database if it does not exist
2. Runs all migrations (creates all tables with PKs and FKs)
3. Seeds the database with demo data

> Alternatively, if the database already exists:
> ```bash
> php artisan migrate --seed
> ```

### 7. Start the development server

```bash
php artisan serve
```

Open your browser at: **http://localhost:8000**

---

## Default Credentials

| Field | Value |
|---|---|
| Email | `admin@example.com` |
| Password | `Admin@123` |
| Role | `admin` |

---

## Seeded Demo Data

### Companies (5)
| Name | Email |
|---|---|
| Tech Innovations Ltd | info@techinnovations.com |
| Global Supplies Corp | contact@globalsupplies.com |
| Nordic Electronics | hello@nordicelectronics.se |
| Pacific Hardware Co | sales@pacifichardware.com |
| Meridian Parts Inc | support@meridianparts.com |

### Products (12)
Wireless Mouse, Mechanical Keyboard, Noise Cancelling Headset, Webcam HD, USB-C Hub, Laptop Stand, Desk Lamp, HDMI Cable, LED Monitor, External SSD, Chair Cushion, Power Strip — spread across all 5 companies with varying quantities.

---

## API Endpoints

All endpoints require an active authenticated session.

| Method | URI | Description | Response |
|---|---|---|---|
| `GET` | `/inventory` | Inventory page (Blade shell) | HTML |
| `GET` | `/inventory/list` | Paginated products JSON | JSON |
| `GET` | `/inventory/add` | Add product form | HTML |
| `POST` | `/inventory` | Create product | JSON 201 |
| `DELETE` | `/inventory/{id}` | Delete product | JSON 200 |
| `GET` | `/companies` | Companies page (Blade shell) | HTML |
| `GET` | `/companies/list` | Paginated companies JSON | JSON |
| `POST` | `/companies` | Create company | JSON 201 |
| `PUT` | `/companies/{id}` | Update company | JSON 200 |
| `DELETE` | `/companies/{id}` | Delete company | JSON 200 |

### JSON Pagination Response Format

```json
{
  "data": [ { "id": 1, "name": "...", "company": { ... } } ],
  "current_page": 1,
  "last_page": 2,
  "per_page": 10,
  "total": 12
}
```

---

## Viewing Logs

All errors, warnings, and info events are written to:

```
storage/logs/laravel.log
```

**View last 50 lines (PowerShell):**
```powershell
Get-Content storage\logs\laravel.log -Tail 50
```

**Watch live as errors happen:**
```powershell
Get-Content storage\logs\laravel.log -Tail 30 -Wait
```

**Stream logs via Artisan:**
```bash
php artisan pail
```

**Clear the log:**
```bash
php artisan log:clear
```

---

## Useful Artisan Commands

```bash
php artisan db:setup          # Create DB + migrate + seed (first-time setup)
php artisan migrate:fresh --seed  # Reset everything and re-seed
php artisan migrate:status    # Show which migrations have run
php artisan route:list        # List all registered routes
php artisan serve             # Start development server on port 8000
php artisan log:clear         # Clear the application log file
```

---

## License

This project is built for educational and demonstration purposes.
