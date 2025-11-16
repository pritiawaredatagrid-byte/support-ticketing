# Support Ticketing - Laravel (skeleton)

This is a lightweight **project skeleton** for a Support Ticketing system in Laravel.  
It contains essential files you asked for: role middleware, admin seeder, ticket migrations, controllers, API endpoints, and simple member/admin dashboard views.

> Important: This is a *skeleton* only (framework files like `vendor/` are NOT included). Use `composer install` to install dependencies.

## Requirements
- PHP ^8.1
- Composer
- MySQL or other database supported by Laravel
- Node + npm (optional for frontend assets)

## Installation

1. Place this folder inside your local Laravel project (or use it as a new project root).
2. Update `composer.json` if needed and run:
   ```
   composer install
   ```
3. Copy `.env.example` to `.env` and configure DB connection.
4. Generate app key:
   ```
   php artisan key:generate
   ```
5. Run migrations and seed admin user:
   ```
   php artisan migrate
   php artisan db:seed
   ```
6. Start dev server:
   ```
   php artisan serve
   ```

## What is included
- `app/Http/Middleware/RoleMiddleware.php` — simple role check middleware (register in `app/Http/Kernel.php`)
- `database/migrations/*` — users + tickets migrations
- `database/seeders/AdminUserSeeder.php` — seeds `admin@example.com` with password `password`
- `app/Http/Controllers/Api/ApiTicketController.php` — API endpoints for tickets
- `app/Http/Controllers/TicketController.php` — simple web controller for member dashboard
- `routes/web.php` and `routes/api.php`
- Simple Blade views for admin and member dashboards

## Notes / Next steps (you may want to do)
- Register `RoleMiddleware` in `app/Http/Kernel.php`:
```php
protected $routeMiddleware = [
    // ...
    'role' => \App\Http\Middleware\RoleMiddleware::class,
];
```
- Add `HasApiTokens` to `App\Models\User` if you use Sanctum for API auth.
- Add authentication scaffolding (Breeze / Jetstream / Fortify) or custom auth.
- Adjust PHP version in `composer.json` to match your local PHP.

If you want, I can:
- Convert this skeleton into a full laravel project (run `composer create-project` locally) and provide exact commands.
- Add DataTables integration and example API response.
- Register middleware and update `User` model automatically.

