# Phase 0 Manual — Environment and Scaffolding

## What this phase does
Sets up a fresh Laravel 12 project connected to a MySQL 8 database (`training_register`), configures the local timezone (`Asia/Kolkata`), installs Bootstrap 5 and Bootstrap Icons locally via npm + Vite (so the app works offline without a CDN), and creates the initial Git commit and tracking docs.

## What you will have at the end
- A working Laravel app in `c:\wamp64\www\demo\Trainee-Register`.
- MySQL database `training_register` using InnoDB and `utf8mb4_unicode_ci`.
- Locally compiled Bootstrap 5 + Bootstrap Icons CSS/JS bundle in `public/build/`.
- `docs/SPEC.md`, `PROGRESS.md`, and an initial Git commit.

## What was built in this repo
| File | Purpose |
|---|---|
| `.env` | App name, `APP_TIMEZONE=Asia/Kolkata`, MySQL connection settings |
| `config/app.php` | Reads `env('APP_TIMEZONE', 'UTC')` for application timezone |
| `config/database.php` | Sets `'engine' => 'InnoDB'` for MySQL/MariaDB |
| `package.json` | Installs `bootstrap`, `@popperjs/core`, `bootstrap-icons`, `sass` |
| `resources/sass/app.scss` | Imports Bootstrap SCSS and Bootstrap Icons CSS |
| `resources/js/app.js` | Imports Bootstrap JS |
| `vite.config.js` | Compiles `resources/sass/app.scss` and `resources/js/app.js` |
| `resources/views/welcome.blade.php` | Uses `resources/sass/app.scss` in `@vite` |
| `docs/SPEC.md` & `PROGRESS.md` | Specification and phase tracker |

## Steps (How to do it manually)
1. **Create the Laravel project** in an empty folder:
   ```bash
   composer create-project laravel/laravel . --no-interaction
   ```
2. **Create the MySQL database** (using WAMP MySQL or phpMyAdmin):
   ```sql
   CREATE DATABASE IF NOT EXISTS training_register
     CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   ```
3. **Configure `.env`** for MySQL and IST timezone:
   ```dotenv
   APP_NAME="Training Register"
   APP_TIMEZONE=Asia/Kolkata
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=training_register
   DB_USERNAME=root
   DB_PASSWORD=
   ```
4. **Update `config/app.php` and `config/database.php`**:
   - In `config/app.php`, change `'timezone' => 'UTC'` to `'timezone' => env('APP_TIMEZONE', 'UTC')`.
   - In `config/database.php` under `'mysql'`, change `'engine' => null` to `'engine' => 'InnoDB'` (important on WAMP where default engine may be MyISAM).
5. **Install Bootstrap 5 & Sass via npm**:
   ```bash
   npm install bootstrap @popperjs/core bootstrap-icons sass --save-dev
   ```
6. **Wire Vite**:
   - Create `resources/sass/app.scss` importing `bootstrap/scss/bootstrap` and `bootstrap-icons/font/bootstrap-icons.css`.
   - Import `bootstrap` in `resources/js/app.js`.
   - Update `vite.config.js` `input` to `['resources/sass/app.scss', 'resources/js/app.js']`.
7. **Run initial build, migrate, and commit**:
   ```bash
   npm run build
   php artisan migrate:fresh
   git init && git add -A && git commit -m "Phase 0: Environment and scaffolding"
   ```

## How to check
- `npm run build` completes with no errors and creates `public/build/manifest.json`.
- `php artisan migrate:status` connects to MySQL and lists the default migrations as `Ran`.
- `php artisan serve` opens `http://127.0.0.1:8000` with HTTP 200.

## Common errors
- **Error `1071 Specified key was too long; max key length is 1000 bytes`:** MySQL defaulted to `MyISAM`. Fix by setting `'engine' => 'InnoDB'` in `config/database.php`.
- **Vite manifest not found:** Run `npm run build` (or keep `npm run dev` running).

## Rewrite Prompt (if changing Phase 0)
> "Update the project environment/Vite configuration in `.env`, `config/app.php`, `config/database.php`, or `vite.config.js` to `<your change>`. Rebuild with `npm run build` and verify `php artisan about`."
