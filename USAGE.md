# Laravel API Scaffold: User & Auth

<p align="center">
  <a href="https://laravel.com" target="_blank">
    <img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo">
  </a>
</p>

<p align="center">
  <a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Laravel Version"></a>
  <a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
  <a href="https://opensource.org/licenses/MIT"><img src="https://img.shields.io/badge/license-MIT-brightgreen" alt="License"></a>
</p>

---

## Overview

This project is a **Laravel API scaffold** focused on **user management and authentication**. It provides:

- JWT authentication with **access & refresh tokens**
- Role-based access: `user`, `admin`, `merchant`
- Versioned API routes (`v1`, `v2`, etc.)
- Centralized **request validation**
- **Consistent JSON API responses**
- Service-oriented architecture for scalability

---

## Features

- User Registration & Login  
- Email verification and account activation  
- Password reset and change  
- Role-based middleware for API protection  
- Centralized services for business logic  
- Request classes for validation  
- Versioned API structure  

---

## Project Architecture

```
app/
├── Models/            # Eloquent models (User, etc.)
├── Services/          # Business logic (AuthService, UserService)
├── Http/
│   ├── Controllers/   # Controllers handle HTTP requests, call Services
│   ├── Requests/      # Request validation (RegisterRequest, LoginRequest, etc.)
│   └── Middleware/    # Role-based JWT guards (AdminMiddleware, MerchantMiddleware, etc.)
routes/
├── v1/
│   ├── auth.php       # Authentication routes
│   ├── users.php      # User-related routes
│   └── merchants.php  # Merchant routes
└── api.php            # Main API entry, loads versioned routes
```

**Workflow:**

1. Controller receives HTTP request → validates with **Request class**  
2. Service contains business logic → interacts with **Model**  
3. Middleware protects routes → checks JWT, roles  
4. Routes define endpoints and versioning

**Why this architecture:**  
- Thin controllers → more readable  
- Services hold logic → easier to maintain and test  
- Versioned routes → future-proof API  

---

## Installation

1. **Clone repository**
```bash
git clone <repo-url>
cd auth-app
```

2. **Install dependencies**
```bash
composer install
```

3. **Copy .env**
```bash
cp .env.example .env
```

4. **Generate app key**
```bash
php artisan key:generate
```

5. **Set up database** in `.env`
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=your_db
DB_USERNAME=root
DB_PASSWORD=
```

6. **Run migrations**
```bash
php artisan migrate
```

7. **Publish JWT config**
```bash
php artisan vendor:publish --provider="PHPOpenSourceSaver\JWTAuth\Providers\LaravelServiceProvider"
```

8. **Set JWT secret**
```bash
php artisan jwt:secret
```

9. **Start server**
```bash
php artisan serve
```
Access API: `http://127.0.0.1:8000/api/v1/...`

---

## Altering the User Table

To customize the `users` table:

```bash
php artisan make:migration update_users_table --table=users
```

Example migration:

```php
Schema::table('users', function (Blueprint $table) {
    $table->enum('user_type', ['user','admin','merchant'])->default('user')->change();
    $table->enum('role', ['read','read_write'])->nullable()->after('user_type');
    $table->decimal('wallet_balance',10,2)->default(0);
    $table->decimal('cashback_balance',10,2)->default(0);
    $table->string('user_pin')->nullable();
    $table->boolean('bvn_verified')->default(false);
    $table->boolean('phone_verified')->default(false);
    $table->date('dob')->nullable();
    $table->enum('sex', ['male','female','other'])->nullable();
    $table->string('otp')->nullable();
    $table->timestamp('otp_expires_at')->nullable();
    $table->enum('otp_reason', ['registration','password_reset','two_factor','other'])->nullable();
    $table->integer('invalid_pin_tries')->default(0);
    $table->timestamp('invalid_pin_tries_at')->nullable();
});
```

Run migration:
```bash
php artisan migrate
```

---

## API Endpoints (v1)

- **Register:** `POST /api/v1/auth/register`  
- **Login:** `POST /api/v1/auth/login`  
- **Refresh token:** `POST /api/v1/auth/refresh`  
- **Logout:** `POST /api/v1/auth/logout` (JWT protected)  
- **User-related routes:** `/api/v1/users/...`  
- **Merchant-related routes:** `/api/v1/merchants/...`  

Use **middleware** to protect routes: `auth:api`, `AdminMiddleware`, `MerchantMiddleware`.

---

## Adding New Features

1. Add **Request Class** in `app/Http/Requests/`
2. Add **Service Class** in `app/Services/`
3. Add **Controller** in `app/Http/Controllers/`
4. Add **routes** in versioned route file (`routes/v1/`)
5. Use middleware for **role-based protection**
6. Keep **Controllers thin**, all logic goes into **Services**

---

## Contributing

- Fork and submit PRs
- Follow PSR-12 coding standards
- Maintain **Service → Controller → Route** pattern

---

## License

MIT License. See [LICENSE](LICENSE)
```

}

