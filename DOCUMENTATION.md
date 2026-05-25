# Luna Coffee — Laravel Documentation

## System Overview

Laravel 13 application implementing secure authentication and user management for the IT-10 capstone requirements.

## Setup (Terminal)

```bash
cd /c/xampp/htdocs/Luna
composer install
/c/xampp/php83/php artisan key:generate
/c/xampp/php83/php artisan migrate:fresh --seed
/c/xampp/php83/php artisan serve
```

Visit: http://127.0.0.1:8000

## Security features (Laravel)

| Feature | Implementation |
|---------|----------------|
| SQL Injection | Eloquent / Query Builder parameterized queries |
| Password hashing | `Hash::make()` + model `'password' => 'hashed'` cast |
| CSRF | `@csrf` + `VerifyCsrfToken` middleware |
| Sessions | Laravel session driver (database) |
| Authorization | `EnsureUserIsAdmin` middleware |
| Rate limiting | Login throttle + `RateLimiter` (5 attempts) |
| Validation | Form Request rules in controllers |

## Screenshots for report

1. Login page
2. Failed login / lockout message
3. SQL injection test blocked
4. Admin dashboard
5. Add/Edit user modal
6. phpMyAdmin `users.password` (bcrypt)
7. Activity logs table
8. Non-admin view (anna — no edit/delete)

## Database tables

- `users` — id, fullname, username, password, role
- `activity_logs` — id, user_id, username, activity, timestamps
- `sessions`, `cache`, `jobs` — Laravel system tables
