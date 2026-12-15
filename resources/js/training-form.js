function clearRowValues(row) {
    row.querySelectorAll('input, select, textarea').forEach((field) => {
        if (field.tagName === 'SELECT') {
            field.selectedIndex = 0;
        } else {
            field.value = '';
        }
        field.classList.remove('is-invalid');
    });

    row.querySelectorAll('.invalid-feedback').forEach((feedback) => {
        feedback.remove();
    });
}

function reindexRows(tbody) {
    const category = tbody.dataset.category;
    const rows = tbody.querySelectorAll('.training-row');

    rows.forEach((row, index) => {
        const numberCell = row.querySelector('.row-number');
        if (numberCell) {
            numberCell.textContent = String(index + 1);
        }

        row.querySelectorAll('[data-field]').forEach((field) => {
            field.name = `trainings[${category}][${index}][${field.dataset.field}]`;
        });
    });
}

function initTrainingForms() {
    const sections = document.querySelectorAll('.training-section');
    if (sections.length === 0) {
        return;
    }

    document.querySelectorAll('.add-row-btn').forEach((button) => {
        button.addEventListener('click', () => {
            const tbody = document.querySelector(button.dataset.tbody);
            if (!tbody) {
                return;
            }

            const firstRow = tbody.querySelector('.training-row');
            if (!firstRow) {
                return;
            }

            const newRow = firstRow.cloneNode(true);
            clearRowValues(newRow);
            tbody.appendChild(newRow);
            reindexRows(tbody);
        });
    });

    document.querySelectorAll('.training-section tbody').forEach((tbody) => {
        tbody.addEventListener('click', (event) => {
            const removeBtn = event.target.closest('.remove-row-btn');
            if (!removeBtn) {
                return;
            }

            const row = removeBtn.closest('.training-row');
            if (!row) {
                return;
            }

            const rows = tbody.querySelectorAll('.training-row');
            if (rows.length <= 1) {
                clearRowValues(row);
                return;
            }

            row.remove();
            reindexRows(tbody);
        });
    });
}

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initTrainingForms);
} else {
    initTrainingForms();
}
