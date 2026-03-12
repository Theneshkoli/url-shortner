# Short-Me (URL Shortener)

A small Laravel application that provides company-scoped URL shortening with role-based access (SuperAdmin, Admin, Member). Built using Laravel 12, Breeze UIs and Tailwind CSS.

## Key Features
- Short URL creation and resolution (`/short-urls`, `/r/{code}`)
- Company management (SuperAdmin invites/creates companies)
- Team management inside companies (Admins can create Members/Admins)
- Role/Grant system (roles, grants, and `grant_roles` pivot). Grant `generate_url` controls URL creation.
- Public and private short URLs, visit counting, safe external redirects.

## Technology
- PHP 8.2+
- Laravel 12
- Tailwind CSS (via Vite)
- Laravel Breeze (auth scaffolding)

Primary Composer dependencies (see `composer.json`):

- `laravel/framework` — the application framework
- `laravel/breeze` — auth scaffolding and simple UI
- `laravel/tinker` — REPL

Dev dependencies (selected):

- `fakerphp/faker` — test data
- `phpunit/phpunit` — tests
- `nunomaduro/collision` — nicer test errors

## What this project does

This project implements a multi-tenant-ish shortener where "companies" group short URLs and users. Roles determine what users can do:

- SuperAdmin: can manage companies and view all data
- Admin: manages a company's team and resources (scoped to their `company_id`)
- Member: limited access within the company

Short URLs can be public or private. Private URLs require authentication to resolve.

## Project structure (high-level)
- `app/Models` — `User`, `Company`, `ShortUrl` models
- `app/Http/Controllers` — controllers for ShortUrls, Companies and Company Users
- `app/Policies` — authorization policies (ShortUrlPolicy)
- `database/migrations` — schema for roles, grants, companies, short_urls
- `database/seeders` — `RolesAndGrantsSeeder` to populate roles/grants
- `resources/views` — Blade templates (Tailwind)

## Local setup

1. Install dependencies:

```bash
composer install
npm install
```

2. Copy env and generate key:

```bash
cp .env.example .env
php artisan key:generate
```

3. Configure your database in `.env` (MySQL or SQLite). For quick local tests, SQLite can be used:

```bash
touch database/database.sqlite
# then set DB_CONNECTION=sqlite in .env
```

4. Run migrations and seed roles/grants:

```bash
php artisan migrate
php artisan db:seed --class=Database\\Seeders\\RolesAndGrantsSeeder
```

5. Run the dev server:

```bash
php artisan serve
npm run dev
```

## Tests

Run the full test suite with:

```bash
php artisan test
```

Notes:
- The test harness seeds roles/grants automatically where required.
- Tests use the in-repo factories in `database/factories`.

## Useful routes

- `GET /` — welcome
- `GET /dashboard` — protected dashboard
- `GET|POST /short-urls` — list/create short URLs (protected)
- `GET /r/{code}` — public resolver (throttled), private URLs require auth
- `GET|POST /companies` — company management (SuperAdmin)
- `GET /profile` — user profile

## Notes & Maintenance

- Views use Tailwind classes; update `resources/css/app.css` and re-run Vite build for styling changes.
- Controller `ShortUrlController` returns JSON for API tests and Blade for standard requests. Relations are eager-loaded for company/creator display.
- If you change role/grant mapping, re-run `RolesAndGrantsSeeder` to apply changes.

If you'd like, I can add a QuickStart script, Docker Compose setup, or GitHub Actions for CI running `php artisan test`.


## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
