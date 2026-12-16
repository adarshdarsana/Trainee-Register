# Phase 9 Manual — Hardening and Deployment

## What this phase does
Finalizes the application for production use: reviews queries for N+1 issues, adds an index and dropdown filters (`district`, `region`, `executive_status`) to the directory, runs a PSR-12 style pass with Laravel Pint, verifies application diagnostics (`about` and `route:list`), and documents deployment in `README.md`.

## What you will have at the end
- Indexed `executive_status` column and multi-filter directory (`search`, `district`, `region`, `executive_status`).
- PSR-12 clean codebase (`pint --test` passing).
- Complete `README.md` covering setup, seeding, testing, optimization, permissions, HTTPS, and MySQL backups.

## What was built in this repo
| File | Purpose |
|---|---|
| `database/migrations/2026_12_16_105605_add_executive_status_index_to_employees_table.php` | Adds index on `employees.executive_status` |
| `app/Http/Controllers/EmployeeTrainingController.php` | Adds `district`, `region`, and `executive_status` filters to `index()` |
| `resources/views/employees/index.blade.php` | Adds District, Region, and Status filter dropdowns |
| `tests/Feature/EmployeeTrainingTest.php` | Adds `test_index_filters_by_district_region_and_executive_status` |
| `README.md` | Setup, env vars, seeding, testing, and production deployment guide |

## Steps (How to do it manually)
1. **Add missing index**:
   ```bash
   php artisan make:migration add_executive_status_index_to_employees_table --table=employees
   ```
   Add `$table->index('executive_status');` and run `php artisan migrate`.
2. **Add directory filters** in `EmployeeTrainingController::index()` and `<select>` dropdowns in `resources/views/employees/index.blade.php`, keeping `withQueryString()`.
3. **Audit queries**: Confirm `index()` uses `withCount('trainings')` and `show()`/`edit()` use single-query `$employee->load('trainings')` + `groupBy('category')`.
4. **Run code style & diagnostics**:
   ```bash
   ./vendor/bin/pint app config database routes tests
   ./vendor/bin/pint --test app config database routes tests
   php artisan about
   php artisan route:list
   php artisan test
   ```
5. **Write `README.md`** with local setup and production steps (`APP_ENV=production`, `APP_DEBUG=false`, `php artisan optimize`, `npm run build`, folder permissions, HTTPS, and `mysqldump` backups).

## How to check
- `./vendor/bin/pint --test app config database routes tests` exits with `passed`.
- `php artisan test` passes all tests (`37 passed`).
- Filtering on `/employees` by District, Region, and Executive Status narrows results and keeps filter selections on reload.

## Common errors
- **Cached config hides `.env` changes in production:** Run `php artisan optimize:clear` after editing `.env`, then `php artisan optimize`.
- **Storage permission errors on Linux servers:** Ensure `storage/` and `bootstrap/cache/` are writable by the web server user (`chmod -R 775 storage bootstrap/cache`).

## Rewrite Prompt (if changing Phase 9)
> "Add `<PDF export / Excel export / audit log / signature image upload / new directory filter>` in Phase 9. Keep `EmployeePolicy` authorization enforced, add feature tests in `EmployeeTrainingTest.php`, run `./vendor/bin/pint --test` and `php artisan test`, and update `README.md`."
