# Phase 4 Manual — Create and Edit Form (4a, 4b, 4c)

## What this phase does
Builds the shared create/edit form in three clean pieces:
- **4a:** Section I (14 employee particulars + particulars remarks) and Section VII (general remarks).
- **4b:** Config-driven category definitions (`config/training_categories.php`) and a single reusable `_training_section.blade.php` partial rendering multi-row table headers and inputs for `basic` and `in_service`.
- **4c:** Adds `img`, `ncdc_nfsc`, and `other` sections plus `resources/js/training-form.js` for adding rows, removing rows (clearing instead of deleting the last row), and re-indexing input names and serial numbers.

## What you will have at the end
- Full create (`/employees/create`) and edit (`/employees/{id}/edit`) pages sharing one `_form.blade.php`.
- Input names formatted strictly as `trainings[<category>][<index>][<field>]`.
- Working Add Row / Remove Row / Re-index JavaScript bundled via Vite.

## What was built in this repo
| File | Purpose |
|---|---|
| `config/training_categories.php` | Defines all 5 categories, headers, `tbody_id`, input types, and select options |
| `resources/views/employees/_form.blade.php` | Section I, loops over all 5 categories, and Section VII |
| `resources/views/employees/_training_section.blade.php` | Reusable table partial for any training category |
| `resources/views/employees/create.blade.php` | Create form wrapper (`POST` -> `employees.store`) |
| `resources/views/employees/edit.blade.php` | Edit form wrapper (`PUT` -> `employees.update`) |
| `resources/js/training-form.js` | Add/remove row and `trainings[category][index][field]` re-indexing |
| `resources/js/app.js` | Imports `./training-form` |

## Steps (How to do it manually)
1. **Create `_form.blade.php`** with all 14 Section I fields and Section VII `general_remarks`, using `old('field', $employee?->field)` and `$employee?->date_field?->format('Y-m-d')` for `<input type="date">`.
2. **Create `config/training_categories.php`** listing `basic`, `in_service`, `img`, `ncdc_nfsc`, and `other`, with `'group'` + `'children'` arrays for grouped columns like `Duration`, `No. of Attempts`, and `Signature`.
3. **Create `_training_section.blade.php`**:
   - Determine rows from `old("trainings.{$category}")` first, then `$trainingsByCategory->get($category)`, falling back to `[[]]` (one blank row).
   - Give every input `data-field="{{ $field }}"` and `name="trainings[{{ $category }}][{{ $index }}][{{ $field }}]"`.
4. **Create `resources/js/training-form.js`**:
   - **Add Row:** Clone the first `.training-row`, clear all values (`selectedIndex = 0` for selects), remove `.is-invalid` / `.invalid-feedback`, append to `tbody`, call `reindexRows(tbody)`.
   - **Remove Row:** If `tbody` has only 1 row, clear its values instead of removing it; otherwise remove the row and call `reindexRows(tbody)`.
   - **Re-index:** Update `.row-number` to `index + 1` and rebuild `field.name` from `data-field`.
5. **Rebuild Vite**:
   ```bash
   npm run build
   ```

## How to check
- Open `/employees/create` and confirm all 5 training cards appear (`Basic`, `IV. In-Service`, `V. IMG`, `VI. NCDC/NFSC`, `VII. Other`).
- Click **Add Row**, type into fields, click **Remove** on the last remaining row (confirm it clears instead of disappearing), and inspect input `name` attributes in DevTools.
- Open `/employees/1/edit` and confirm existing seeded rows and `Y-m-d` dates prefill.

## Common errors
- **Date input shows blank on Edit:** Format Carbon dates as `->format('Y-m-d')` because HTML `<input type="date">` requires `YYYY-MM-DD`.
- **Cloned row keeps red validation styling:** Make sure `clearRowValues()` removes `.is-invalid` and `.invalid-feedback`.

## Rewrite Prompt (if changing Phase 4)
> "Update `config/training_categories.php` (or `_form.blade.php` / `resources/js/training-form.js`) to `<describe form/column/JS change>`. Rebuild with `npm run build` and test create and edit pages."
