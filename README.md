# Laravel Auth & User Management API

A Laravel-based REST API for user authentication and management, including **registration, login, logout.

---

## 📦 Features

### Authentication
- **User Registration** (`POST /api/v1/auth/register`)
    - Validates `name`, `email`, `password`, and `password_confirmation`.
    - Creates a user and returns a Sanctum API token.

- **User Login** (`POST /api/v1/auth/login`)
    - Validates credentials.
    - Only active users can log in (`active` middleware).
    - Returns Sanctum token on successful login.

- **Logout** (`POST /api/v1/auth/logout`)
    - Revokes the current device’s token.
    - Protected by `auth:sanctum` and `active` middleware.

- **Logout from All Devices** (`POST /api/v1/auth/logout-all`)
    - Revokes all tokens for the authenticated user.
    - Protected by `auth:sanctum` and `active` middleware.


---

### Admin / User Management
- **Get all active users** (`GET /api/v1/users/active`)
- **Get all inactive users** (`GET /api/v1/users/inactive`)
- **Query Scopes** in `User` model: `active()` and `inactive()`

---

## 🔒 Middleware
- **`auth:sanctum`** → Ensures user is authenticated.
- **`active`** → Ensures user account is active.

---


---

## 🛠 Tech Stack
- Laravel 12
- - PHP 8.2
- Laravel Sanctum for API token authentication
- SQLite

---

## ⚡ Installation

```bash
# Clone the repo
git clone https://github.com/sobhysayed/laravel-auth-api.git
cd laravel-auth-api

# Install dependencies
composer install

# Copy env
cp .env.example .env

# Set database credentials in .env
# Run migrations
php artisan migrate

# Serve the app
php artisan serve
