# Phase 8 Manual — Automated Tests

## What this phase does
Adds a comprehensive PHPUnit feature test suite (`tests/Feature/EmployeeTrainingTest.php`) covering every core requirement, validation rule, cascade delete, print page rendering, and role authorization, alongside Laravel Breeze's auth and profile tests.

## What you will have at the end
- 37 automated tests (139 assertions) running against fast in-memory SQLite (`phpunit.xml`).
- Regression protection before making any future edits.

## What was built in this repo
| File | Purpose |
|---|---|
| `tests/Feature/EmployeeTrainingTest.php` | Feature tests for directory, search/filters, CRUD, validation, cascade delete, Proforma-A show, and RBAC |
| `tests/Feature/ExampleTest.php` | Verifies `GET /` redirects to `employees.index` |

## Steps (How to do it manually)
1. **Check `phpunit.xml`** to confirm testing uses SQLite `:memory:` (`DB_CONNECTION=sqlite`, `DB_DATABASE=:memory:`) so tests never wipe your local MySQL database.
2. **Update `tests/Feature/ExampleTest.php`** to assert `$this->get('/')->assertRedirect(route('employees.index'))`.
3. **Create `tests/Feature/EmployeeTrainingTest.php`** (`php artisan make:test EmployeeTrainingTest`) using `RefreshDatabase` and test:
   - Guest redirects on all 7 employee routes.
   - Index search (`name`, `pen`, `station_office`, `district`), filters (`district`, `region`, `executive_status`), and pagination `withQueryString()`.
   - `store` across all 5 categories + ignoring blank `course_name` rows.
   - `update` replacing trainings + allowing own `pen`.
   - Validation errors: duplicate `pen`, `date_of_retirement <= date_of_birth`, invalid category options, `result` on `basic`, unknown category keys.
   - `destroy` cascade delete.
   - `show` Proforma-A output and `"Nil"` for empty categories.
   - Role permissions for `viewer`, `editor`, and `admin`.
4. **Run the suite**:
   ```bash
   php artisan test
   ```

## How to check
- `php artisan test` outputs `37 passed` with `0` failures.

## Common errors
- **`ExampleTest` returns 302 instead of 200:** `/` redirects to `employees.index`; update `ExampleTest` to assert `assertRedirect(route('employees.index'))`.
- **Tests fail with Vite manifest missing:** Run `npm run build` first so `public/build/manifest.json` exists when Blade views render `@vite(...)`.

## Rewrite Prompt (if changing Phase 8)
> "Add or update automated feature tests in `tests/Feature/EmployeeTrainingTest.php` to cover `<new behavior or bugfix>`, and run `php artisan test`."
