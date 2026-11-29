import * as XLSX from 'xlsx';

window.XLSX = XLSX;

export function setupTableSearch() {
    document.querySelectorAll('[data-search-target]').forEach((input) => {
        const table = document.getElementById(input.dataset.searchTarget);
        if (!table) return;

        input.addEventListener('input', () => {
            const query = input.value.trim().toLocaleLowerCase();
            table.querySelectorAll('tbody tr').forEach((row) => {
                row.hidden = !row.textContent.toLocaleLowerCase().includes(query);
            });
        });
    });
}

export function setupTableSorting() {
    document.querySelectorAll('th[data-sort]').forEach((heading) => {
        heading.tabIndex = 0;
        heading.setAttribute('aria-sort', 'none');

        heading.addEventListener('click', () => {
            const table = heading.closest('table');
            const body = table?.tBodies[0];
            if (!body) return;
            const columnIndex = Array.from(heading.parentElement.children).indexOf(heading);
            const ascending = heading.dataset.sortDirection !== 'asc';

            table.querySelectorAll('thead th[data-sort]').forEach((column) => {
                if (column !== heading) {
                    delete column.dataset.sortDirection;
                    column.setAttribute('aria-sort', 'none');
                }
            });
            heading.dataset.sortDirection = ascending ? 'asc' : 'desc';
            heading.setAttribute('aria-sort', ascending ? 'ascending' : 'descending');
            const rows = Array.from(body.rows);

            rows.sort((left, right) => {
                const leftText = left.cells[columnIndex]?.textContent.trim() || '';
                const rightText = right.cells[columnIndex]?.textContent.trim() || '';
                const comparison = leftText.localeCompare(rightText, undefined, { numeric: true, sensitivity: 'base' });
                return ascending ? comparison : -comparison;
            });

            rows.forEach((row) => body.append(row));
        });

        heading.addEventListener('keydown', (event) => {
            if (event.key === 'Enter' || event.key === ' ') {
                event.preventDefault();
                heading.click();
            }
        });
    });
}

export function setupTableExports() {
    document.querySelectorAll('[data-export-table]').forEach((button) => {
        button.addEventListener('click', () => {
            const table = document.getElementById(button.dataset.exportTable);
            if (!table) return;
            const workbook = XLSX.utils.table_to_book(table, { sheet: 'Data' });
            const filename = button.dataset.exportFilename || 'laporan-igatehr.xlsx';
            XLSX.writeFile(workbook, filename);
        });
    });
}