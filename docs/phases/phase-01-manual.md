# Phase 1 Manual — Database Layer

## What this phase does
Creates the two core MySQL tables (`employees` and `employee_trainings`), their Eloquent models with relationships and date/integer casts, realistic factories for testing, and a database seeder for sample data.

## What you will have at the end
- `employees` table (14 particulars + remarks + indexes on `pen`, `name`, `district`, `region`).
- `employee_trainings` table (all 5 categories in one table, cascade foreign key on `employee_id`, composite index `(employee_id, category)`).
- `Employee` and `EmployeeTraining` models with category constants and relations.
- 10 seeded employees with 2–6 realistic trainings each across all 5 categories.

## What was built in this repo
| File | Purpose |
|---|---|
| `database/migrations/2026_12_15_165715_create_employees_table.php` | Creates `employees` table & indexes |
| `database/migrations/2026_12_15_165716_create_employee_trainings_table.php` | Creates `employee_trainings` table & FK |
| `app/Models/Employee.php` | `$fillable`, date casts, `trainings()` and 5 category `HasMany` methods |
| `app/Models/EmployeeTraining.php` | `CATEGORIES` constants, `$fillable`, date/integer casts, `employee()` |
| `database/factories/EmployeeFactory.php` | Generates realistic employee particulars (`date_of_retirement > date_of_birth`) |
| `database/factories/EmployeeTrainingFactory.php` | Category-aware `forCategory()` factory state |
| `database/seeders/DatabaseSeeder.php` | Seeds 10 employees covering all 5 training categories |

## Steps (How to do it manually)
1. **Generate models, migrations, and factories**:
   ```bash
   php artisan make:model Employee -mf
   php artisan make:model EmployeeTraining -mf
   ```
2. **Edit the `employees` migration**:
   Add columns `name`, `pen` (`unique()`), `designation`, `rank_number` (nullable), `station_office`, `district`, `region`, `executive_status` (`enum('Executive', 'Non-Executive')`), `date_of_entry`, `date_of_birth`, `date_of_retirement`, `academic_qualification`, `technical_qualification` (nullable), `home_address` (`text`), `particulars_remarks` (nullable `text`), `general_remarks` (nullable `text`), plus indexes on `name`, `district`, and `region`.
3. **Edit the `employee_trainings` migration**:
   Add `foreignId('employee_id')->constrained('employees')->cascadeOnDelete()`, `enum('category', ['basic', 'in_service', 'img', 'ncdc_nfsc', 'other'])`, shared columns (`course_name`, `batch_number`, `order_details`, `station`, `duration_text`, `duration_from`, `duration_to`, `training_centre`, `result`, `remarks`, `employee_signature`, `officer_signature`), category-specific columns (`stp_type`, `station_attachment`, `conducted_by`, `theory_attempts`, `practical_attempts`, `result_order_details`), and `$table->index(['employee_id', 'category'])`.
4. **Update `Employee.php` and `EmployeeTraining.php`**:
   - Define `$fillable` and `casts()` (`date` for dates, `integer` for attempts).
   - Add `CATEGORY_*` constants and `CATEGORIES` array on `EmployeeTraining`.
   - Add `trainings()` and category helper relations (`basicCourses()`, `inServiceCourses()`, `imgCourses()`, `ncdcNfscCourses()`, `otherTrainings()`) on `Employee`.
5. **Write factories and `DatabaseSeeder.php`**, then run:
   ```bash
   php artisan migrate:fresh --seed
   ```

## How to check
Run Tinker to inspect counts and relationships:
```bash
php artisan tinker --execute="echo App\Models\Employee::count() . ' employees, ' . App\Models\EmployeeTraining::count() . ' trainings';"
```

## Common errors
- **Foreign key constraint fails:** Ensure `employees` migration runs before `employee_trainings` (check timestamps in migration filenames) and both tables use InnoDB.
- **Duplicate `pen` during seeding:** Use `$this->faker->unique()->numerify('######')` in `EmployeeFactory`.

## Rewrite Prompt (if changing Phase 1)
> "Add/modify column `<column_name>` (`<type>`) on `employees` / `employee_trainings`. Create a new migration (do not edit old committed migrations if already deployed), update `$fillable`/`casts()` in the model, update the factory, and run `php artisan migrate` and `php artisan test`."
