# Phase 2 Manual — Layout and Shared UI

## What this phase does
Builds the shared Bootstrap 5 page shell (`layouts/app.blade.php`), sets up screen & A4 landscape print styles (`resources/sass/_register.scss`), registers the `employees` resource routes, and creates the `EmployeeTrainingController` skeleton.

## What you will have at the end
- Shared navbar (`All Records`, `New Employee Entry`), flash alerts (`success`, `error`), validation error list, and `@stack('scripts')`.
- Print stylesheet for A4 landscape (`8mm` margin), `.no-print`, `.register-table`, `.form-table`, and `.page-break`.
- `GET /` redirecting to `employees.index` and all 7 `Route::resource('employees', ...)` routes.

## What was built in this repo
| File | Purpose |
|---|---|
| `resources/views/layouts/app.blade.php` | Main Bootstrap 5 layout shell |
| `resources/sass/_register.scss` | Register table, form table, and `@media print` A4 landscape rules |
| `resources/sass/app.scss` | Imports `_register.scss` |
| `routes/web.php` | Redirects `/` and registers `employees` resource routes |
| `app/Http/Controllers/EmployeeTrainingController.php` | Resource controller methods |
| `resources/views/employees/*.blade.php` | Initial views for `index`, `create`, `show`, `edit` |

## Steps (How to do it manually)
1. **Create `resources/sass/_register.scss`** with `.register-table`, `.form-table`, `.page-break`, and `@media print { @page { size: A4 landscape; margin: 8mm; } ... }` hiding `.no-print`.
2. **Import `_register.scss`** at the bottom of `resources/sass/app.scss`:
   ```scss
   @import 'register';
   ```
3. **Create `resources/views/layouts/app.blade.php`** loading `@vite(['resources/sass/app.scss', 'resources/js/app.js'])`, the Bootstrap navbar, `session('success')` / `session('error')` / `$errors->any()` blocks, `@yield('content')`, and `@stack('scripts')`.
4. **Create `app/Http/Controllers/EmployeeTrainingController.php`** (`php artisan make:controller EmployeeTrainingController --resource --model=Employee`) and wire `routes/web.php`:
   ```php
   Route::get('/', fn () => redirect()->route('employees.index'));
   Route::resource('employees', EmployeeTrainingController::class);
   ```
5. **Compile assets**:
   ```bash
   npm run build
   ```

## How to check
- Run `php artisan route:list --path=employees` and confirm all 7 resource routes appear.
- Visit `http://127.0.0.1:8000` and verify it redirects to `/employees` with the Bootstrap navbar.

## Common errors
- **Styles not updating:** Remember to run `npm run build` (or keep `npm run dev` running) after editing `.scss` files.
- **Route `[employees.index] not defined`:** Check `routes/web.php` uses `Route::resource('employees', EmployeeTrainingController::class);`.

## Rewrite Prompt (if changing Phase 2)
> "Update the shared layout in `resources/views/layouts/app.blade.php` or shared print/table styles in `resources/sass/_register.scss` to `<your change>`. Rebuild with `npm run build` and verify pages render cleanly."
