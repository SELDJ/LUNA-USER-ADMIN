# Luna Coffee — Laravel (Secure Login & User Management)

Laravel 13 implementation of the IT-10 Secure Login and User Management Module for Luna Coffee.

## Requirements met

- Login, logout, session management, invalid login handling
- Hashed passwords (bcrypt), Eloquent ORM (SQL injection safe)
- User CRUD (admin only), roles: admin / user
- Activity logs (AAA accounting)
- Login rate limiting (5 attempts / 15 min)
- Responsive UI with gradient buttons and glassmorphism login

## Run in terminal

### 1. Start MySQL

```bash
/c/xampp/mysql_start.bat
```

### 2. Install & configure (first time only)

```bash
cd /c/xampp/htdocs/Luna
composer install
cp .env.example .env   # skip if .env exists
/c/xampp/php83/php artisan key:generate
```

Set MySQL in `.env`:

```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_DATABASE=luna_coffee
DB_USERNAME=root
DB_PASSWORD=
```

### 3. Create database & seed

```bash
/c/xampp/mysql/bin/mysql.exe -u root -e "CREATE DATABASE IF NOT EXISTS luna_coffee;"
/c/xampp/php83/php artisan migrate:fresh --seed
```

### 4. Start Laravel dev server

```bash
/c/xampp/php83/php artisan serve
```

Open: **http://127.0.0.1:8000**

### Or use XAMPP Apache

Open: **http://localhost/Luna/public**

(Root `.htaccess` redirects to `public/`)

## Default login

| Username | Password   | Role  |
|----------|------------|-------|
| admin    | Admin@123  | admin |
| anna     | Admin@123  | user  |

## Useful artisan commands

```bash
/c/xampp/php83/php artisan migrate:fresh --seed   # reset DB
/c/xampp/php83/php artisan route:list
/c/xampp/php83/php artisan serve --port=8000
```

## Project structure

```
app/
  Http/Controllers/     # Login, Dashboard, User, ActivityLog
  Http/Middleware/      # EnsureUserIsAdmin
  Models/               # User, ActivityLog
  Services/             # ActivityLogger
resources/views/        # Blade templates
routes/web.php          # Routes
public/                 # CSS, JS, images (web root)
legacy-plain-php/       # Original plain PHP version (archived)
```

## Demo checklist

1. Valid login — `admin` / `Admin@123`
2. Invalid login — wrong password
3. SQL injection — username `' OR '1'='1` → blocked
4. Admin — add/edit/delete users
5. User role — login as `anna` (view only)
6. Password hashing — check `users` table in phpMyAdmin
7. Activity logs — dashboard Logs Table

## Submission files

1. Source code (this project)
2. Database: run `php artisan migrate:fresh --seed` or export from phpMyAdmin
3. Documentation with screenshots (`DOCUMENTATION.md`)
