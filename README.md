# LibraTrack - Smart Library Management System

Built with PHP, Laravel and MySQL.

## Run it

1. Install PHP 8.3+, Composer and MySQL.
2. Create an empty MySQL database called `libratrack`.
3. `composer install`
4. `cp .env.example .env`, then set `DB_PASSWORD` and `SEED_PASSWORD` in `.env`.
5. `php artisan key:generate`
6. `php artisan migrate --seed`
7. `php artisan serve` and open http://localhost:8000

Sample accounts: `librarian@libratrack.test` and `member@libratrack.test`, both using your `SEED_PASSWORD`.

## Tests

`php artisan test`
