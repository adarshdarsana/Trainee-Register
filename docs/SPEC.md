# Training Register (Proforma-A) Specification

Stack: Laravel 12, PHP 8.2+, Blade, Bootstrap 5 (bundled via Vite), Bootstrap Icons, MySQL 8 (InnoDB).

## 1. Overview
A digital version of the paper **Training Register (Proforma-A)** for fire and rescue service employees. Each employee has:
- One **Particulars block** (14 numbered fields plus particulars remarks),
- **Five categories of training records** (`basic`, `in_service`, `img`, `ncdc_nfsc`, `other`), each rendered as a repeating table,
- One final **General Remarks** field (Section VII).

The register must be enterable (long form with add/remove rows), viewable, and printable in A4 landscape matching the paper Proforma-A form.

## 2. Data Model

### `employees`
| Proforma Item | Column | Type | Notes |
|---|---|---|---|
| 1 | `name` | string | required |
| 2 | `pen` | string, unique | Permanent Employee Number; business key |
| 3 | `designation` | string | required |
| 4 | `rank_number` | string, nullable | "if any" |
| 5 | `station_office` | string | required |
| 6 | `district` | string | required |
| 7 | `region` | string | required |
| 8 | `executive_status` | enum (`Executive`, `Non-Executive`) | required |
| 9 | `date_of_entry` | date | required |
| 10 | `date_of_birth` | date | required |
| 11 | `date_of_retirement` | date | required, after `date_of_birth` |
| 12 | `academic_qualification` | string | required |
| 13 | `technical_qualification` | string, nullable | optional |
| 14 | `home_address` | text | required, "with district" |
| - | `particulars_remarks` | text, nullable | printed in a rowspan cell beside items 1-14 |
| VII | `general_remarks` | text, nullable | |

Indexes: `pen` (unique), `name`, `district`, `region`.

### `employee_trainings`
- `employee_id`: foreign key -> `employees.id` (`cascadeOnDelete`)
- `category`: enum (`basic`, `in_service`, `img`, `ncdc_nfsc`, `other`)
- Shared columns:
  - `course_name`
  - `batch_number`
  - `order_details`
  - `station`
  - `duration_text`
  - `duration_from`
  - `duration_to`
  - `training_centre`
  - `result`
  - `remarks`
  - `employee_signature`
  - `officer_signature`
- Category-specific columns:
  - `stp_type` (IMG: `STP` / `Non STP`)
  - `conducted_by` (NCDC/NFSC select `NCDC`/`NFSC`; Other free text)
  - `station_attachment` (Basic)
  - `theory_attempts` (Basic, In-Service)
  - `practical_attempts` (Basic, In-Service)
  - `result_order_details` (Basic, In-Service)

Index: `(employee_id, category)`.

## 3. Category-to-Column Matrix

| Column | Basic | In-Service | IMG | NCDC/NFSC | Other |
|---|:-:|:-:|:-:|:-:|:-:|
| `course_name` | Yes | Yes | Yes | Yes | Yes |
| `stp_type` (`STP` / `Non STP`) | - | - | Yes | - | - |
| `batch_number` | Yes | Yes | Yes | Yes | Yes |
| `order_details` | Yes (appointment order) | Yes (deputation order) | Yes | Yes | Yes |
| `station` | Yes (posted station) | Yes (deputed from) | Yes | Yes | Yes |
| `duration_text` / `duration_from` / `duration_to` | Yes | Yes | Yes | Yes | Yes |
| `training_centre` | Yes | Yes | Yes | Yes | Yes |
| `station_attachment` | Yes | - | - | - | - |
| `conducted_by` | - | - | - | Yes (select: `NCDC`, `NFSC`) | Yes (free text) |
| `result` | None | `Passed` / `Failed` | `Completed` / `Discontinued` | `Completed` / `Discontinued` | `Successfully completed` / `Discontinued` |
| `theory_attempts`, `practical_attempts` | Yes | Yes | - | - | - |
| `result_order_details` | Yes | Yes | - | - | - |
| `remarks`, `employee_signature`, `officer_signature` | Yes | Yes | Yes | Yes | Yes |

## 4. Behaviour & Architecture Notes
- **Routes:** `/` redirects to `employees.index`; `Route::resource('employees', EmployeeTrainingController::class)`.
- **Index:** search across `name`, `pen`, `station_office`, `district`; 15 per page with query string preserved; trainings count badge.
- **Create / Edit:** shared `_form` partial with config-driven `config/training_categories.php` and reusable `_training_section` partial; field names strictly `trainings[category][index][field]`.
- **JS:** add row clones first row and clears values; remove row clears values instead of deleting when it is the last row; re-indexes input names and serial numbers.
- **Store / Update:** `FormRequest` validation (`StoreEmployeeRequest`, `UpdateEmployeeRequest`), `DB::transaction`, skips rows with blank `course_name`; update deletes and recreates trainings.
- **Show / Print:** Proforma-A layout, `@media print` A4 landscape (`8mm` margin), hides `.no-print`, prints `"Nil"` for empty categories.
- **Auth (Phase 7):** Laravel Breeze (Blade stack) + roles (`admin`, `editor`, `viewer`) + `EmployeePolicy`.

## 5. Open Questions to Confirm Against Paper Proforma-A
1. Correct section numbering (missing III, duplicate VII).
2. Whether "Result" should exist for Basic Courses (currently none; uses attempts and result order instead).
3. Retirement age rule (auto-suggest vs manual only).
4. Role permissions for edit/delete (decided in Phase 7).
5. Whether training rows need stable IDs / audit trail instead of delete-and-recreate on update.
