# Training Register (Proforma-A)

A digital **Training Register (Proforma-A)** web application for managing employee particulars and training records across five categories (**Basic**, **In-Service**, **IMG**, **NCDC/NFSC**, and **Other Trainings**), complete with A4 landscape print formatting and role-based access control.

## Tech Stack
- **Backend:** Laravel 12, PHP 8.2+
- **Frontend:** Blade templates, Bootstrap 5, Bootstrap Icons, Sass (bundled locally via Vite — no CDN required)
- **Database:** MySQL 8 (InnoDB)
- **Authentication & Authorization:** Laravel Breeze (Blade stack, restyled to Bootstrap 5) + `EmployeePolicy`

---

## Requirements
- PHP `>= 8.2` (with `pdo_mysql`, `mbstring`, `openssl`, `fileinfo`, `xml`, `ctype`, `json`)
- Composer `>= 2.x`
- Node.js `>= 18` and npm
- MySQL `8.0+` (InnoDB storage engine)

---

## Local Setup

1. **Install PHP and JS dependencies**
   ```bash
   composer install
   npm install
   ```

2. **Create environment file and application key**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

3. **Create the MySQL database**
   ```sql
   CREATE DATABASE training_register CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   ```

4. **Configure `.env`**
   ```dotenv
   APP_NAME="Training Register"
   APP_ENV=local
   APP_DEBUG=true
   APP_URL=http://127.0.0.1:8000
   APP_TIMEZONE=Asia/Kolkata

   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=training_register
   DB_USERNAME=root
   DB_PASSWORD=
   ```

5. **Run migrations & seed sample data**
   ```bash
   php artisan migrate --seed
   ```

6. **Build frontend assets & start dev server**
   ```bash
   npm run build
   php artisan serve
   ```
   For live asset hot-reloading during development, run `npm run dev` in a separate terminal.

---

## Seeding & Role Accounts (Development Only)

`php artisan migrate:fresh --seed` creates 10 sample employees (2–6 trainings each across all 5 categories) and three role accounts (password: `password`):

| Role | Email | Permissions |
|---|---|---|
| `admin` | `admin@example.com` | View, search, create, edit, delete |
| `editor` | `editor@example.com` | View, search, create, edit |
| `viewer` | `viewer@example.com` | View, search, print Proforma-A |

> **Important:** Change or remove these seeded user credentials before deploying to any shared or production environment.

---

## Testing & Code Style

```bash
# Run full feature & unit test suite (uses SQLite in-memory via phpunit.xml)
php artisan test

# Check PSR-12 formatting with Laravel Pint
./vendor/bin/pint --test app config database routes tests
```

---

## Production Deployment

1. **Environment configuration (`.env`)**
   ```dotenv
   APP_ENV=production
   APP_DEBUG=false
   APP_URL=https://your-domain.example
   APP_TIMEZONE=Asia/Kolkata
   ```
   Ensure strong database credentials and `SESSION_SECURE_COOKIE=true` when serving over HTTPS.

2. **Install dependencies & build production assets**
   ```bash
   composer install --no-dev --optimize-autoloader
   npm ci
   npm run build
   ```

3. **Migrate database & optimize caches**
   ```bash
   php artisan migrate --force
   php artisan optimize
   ```
   (Run `php artisan optimize:clear` whenever `.env` or config files change.)

4. **Directory permissions**
   Ensure the web server / PHP-FPM user owns or has write access to `storage/` and `bootstrap/cache/`:
   ```bash
   chmod -R 775 storage bootstrap/cache
   ```

5. **Database backups & HTTPS**
   - Serve strictly over **HTTPS** behind Nginx/Apache.
   - Schedule daily automated `mysqldump` backups (with retention and periodic restore tests):
     ```bash
     mysqldump --single-transaction -u backup_user -p training_register | gzip > training_register_$(date +%F).sql.gz
     ```
