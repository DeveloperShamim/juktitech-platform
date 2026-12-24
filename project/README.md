# Jukti Tech company website

Laravel 13 company website and admin dashboard for Jukti Tech. This project is fully independent from the e-commerce demo project and must never share its database or configuration.

## Requirements

PHP 8.3+, Composer, Node 20+, MySQL 8 / MariaDB 10.6+ (from Phase 3).

## Run locally

```
composer install
copy .env.example .env      (Windows)   |   cp .env.example .env
php artisan key:generate
npm install
npm run build               (or: npm run dev)
```

### Database and first admin

1. Start MySQL (for example with the free DBngin app) and create an empty database named `juktitech`
   with the `utf8mb4_unicode_ci` collation.
2. Check the `DB_*` lines in `.env` (DBngin's default is user `root` with an empty password).
3. Run the one-time setup. It creates the tables and roles, then asks for your name, email and password:

```
php artisan jukti:install
```

Add more admins later with `php artisan jukti:create-admin`. There is no public sign-up page.

Open http://127.0.0.1:8000 (or your Herd site). The admin panel is at `/admin`.

## Tests

```
php artisan test
```

## Project notes

- Design tokens: `resources/css/app.css`
- File record per phase: `docs/CHANGELOG-FILES.md`
