# Phase 3 Manual — Employee Directory

## What this phase does
Implements the employee listing page (`/employees`) with search across `name`, `pen`, `station_office`, and `district`, training count badges, cross-page serial numbers, action buttons, empty-state messaging, and Bootstrap 5 pagination.

## What you will have at the end
- Searchable, paginated directory showing 15 employees per page.
- Query string preserved across pagination pages (`withQueryString()`).
- View Proforma, Edit, and Delete (with confirmation) buttons per row.

## What was built in this repo
| File | Purpose |
|---|---|
| `app/Http/Controllers/EmployeeTrainingController.php` | `index()` query with `withCount('trainings')`, search filter, and `paginate(15)` |
| `resources/views/employees/index.blade.php` | Search bar, employee table, badges, actions, empty state, pagination |

## Steps (How to do it manually)
1. **Update `EmployeeTrainingController::index(Request $request)`**:
   - Trim `$request->query('search', '')`.
   - Query `Employee::withCount('trainings')`.
   - Wrap the `orWhere` search clauses inside `where(function ($q) use ($search) { ... })` so other filters compose safely later.
   - Order with `->latest()` and call `->paginate(15)->withQueryString()`.
2. **Build `resources/views/employees/index.blade.php`**:
   - Add a `GET` form to `route('employees.index')` with `name="search"`, a Submit button, and a `Reset` link when `$search !== ''`.
   - Calculate row serial number as `{{ $employees->firstItem() + $loop->index }}`.
   - Render `{{ $employees->links('pagination::bootstrap-5') }}` in the footer when `$employees->hasPages()`.

## How to check
1. Open `/employees` — all 10 seeded employees appear with their training count badge.
2. Search by an employee's PEN or district — only matching rows appear, and the `Reset` button appears.
3. Search a gibberish string — the empty state message renders.

## Common errors
- **Pagination breaks search:** Ensure `->withQueryString()` is called after `->paginate(15)`.
- **Unstyled pagination links:** Pass `'pagination::bootstrap-5'` inside `links()`.

## Rewrite Prompt (if changing Phase 3)
> "In `EmployeeTrainingController::index()` and `resources/views/employees/index.blade.php`, update the employee directory to `<add column / change sort order / change page size / add search field>`. Update `EmployeeTrainingTest` and run `php artisan test`."
