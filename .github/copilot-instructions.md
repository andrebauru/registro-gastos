# Copilot Instructions

## Project Overview

**Registro de Gastos** is a personal finance management system with a PHP web app backend and a Flutter mobile frontend. It tracks three financial entities: Gastos (expenses), Contas a Pagar (accounts payable), and Contas a Receber (accounts receivable).

## Running the App

```bash
# Install PHP dependencies
composer install

# Initialize database JSON files (localhost only, safe to re-run)
php setup.php

# Start development server
php -S 0.0.0.0:8000

# Flutter mobile app
cd flutter_app
flutter pub get
flutter run
flutter build apk   # Android
flutter build ios   # iOS
```

No automated tests or linters are configured.

## Architecture

### PHP Backend (Web)

Layered architecture using PSR-4 autoloading (`App\` namespace maps to `src/`):

```
api.php → Services/ → Repositories/ → JsonDatabase → database/*.json
```

- **`api.php`** — Single REST API entry point. Routes by `?resource=` query param (e.g., `contas-pagar`, `contas-receber`, `gastos`, `dashboard`, `settings`). Uses HTTP verbs + `?action=` for special operations (e.g., `prorrogar`, `summary`, `upload`).
- **`src/Services/`** — Business logic. Each entity has a service that validates input against `ALLOWED_FIELDS` whitelists and delegates to repositories.
- **`src/Repositories/`** — All extend `BaseRepository`, which handles CRUD and filtering by `status`, `mes`, `ano`, `busca` params.
- **`src/JsonDatabase.php`** — File-based persistence. Uses `flock()` for concurrent-write safety. Structure per file: `{records: [], next_id: N}`.
- **`src/Response.php`** — `Response::json()` / `Response::error()` always return `never` (call `exit`). Every API response is `{success: bool, data|error: mixed}`.

The database (in `database/`) is plain JSON files — there is no SQL database in production.

### Authentication

- Web: PHP session (`$_SESSION['authenticated']`). Password stored as a **bcrypt hash** in `config.php` under `auth.password` (set by `setup.php`). `login.php` uses `password_verify()` for comparison.
- Mobile (Flutter): Local password stored in SQLite via `sqflite`.

### Flutter App

Local-first, no live connection to the PHP backend. All data is stored in a local SQLite database (`LocalDatabase.dart`) and `SharedPreferences`. State is managed with the **Provider** pattern (one provider per entity + Auth + Settings).

## Key Conventions

### PHP

- Strict types everywhere: `declare(strict_types=1);` at the top of every PHP file.
- JSON field names are `snake_case` (e.g., `data_vencimento`, `valor_pago`).
- API URL params are `kebab-case` (e.g., `contas-pagar`).
- Exceptions bubble up to `api.php`: `InvalidArgumentException` → HTTP 422, `RuntimeException` → HTTP 500 (or a custom code passed as second arg).
- Services define `ALLOWED_FIELDS` arrays and filter `$_POST`/`$_GET` through them before saving.

### Internationalization

Translation files live in `lang/{pt,en,es,ja}.php`, each returning an associative array. The active language is stored in `database/settings.json` and loaded at the top of every page view:

```php
$lang = $_settings['lang'] ?? 'pt';
$t = require __DIR__ . '/lang/' . $lang . '.php';
```

Always add new UI strings to **all four** language files.

### Frontend JS (`assets/js/app.js`)

- The `Api` object wraps all `fetch` calls to `api.php`.
- Categories and their colors are defined as constants (`CATEGORIAS_PAGAR`, `CATEGORIAS_GASTOS`, `CATEGORY_COLORS`) — add new categories here, not inline.
- Currency/date formatting helpers are centralised in `app.js`; don't format inline in HTML.

### Flutter

- Follow the existing Provider pattern when adding new state.
- Local SQLite schema changes go in `LocalDatabase.dart`; add a migration version there.
- Use `fl_chart` for any new charts (already a dependency).
