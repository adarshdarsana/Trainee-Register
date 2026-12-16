# Developer Manual — Training Register (Proforma-A)

This manual explains **what was built in every phase** and **how to do each phase by hand** without an AI assistant. Use it to understand the codebase, verify changes, or modify any part safely.

---

## 1. Laravel in One Minute (Quick Glossary)

| Concept | Where it lives | What it does |
|---|---|---|
| **Route** | `routes/web.php`, `routes/auth.php` | Maps a URL (like `/employees/1`) to a controller method. |
| **Controller** | `app/Http/Controllers/EmployeeTrainingController.php` | Handles the HTTP request, talks to models/DB, returns a view or redirect. |
| **FormRequest** | `app/Http/Requests/StoreEmployeeRequest.php` | Validates form inputs and checks user permission before the controller runs. |
| **Policy** | `app/Policies/EmployeePolicy.php` | Decides who (`admin`, `editor`, `viewer`) can view, create, edit, or delete. |
| **Model** | `app/Models/Employee.php`, `EmployeeTraining.php` | One PHP class per database table (Eloquent ORM). |
| **Migration** | `database/migrations/*.php` | Version-controlled PHP scripts that create or alter MySQL tables/indexes. |
| **Config** | `config/training_categories.php` | Single source of truth defining all 5 training tables, columns, and dropdown options. |
| **Blade View** | `resources/views/**/*.blade.php` | HTML templates using `{{ $var }}` (escaped) and `@if` / `@foreach` / `@can`. |
| **Vite Assets** | `resources/sass/`, `resources/js/`, `vite.config.js` | Bundles Bootstrap 5, Sass, and row JS locally into `public/build/`. |
| **Artisan** | `php artisan ...` | Laravel CLI for running migrations, seeding, tests, and inspecting routes. |

---

## 2. Master Summary Table: What Was Done in Each Phase

| Phase | Goal | Key Files Created / Edited | Primary Verification | Manual Guide |
|---|---|---|---|---|
| **0** | Environment & Laravel + Vite + MySQL setup | `.env`, `config/app.php`, `config/database.php`, `vite.config.js`, `resources/sass/app.scss`, `resources/js/app.js`, `docs/SPEC.md`, `PROGRESS.md` | `npm run build`, `php artisan migrate:fresh`, `php artisan serve` | [phase-00-manual.md](file:///c:/wamp64/www/demo/Trainee-Register/docs/phases/phase-00-manual.md) |
| **1** | Database schema, models, factories, seeder | `create_employees_table.php`, `create_employee_trainings_table.php`, `Employee.php`, `EmployeeTraining.php`, `EmployeeFactory.php`, `EmployeeTrainingFactory.php`, `DatabaseSeeder.php` | `php artisan migrate:fresh --seed`, `php artisan tinker` | [phase-01-manual.md](file:///c:/wamp64/www/demo/Trainee-Register/docs/phases/phase-01-manual.md) |
| **2** | Shared layout, print CSS, routes, controller skeleton | `layouts/app.blade.php`, `resources/sass/_register.scss`, `routes/web.php`, `EmployeeTrainingController.php`, placeholder views | `npm run build`, `php artisan route:list` | [phase-02-manual.md](file:///c:/wamp64/www/demo/Trainee-Register/docs/phases/phase-02-manual.md) |
| **3** | Employee directory, search, pagination | `EmployeeTrainingController.php` (`index`), `resources/views/employees/index.blade.php` | HTTP test on `/employees?search=...` | [phase-03-manual.md](file:///c:/wamp64/www/demo/Trainee-Register/docs/phases/phase-03-manual.md) |
| **4** | Create/Edit form (4a Particulars, 4b Config + Basic/In-Service, 4c IMG/NCDC/Other + JS) | `config/training_categories.php`, `_form.blade.php`, `_training_section.blade.php`, `create.blade.php`, `edit.blade.php`, `resources/js/training-form.js` | `npm run build` + browser/HTTP check on `/employees/create` & `edit` | [phase-04-manual.md](file:///c:/wamp64/www/demo/Trainee-Register/docs/phases/phase-04-manual.md) |
| **5** | Validation, transactions, syncTrainings, destroy | `StoreEmployeeRequest.php`, `UpdateEmployeeRequest.php`, `EmployeeTrainingController.php` (`store`, `update`, `destroy`, `syncTrainings`) | End-to-end CRUD & validation error checks | [phase-05-manual.md](file:///c:/wamp64/www/demo/Trainee-Register/docs/phases/phase-05-manual.md) |
| **6** | Proforma-A printable view & A4 landscape CSS | `resources/views/employees/show.blade.php`, `_training_show_table.blade.php`, `resources/sass/_register.scss` | `npm run build`, `/employees/{id}` + Print Preview | [phase-06-manual.md](file:///c:/wamp64/www/demo/Trainee-Register/docs/phases/phase-06-manual.md) |
| **7** | Authentication (Breeze Bootstrap) & role permissions | `add_role_to_users_table.php`, `User.php`, `UserSeeder.php`, `EmployeePolicy.php`, `Controller.php`, `routes/web.php`, `auth/*.blade.php`, `profile/*.blade.php` | Login & 403/200 checks for guest, viewer, editor, admin | [phase-07-manual.md](file:///c:/wamp64/www/demo/Trainee-Register/docs/phases/phase-07-manual.md) |
| **8** | Automated feature & unit tests | `tests/Feature/EmployeeTrainingTest.php`, `tests/Feature/ExampleTest.php` | `php artisan test` (37 passed, 139 assertions) | [phase-08-manual.md](file:///c:/wamp64/www/demo/Trainee-Register/docs/phases/phase-08-manual.md) |
| **9** | Index optimization, directory filters, style pass, README | `add_executive_status_index_to_employees_table.php`, `EmployeeTrainingController.php`, `index.blade.php`, `README.md` | `pint --test`, `php artisan about`, `php artisan test` | [phase-09-manual.md](file:///c:/wamp64/www/demo/Trainee-Register/docs/phases/phase-09-manual.md) |

---

## 3. All Phase Manuals

- [Phase 0 Manual — Environment and Scaffolding](file:///c:/wamp64/www/demo/Trainee-Register/docs/phases/phase-00-manual.md)
- [Phase 1 Manual — Database Layer](file:///c:/wamp64/www/demo/Trainee-Register/docs/phases/phase-01-manual.md)
- [Phase 2 Manual — Layout and Shared UI](file:///c:/wamp64/www/demo/Trainee-Register/docs/phases/phase-02-manual.md)
- [Phase 3 Manual — Employee Directory](file:///c:/wamp64/www/demo/Trainee-Register/docs/phases/phase-03-manual.md)
- [Phase 4 Manual — Create and Edit Form (4a, 4b, 4c)](file:///c:/wamp64/www/demo/Trainee-Register/docs/phases/phase-04-manual.md)
- [Phase 5 Manual — Controller Logic and Validation](file:///c:/wamp64/www/demo/Trainee-Register/docs/phases/phase-05-manual.md)
- [Phase 6 Manual — Proforma-A View and Printing](file:///c:/wamp64/www/demo/Trainee-Register/docs/phases/phase-06-manual.md)
- [Phase 7 Manual — Authentication and Roles](file:///c:/wamp64/www/demo/Trainee-Register/docs/phases/phase-07-manual.md)
- [Phase 8 Manual — Automated Tests](file:///c:/wamp64/www/demo/Trainee-Register/docs/phases/phase-08-manual.md)
- [Phase 9 Manual — Hardening and Deployment](file:///c:/wamp64/www/demo/Trainee-Register/docs/phases/phase-09-manual.md)
