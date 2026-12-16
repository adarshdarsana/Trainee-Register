# Phase 5 Manual — Controller Logic and Validation

## What this phase does
Adds server-side validation via `StoreEmployeeRequest` and `UpdateEmployeeRequest`, saves employee and training rows atomically inside `DB::transaction`, skips blank `course_name` rows, replaces trainings on update, and implements cascade deletion on `destroy()`.

## What you will have at the end
- Full Create, Update, and Delete persistence.
- Unique `pen` validation (ignoring the current record on update).
- `date_of_retirement` validated `after:date_of_birth`.
- Per-category `Rule::in()` enforcement read dynamically from `config/training_categories.php`, plus rejection of unknown category keys and `result` on `basic`.
- Single-query eager loading (`$employee->load('trainings')` + `groupBy('category')`) on `show()` and `edit()`.

## What was built in this repo
| File | Purpose |
|---|---|
| `app/Http/Requests/StoreEmployeeRequest.php` | All validation rules + `after()` unknown-category check |
| `app/Http/Requests/UpdateEmployeeRequest.php` | Extends `StoreEmployeeRequest`, ignores self on `pen` unique rule |
| `app/Http/Controllers/EmployeeTrainingController.php` | `store`, `show`, `edit`, `update`, `destroy`, `syncTrainings` |

## Steps (How to do it manually)
1. **Create `StoreEmployeeRequest`**:
   - Put particulars rules (`name`, `pen` with `$this->penUniqueRule()`, `executive_status`, `date_of_retirement` `after:date_of_birth`, etc.).
   - Loop over `EmployeeTraining::CATEGORIES` and read allowed dropdown values (`stp_type`, `conducted_by`, `result`) from `config('training_categories')`. Set `result` for `basic` to `['prohibited']`.
   - Add an `after()` hook checking `array_diff(array_keys($trainings), EmployeeTraining::CATEGORIES)` to reject unknown category keys.
2. **Create `UpdateEmployeeRequest extends StoreEmployeeRequest`**:
   - Override `penUniqueRule()` to return `Rule::unique('employees', 'pen')->ignore($this->route('employee'))`.
3. **Implement controller write methods**:
   - Wrap `store()` and `update()` in `DB::transaction()`.
   - In `update()`, call `$employee->trainings()->delete()` then `$this->syncTrainings(...)`.
   - In `syncTrainings()`, skip any row where `trim($row['course_name'] ?? '') === ''`, filter fields with `Arr::only()`, and batch-insert via `$employee->trainings()->createMany(...)`.
   - In `show()` and `edit()`, load `$employee->load('trainings')` once and pass `$trainingsByCategory = $employee->trainings->groupBy('category')`.

## How to check
- Submit a new employee with 2 filled training rows and 1 empty row -> confirm 2 trainings are saved.
- Try submitting a duplicate `pen` or `date_of_retirement` earlier than `date_of_birth` -> confirm validation errors show and `old()` preserves input.
- Edit an employee keeping the same `pen` -> confirm update succeeds and replaces trainings.

## Common errors
- **Update fails on `pen` unique rule:** Make sure `UpdateEmployeeRequest` uses `$this->route('employee')` matching the route parameter name `{employee}`.
- **Unknown column or mass-assignment error:** Ensure every field in `config/training_categories.php` is in `EmployeeTraining::$fillable`.

## Rewrite Prompt (if changing Phase 5)
> "Update validation or persistence in `StoreEmployeeRequest.php`, `UpdateEmployeeRequest.php`, or `EmployeeTrainingController.php` (`syncTrainings()`) to `<your change>`. Update `EmployeeTrainingTest.php` and run `php artisan test`."
