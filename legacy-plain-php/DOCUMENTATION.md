# Luna Coffee — Project Documentation

## System Overview

This project implements a **Secure Login and User Management Module** for Luna Coffee, aligned with IT-10 requirements covering SQL Injection prevention, CIA Triad, and AAA Framework.

## Screenshots Checklist

Capture the following for submission:

1. Login page (`http://localhost/Luna/`)
2. Invalid login error message
3. SQL injection attempt blocked (`' OR '1'='1`)
4. Admin dashboard with User Management and Logs tables
5. Add/Edit User modal
6. phpMyAdmin — `users.password` column showing bcrypt hashes
7. Activity logs after login/logout/CRUD operations
8. Non-admin user view (no Add/Edit/Delete buttons)

## CIA Triad

| Principle       | Implementation |
|-----------------|----------------|
| Confidentiality | Passwords hashed with bcrypt; sessions use httponly cookies |
| Integrity       | Server-side validation; CSRF tokens; prepared statements |
| Availability    | Graceful error messages; system remains usable with bad input |

## AAA Framework

| Component        | Implementation |
|------------------|----------------|
| Authentication   | Login verifies credentials against hashed passwords |
| Authorization    | Admin-only user management; role stored in session |
| Accounting         | All logins, logouts, failures, and CRUD logged in `logs` table |

## Security Testing

### SQL Injection
```
Username: ' OR '1'='1
Password: anything
Expected: Login fails with "Invalid credentials"
```

### Valid Login
```
Username: admin
Password: Admin@123
```

### Role Restriction
Login as `anna` / `Admin@123` — can view users and logs but cannot add, edit, or delete.

## Database Design

**users**
- `id`, `fullname`, `username`, `password`, `role`, `created_at`, `updated_at`

**logs**
- `id`, `user_id`, `username`, `activity`, `created_at`

## Group Members

_Add your group members here before submission._

## Installation Summary

1. XAMPP: Apache + MySQL running
2. Run `http://localhost/Luna/setup.php` once
3. Delete `setup.php`
4. Access `http://localhost/Luna/`
