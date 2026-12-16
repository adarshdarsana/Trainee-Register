# Phase 6 Manual — Proforma-A View and Printing

## What this phase does
Builds the official printable Proforma-A employee record view (`show.blade.php`), using a config-driven display partial (`_training_show_table.blade.php`) and A4 landscape `@media print` CSS so the screen output prints cleanly like the paper register.

## What you will have at the end
- `.no-print` toolbar with Back, Edit, and Print (`window.print()`) buttons.
- 14-row Particulars table with a `rowspan="14"` Remarks cell and `rowspan="2"` Educational Qualifications label for items 12–13.
- All 5 training tables rendered from `config/training_categories.php`, showing `"Nil"` when empty and inserting `.page-break` before `in_service` and `other`.
- Section VII General Remarks table.

## What was built in this repo
| File | Purpose |
|---|---|
| `resources/views/employees/show.blade.php` | Official Proforma-A layout and print toolbar |
| `resources/views/employees/_training_show_table.blade.php` | Config-driven read-only table for any training category |
| `resources/sass/_register.scss` | `@media print` rules (`A4 landscape`, `8mm` margin, `7.5pt` font, `.table-responsive { overflow: visible !important; }`) |

## Steps (How to do it manually)
1. **Create `_training_show_table.blade.php`**:
   - Read `$section['columns']`, build the 1- or 2-row `<thead>` (without the `Action` column), and look up `$rows = $trainingsByCategory->get($category, collect())`.
   - Format any `DateTimeInterface` values as `d-m-Y`.
   - Use `@forelse` so empty categories render a full-width centered `Nil` row.
   - Emit `<div class="page-break"></div>` when `$section['page_break_before']` is true.
2. **Create `show.blade.php`**:
   - Add the `.no-print` toolbar at top.
   - Render the 14-row particulars table using `rowspan="14"` on item 1's remarks cell and `rowspan="2"` on item 12's `Educational Qualifications` cell.
   - Loop through `config('training_categories')` including `_training_show_table`.
   - Render Section VII General Remarks at the bottom.
3. **Tune print CSS in `_register.scss`** and run `npm run build` so wide 16-column tables (`Basic` and `In-Service`) wrap cleanly without horizontal clipping on A4 landscape.

## How to check
- Open `/employees/1`, click **Print Proforma-A** (or `Ctrl+P`), set Paper Size to **A4** and Orientation to **Landscape**.
- Verify navbar and buttons disappear, page breaks happen before `IV. In-Service Courses` and `VII. Other Trainings`, empty sections print `Nil`, and no columns clip off the right margin.

## Common errors
- **Wide tables get cut off in print preview:** Ensure `.table-responsive { overflow: visible !important; }` is inside `@media print` in `_register.scss` and `npm run build` was run.
- **Rowspan misalignment in Particulars table:** Row 1 has 5 `<td>` cells (with `rowspan="14"`), Row 12 has 4 `<td>` cells (with `rowspan="2"`), and all other rows have 3 `<td>` cells.

## Rewrite Prompt (if changing Phase 6)
> "Update the Proforma-A print layout in `resources/views/employees/show.blade.php`, `_training_show_table.blade.php`, or `resources/sass/_register.scss` to `<your change>`. Run `npm run build` and verify in browser print preview."
