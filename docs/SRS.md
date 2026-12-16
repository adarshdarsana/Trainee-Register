# Software Requirements Specification (SRS) — Training Register (Proforma-A)

- **System Name:** Training Register (Proforma-A)
- **Version:** 1.0 (Phases 0–9 Implemented)
- **Stack:** Laravel 12, PHP 8.2+, Blade, Bootstrap 5, Bootstrap Icons, Sass, Vite, MySQL 8 (InnoDB)
- **Timezone:** `Asia/Kolkata`

---

## 1. Purpose & Scope
This application digitizes the paper **Training Register (Proforma-A)** used for Fire & Rescue Services personnel. It replaces manual registers with a searchable, role-protected web application that allows authorized staff to:
1. Maintain employee particulars (Items 1–14 + remarks),
2. Record training history across five distinct training categories (`basic`, `in_service`, `img`, `ncdc_nfsc`, `other`),
3. View and print an official **A4 landscape Proforma-A** sheet matching the paper register.

---

## 2. User Roles & Permissions (`FR-6`)

| Role | View Directory & Proforma | Print Proforma-A | Create Employee | Edit Employee & Trainings | Delete Employee |
|---|:---:|:---:|:---:|:---:|:---:|
| **Guest** (unauthenticated) | Redirected to `/login` | No | No | No | No |
| **Viewer** (`viewer`) | Yes | Yes | No (`403`) | No (`403`) | No (`403`) |
| **Editor** (`editor`) | Yes | Yes | Yes | Yes | No (`403`) |
| **Admin** (`admin`) | Yes | Yes | Yes | Yes | Yes |

Enforced in:
- Route middleware: `auth` in [routes/web.php](file:///c:/wamp64/www/demo/Trainee-Register/routes/web.php)
- Policy: [EmployeePolicy.php](file:///c:/wamp64/www/demo/Trainee-Register/app/Policies/EmployeePolicy.php)
- Controller: `$this->authorize(...)` in [EmployeeTrainingController.php](file:///c:/wamp64/www/demo/Trainee-Register/app/Http/Controllers/EmployeeTrainingController.php)
- FormRequests: `authorize()` in [StoreEmployeeRequest.php](file:///c:/wamp64/www/demo/Trainee-Register/app/Http/Requests/StoreEmployeeRequest.php) & [UpdateEmployeeRequest.php](file:///c:/wamp64/www/demo/Trainee-Register/app/Http/Requests/UpdateEmployeeRequest.php)
- UI visibility: `@can` directives in [app.blade.php](file:///c:/wamp64/www/demo/Trainee-Register/resources/views/layouts/app.blade.php), [index.blade.php](file:///c:/wamp64/www/demo/Trainee-Register/resources/views/employees/index.blade.php), and [show.blade.php](file:///c:/wamp64/www/demo/Trainee-Register/resources/views/employees/show.blade.php)

---

## 3. Functional Requirements

### FR-1: Employee Directory, Search, Filters & Pagination
- **Route:** `GET /employees` (`employees.index`), with `/` and `/dashboard` redirecting here.
- **Listing:** Displays 15 records per page sorted newest first (`latest()`), showing cross-page serial number, PEN, Name & Designation (with Rank No.), Station/Office, District & Region, Executive Status badge, Trainings Count badge, and permitted action buttons.
- **Search (`search`):** Case-insensitive substring match across `name`, `pen`, `station_office`, and `district`.
- **Filters:** Exact-match dropdown filters for `district`, `region`, and `executive_status` (`Executive` / `Non-Executive`).
- **Pagination:** Bootstrap 5 pagination preserving all active query parameters (`withQueryString()`).

### FR-2: Employee Particulars (Section I & Section VII)
Each employee record contains 14 numbered particulars plus two remarks fields:

| Item | Field | DB Column | Type | Validation |
|---:|---|---|---|---|
| 1 | Name | `name` | `string` | Required, max 255 |
| 2 | PEN | `pen` | `string` (unique) | Required, max 255, unique (ignoring self on update) |
| 3 | Designation | `designation` | `string` | Required, max 255 |
| 4 | Rank Number (if any) | `rank_number` | `string` nullable | Nullable, max 255 |
| 5 | Present Station / Office | `station_office` | `string` | Required, max 255 |
| 6 | District | `district` | `string` | Required, max 255 |
| 7 | Region | `region` | `string` | Required, max 255 |
| 8 | Executive / Non-Executive | `executive_status` | `enum` | Required, `Executive` or `Non-Executive` |
| 9 | Date of Entry in Service | `date_of_entry` | `date` | Required, valid date |
| 10 | Date of Birth | `date_of_birth` | `date` | Required, valid date |
| 11 | Date of Retirement | `date_of_retirement` | `date` | Required, valid date, `after:date_of_birth` |
| 12 | Academic Qualification | `academic_qualification` | `string` | Required, max 255 |
| 13 | Technical Qualification | `technical_qualification` | `string` nullable | Nullable, max 255 |
| 14 | Home Address (with District) | `home_address` | `text` | Required |
| — | Particulars Remarks | `particulars_remarks` | `text` nullable | Nullable |
| VII | General Remarks | `general_remarks` | `text` nullable | Nullable |

### FR-3: Five Training Categories & Dynamic Entry Rows
All five categories are stored in `employee_trainings` (`cascadeOnDelete`) and driven by [config/training_categories.php](file:///c:/wamp64/www/demo/Trainee-Register/config/training_categories.php):

| Category Key | Display Title | Special Columns & Allowed Values |
|---|---|---|
| `basic` | Basic Courses | `order_details` (Appointment Order), `station` (Posted Station), `station_attachment`, `theory_attempts`, `practical_attempts`, `result_order_details`; **no `result`** (`prohibited` server-side) |
| `in_service` | IV. In-Service Courses | `order_details` (Deputation Order), `station` (Deputed From), `result` (`Passed` / `Failed`), `theory_attempts`, `practical_attempts`, `result_order_details` |
| `img` | V. IMG Courses | `stp_type` (`STP` / `Non STP`), `result` (`Completed` / `Discontinued`) |
| `ncdc_nfsc` | VI. NCDC / NFSC Courses | `conducted_by` select (`NCDC` / `NFSC`), `result` (`Completed` / `Discontinued`) |
| `other` | VII. Other Trainings | `conducted_by` free text, `result` (`Successfully completed` / `Discontinued`) |

Shared across all 5 categories: `course_name`, `batch_number`, `order_details`, `station`, `duration_text`, `duration_from`, `duration_to`, `training_centre`, `remarks`, `employee_signature`, `officer_signature`.

Form behavior ([training-form.js](file:///c:/wamp64/www/demo/Trainee-Register/resources/js/training-form.js)):
- Inputs use exact name format `trainings[<category>][<index>][<field>]`.
- **Add Row:** Clones the first row, clears values & validation errors, appends to `<tbody>`, re-indexes serial numbers and input names.
- **Remove Row:** Deletes the row and re-indexes; if only 1 row remains, clears its inputs instead of removing it.

### FR-4: Transactional Save, Update & Delete
- `store()` and `update()` execute inside `DB::transaction()`.
- Any training row with a blank/whitespace `course_name` is ignored (not persisted).
- `update()` deletes existing `employee_trainings` for the employee and recreates submitted non-blank rows.
- Unknown category keys in `trainings` are rejected by [StoreEmployeeRequest.php](file:///c:/wamp64/www/demo/Trainee-Register/app/Http/Requests/StoreEmployeeRequest.php).
- `destroy()` deletes the employee; DB foreign key cascade removes child `employee_trainings`.

### FR-5: Proforma-A View & Printing
- `GET /employees/{employee}` renders [show.blade.php](file:///c:/wamp64/www/demo/Trainee-Register/resources/views/employees/show.blade.php) using one eager-loaded `trainings` query grouped by category.
- Particulars table renders 14 rows, with `particulars_remarks` in a `rowspan="14"` column and `Educational Qualifications` spanning items 12–13 (`rowspan="2"`).
- Empty training categories display a centered `"Nil"` row.
- `@media print` ([_register.scss](file:///c:/wamp64/www/demo/Trainee-Register/resources/sass/_register.scss)): A4 landscape (`8mm` margin), hides `.no-print`, forces `.table-responsive { overflow: visible !important; }`, repeats table headers, sets crisp black borders, and inserts `.page-break` before `in_service` and `other`.

---

## 4. Non-Functional Requirements
- **Offline Capability:** Bootstrap 5, Popper, and Bootstrap Icons are compiled locally via Vite (`npm run build`), with zero external CDN dependencies.
- **Security:** CSRF tokens on all state-changing forms, Blade `{{ }}` output escaping, Eloquent ORM / parameterized queries, `FormRequest` validation, and `EmployeePolicy` authorization.
- **Performance:** Zero N+1 queries (`withCount('trainings')` on index; single `load('trainings')` + `groupBy('category')` on show/edit) and indexes on `pen` (unique), `name`, `district`, `region`, `executive_status`, and `(employee_id, category)`.
- **Code Style & Tests:** PSR-12 compliant via Laravel Pint; automated feature tests via `php artisan test`.

---

## 5. Change-Impact Matrix & Prompt Rewriter Guide

Use this table whenever you want to change a requirement. Find your change type, see which **Phase** and **files** are affected, and copy/adapt the **Rewrite Prompt** for Antigravity.

| Desired Change | Phase(s) | Files to Change | Ready-to-Paste Antigravity Prompt |
|---|---|---|---|
| **Add/remove/rename a field in Section I (Employee Particulars)** | Phase 1, 4a, 5, 6, 8 | New migration, `Employee.php`, `EmployeeFactory.php`, `_form.blade.php`, `StoreEmployeeRequest.php`, `show.blade.php`, `EmployeeTrainingTest.php` | `Add a "<field_label>" (<column_name>, <type>, required/optional) field to Employee Particulars after item <N>. Update the migration, Employee $fillable/casts, EmployeeFactory, _form.blade.php, StoreEmployeeRequest, show.blade.php, and add a feature test in EmployeeTrainingTest. Run migrate, pint --test, and php artisan test.` |
| **Add/edit a column or dropdown option in a training category** | Phase 4b/4c, 5, 6, 8 (plus Phase 1 if new DB column) | `config/training_categories.php` (and migration + `EmployeeTraining.php` only if column doesn't exist yet), `EmployeeTrainingFactory.php`, `EmployeeTrainingTest.php` | `In config/training_categories.php, update category "<category>" to <add/rename/change options for> "<field>". (If new DB column: add migration + $fillable.) Verify StoreEmployeeRequest picks up the options automatically, update EmployeeTrainingFactory & EmployeeTrainingTest, and run php artisan test.` |
| **Fix Proforma-A section numbering** (e.g., add III or fix duplicate VII) | Phase 4b/4c, 6, 8 | `config/training_categories.php` (`title` keys), `resources/views/employees/show.blade.php` (`General Remarks` heading), `docs/SPEC.md` | `Update the section headings in config/training_categories.php and show.blade.php to match the official paper Proforma-A numbering: <list exact section titles>. Update any assertions in EmployeeTrainingTest and run php artisan test.` |
| **Add a `result` dropdown to `basic` courses** | Phase 4b, 5, 6, 8 | `config/training_categories.php`, `EmployeeTrainingFactory.php`, `EmployeeTrainingTest.php` | `Add a "result" select column with options [<option1>, <option2>] to the "basic" category in config/training_categories.php. Update EmployeeTrainingFactory and EmployeeTrainingTest (replacing the prohibited basic result check), then run php artisan test.` |
| **Add or change search / filter criteria on Index** | Phase 3, 9, 8 | `EmployeeTrainingController.php` (`index()`), `resources/views/employees/index.blade.php`, (optional index migration), `EmployeeTrainingTest.php` | `On the employee directory (index), add filtering/searching by "<column>". Update EmployeeTrainingController::index(), add the UI control in index.blade.php preserving query strings, add a migration index if appropriate, and add a feature test in EmployeeTrainingTest.` |
| **Auto-suggest `date_of_retirement` from DOB** | Phase 4a, 4c | `resources/views/employees/_form.blade.php`, `resources/js/training-form.js` (or new JS module) | `When date_of_birth changes on the employee form, auto-populate date_of_retirement to DOB + <56> years (end of month) only if date_of_retirement is empty, keeping it manually editable. Rebuild with npm run build.` |
| **Preserve training row IDs on update (Upsert instead of delete-and-recreate)** | Phase 1/4b, 5, 8 | `_training_section.blade.php` (hidden `id`), `training-form.js` (clear `id` on clone), `StoreEmployeeRequest.php`, `EmployeeTrainingController.php` (`syncTrainings`), `EmployeeTrainingTest.php` | `Switch update() from delete-all + recreate to ID-preserving upsert: add hidden trainings[category][i][id] in _training_section.blade.php, clear it when cloning rows in training-form.js, validate id ownership in StoreEmployeeRequest, update/create/delete diff in syncTrainings(), and update EmployeeTrainingTest.` |
| **Change role permissions or add a new role** | Phase 7, 8 | `database/migrations/...users...`, `app/Models/User.php`, `app/Policies/EmployeePolicy.php`, `UserSeeder.php`, `EmployeeTrainingTest.php` | `Update role permissions in EmployeePolicy (and User::roles if adding a role): <describe exact permissions>. Update @can checks if needed, update EmployeeTrainingTest, and run php artisan test.` |
| **Adjust print layout, page breaks, or margins** | Phase 2, 6 | `resources/sass/_register.scss`, `config/training_categories.php` (`page_break_before`), `resources/views/employees/show.blade.php` | `Update print styling in resources/sass/_register.scss (and page_break_before in config/training_categories.php if changing page breaks) to <describe adjustment>. Run npm run build and verify in print preview.` |
| **Add PDF / Excel export / Audit log / Signature upload** | Phase 9 | New package/migration/controller/route + views + tests | `Implement <PDF export / Excel export / Audit log / Signature image upload> for Training Register (Proforma-A). Enforce EmployeePolicy authorization, keep existing tests green, add feature tests for the new feature, and update README.md.` |
