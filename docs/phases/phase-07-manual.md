# Phase 7 Manual — Authentication and Roles

## What this phase does
Secures the register behind login (using Laravel Breeze Blade stack, restyled to Bootstrap 5 so Tailwind isn't mixed in), adds a `role` column (`admin`, `editor`, `viewer`) to `users`, enforces permissions via `EmployeePolicy`, and hides unauthorized UI buttons.

## What you will have at the end
- Guests visiting `/employees` are redirected to `/login`.
- Three roles enforced both on the server (HTTP `403`) and in Blade (`@can`):
  - `viewer`: view directory & Proforma-A, print.
  - `editor`: view, create, and edit employees.
  - `admin`: full access including delete.
- Seeded dev accounts (`admin@example.com`, `editor@example.com`, `viewer@example.com`, password `password`).

## What was built in this repo
| File | Purpose |
|---|---|
| `database/migrations/2026_12_15_171046_add_role_to_users_table.php` | Adds `role` enum (`admin`, `editor`, `viewer`, default `viewer`) |
| `app/Models/User.php` & `UserFactory.php` | Role constants, `isAdmin()`, `canEditRecords()`, factory role states |
| `database/seeders/UserSeeder.php` | Seeds one user per role |
| `app/Policies/EmployeePolicy.php` | Authorization rules for `viewAny`, `view`, `create`, `update`, `delete` |
| `app/Http/Controllers/Controller.php` & `EmployeeTrainingController.php` | `AuthorizesRequests` + `$this->authorize()` in all 7 actions |
| `app/Http/Requests/{Store,Update}EmployeeRequest.php` | `authorize()` checks policy before validation |
| `routes/web.php` | Wraps `employees` and `profile` in `auth` middleware |
| `resources/views/layouts/{app,guest}.blade.php`, `auth/*`, `profile/*` | Bootstrap 5 auth & profile UI + user role dropdown |
| `resources/views/employees/{index,show}.blade.php` | `@can` gates around Create, Edit, and Delete buttons |

## Steps (How to do it manually)
1. **Install Breeze**:
   ```bash
   composer require laravel/breeze --dev
   php artisan breeze:install blade --no-interaction
   ```
2. **Restore Bootstrap 5 Vite setup** (`vite.config.js` & `resources/js/app.js`), remove `tailwind.config.js` & `postcss.config.js`, and restyle `guest.blade.php`, `auth/*.blade.php`, and `profile/*.blade.php` with Bootstrap 5 classes.
3. **Add `role` to `users`**:
   - Create migration `php artisan make:migration add_role_to_users_table --table=users`.
   - Add `'role'` to `User::$fillable`, plus `isAdmin()` and `canEditRecords()`.
   - Create `UserSeeder` and call it in `DatabaseSeeder`.
4. **Create `app/Policies/EmployeePolicy.php`** (`php artisan make:policy EmployeePolicy --model=Employee`) and enforce `$this->authorize(...)` in `EmployeeTrainingController` (adding `use AuthorizesRequests;` to `Controller.php`).
5. **Protect routes** in `routes/web.php` using `Route::middleware('auth')->group(...)` and redirect `/dashboard` to `employees.index`.
6. **Run migrations, seed, and build**:
   ```bash
   npm run build
   php artisan migrate:fresh --seed
   ```

## How to check
- Visit `/employees` logged out -> redirects to `/login`.
- Log in as `viewer@example.com`: `/employees/create` returns `403`, Edit/Delete buttons are hidden.
- Log in as `editor@example.com`: can create & edit, `DELETE /employees/1` returns `403`.
- Log in as `admin@example.com`: can create, edit, and delete.

## Common errors
- **Breeze overwrote `app.blade.php` or `routes/web.php`:** Always re-apply your Bootstrap layout and `employees` resource routes after running `breeze:install`.
- **`Call to undefined method authorize()`:** Laravel 11/12's base `Controller` is empty by default; add `use AuthorizesRequests;` in `app/Http/Controllers/Controller.php`.

## Rewrite Prompt (if changing Phase 7)
> "Update authentication or role permissions in `EmployeePolicy.php`, `User.php`, or `UserSeeder.php` to `<your change>`. Update `@can` directives in views and authorization assertions in `EmployeeTrainingTest.php`, then run `php artisan test`."
