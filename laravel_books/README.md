# Books - Laravel CRUD projekt (Pest teszteléshez)

## Indítás
1. MySQL/MariaDB-ben hozd létre: `books` (éles) és `books_testing` (teszt).
2. `composer install`
3. `php artisan migrate --seed`
4. `php artisan serve`

Belépés: test@example.com / password

Tesztek: `php artisan test` (a `.env.testing` miatt a `books_testing` adatbázist használja).
