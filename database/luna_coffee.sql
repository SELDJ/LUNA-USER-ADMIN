-- Luna Coffee Laravel - Database export
-- Import: mysql -u root luna_coffee < database/luna_coffee.sql
-- Or use: php artisan migrate:fresh --seed

CREATE DATABASE IF NOT EXISTS luna_coffee
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE luna_coffee;

-- Run migrations via Laravel for full schema:
-- php artisan migrate:fresh --seed
