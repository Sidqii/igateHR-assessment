import * as XLSX from 'xlsx';

window.XLSX = XLSX;

const pageSizes = [10, 25, 50, 100];
const tableStates = new WeakMap();

function createButton(label, className, ariaLabel) {
    const button = document.createElement('button');
    button.type = 'button';
    button.className = className;
    button.textContent = label;
    button.setAttribute('aria-label', ariaLabel);
    return button;
}

function createPaginationControls(table, state) {
    const pagination = document.createElement('div');
    pagination.className = 'table-pagination';
    pagination.setAttribute('role', 'group');
    pagination.setAttribute('aria-label', 'Paginasi tabel');

    const info = document.createElement('p');
    info.className = 'table-pagination__info';
    info.setAttribute('aria-live', 'polite');

    const sizeLabel = document.createElement('label');
    sizeLabel.className = 'table-pagination__size';
    sizeLabel.textContent = 'Baris per halaman';

    const sizeSelect = document.createElement('select');
    sizeSelect.className = 'select table-pagination__select';
    sizeSelect.setAttribute('aria-label', 'Jumlah baris per halaman');
    pageSizes.forEach((size) => {
        const option = document.createElement('option');
        option.value = String(size);
        option.textContent = String(size);
        sizeSelect.append(option);
    });
    sizeSelect.value = String(state.pageSize);
    sizeLabel.append(sizeSelect);

    const navigation = document.createElement('nav');
    navigation.className = 'table-pagination__navigation';
    navigation.setAttribute('aria-label', 'Halaman tabel');

    const previousButton = createButton('Sebelumnya', 'table-pagination__button', 'Halaman sebelumnya');
    const pageButtons = document.createElement('div');
    pageButtons.className = 'table-pagination__pages';
    const nextButton = createButton('Berikutnya', 'table-pagination__button', 'Halaman berikutnya');
    navigation.append(previousButton, pageButtons, nextButton);
    pagination.append(info, sizeLabel, navigation);

    sizeSelect.addEventListener('change', () => {
        state.pageSize = Number(sizeSelect.value);
        state.currentPage = 1;
        renderTable(table, state);
    });

    previousButton.addEventListener('click', () => {
        if (state.currentPage <= 1) return;
        state.currentPage -= 1;
        renderTable(table, state);
    });

    nextButton.addEventListener('click', () => {
        const pageCount = Math.ceil(getFilteredRows(state).length / state.pageSize);
        if (state.currentPage >= pageCount) return;
        state.currentPage += 1;
        renderTable(table, state);
    });

    state.pagination = pagination;
    state.info = info;
    state.previousButton = previousButton;
    state.pageButtons = pageButtons;
    state.nextButton = nextButton;

    const tableWrap = table.closest('.table-wrap');
    if (tableWrap) {
        tableWrap.after(pagination);
    } else {
        table.after(pagination);
    }
}

function getFilteredRows(state) {
    if (!state.searchTerm) return state.rows;
    return state.rows.filter((row) => row.textContent.toLocaleLowerCase().includes(state.searchTerm));
}

function renderPageButtons(state, pageCount) {
    state.pageButtons.replaceChildren();
    if (pageCount === 0) return;

    const visiblePageCount = state.pagination.clientWidth <= 400 ? 3 : 5;
    const pagesBeforeCurrent = Math.floor(visiblePageCount / 2);
    let firstPage = Math.max(1, state.currentPage - pagesBeforeCurrent);
    const lastPage = Math.min(pageCount, firstPage + visiblePageCount - 1);
    firstPage = Math.max(1, lastPage - visiblePageCount + 1);

    for (let page = firstPage; page <= lastPage; page += 1) {
        const button = createButton(String(page), 'table-pagination__button table-pagination__page', `Halaman ${page}`);
        if (page === state.currentPage) {
            button.classList.add('is-active');
            button.setAttribute('aria-current', 'page');
        }
        button.addEventListener('click', () => {
            state.currentPage = page;
            renderTable(state.table, state);
        });
        state.pageButtons.append(button);
    }
}

function renderTable(table, state) {
    const filteredRows = getFilteredRows(state);
    const totalRows = filteredRows.length;
    const pageCount = Math.ceil(totalRows / state.pageSize);
    state.currentPage = Math.min(Math.max(state.currentPage, 1), Math.max(pageCount, 1));

    const firstRow = totalRows === 0 ? 0 : (state.currentPage - 1) * state.pageSize + 1;
    const lastRow = Math.min(state.currentPage * state.pageSize, totalRows);
    state.info.textContent = `Menampilkan ${firstRow}–${lastRow} dari ${totalRows} data`;
    state.previousButton.disabled = state.currentPage <= 1 || totalRows === 0;
    state.nextButton.disabled = state.currentPage >= pageCount || totalRows === 0;
    state.pagination.hidden = state.rows.length === 0;
    renderPageButtons(state, pageCount);

    const visibleRows = new Set(filteredRows.slice(firstRow - 1, lastRow));
    state.rows.forEach((row) => {
        row.hidden = !visibleRows.has(row);
    });

    if (state.emptyRow) {
        const emptyCell = state.emptyRow.querySelector('.empty-cell');
        if (emptyCell) {
            emptyCell.textContent = totalRows === 0 && state.searchTerm
                ? 'Tidak ada hasil yang cocok dengan pencarian.'
                : state.emptyText;
        }
        state.emptyRow.hidden = totalRows > 0;
    } else if (state.generatedEmptyRow) {
        state.generatedEmptyRow.hidden = totalRows > 0;
        const emptyCell = state.generatedEmptyRow.querySelector('.empty-cell');
        if (emptyCell) {
            emptyCell.textContent = state.searchTerm
                ? 'Tidak ada hasil yang cocok dengan pencarian.'
                : 'Tidak ada data untuk ditampilkan.';
        }
    } else if (totalRows === 0) {
        const emptyRow = document.createElement('tr');
        const emptyCell = document.createElement('td');
        emptyCell.className = 'empty-cell';
        const headerCells = Array.from(table.tHead?.rows[0]?.cells || []);
        emptyCell.colSpan = Math.max(headerCells.reduce((count, cell) => count + cell.colSpan, 0), 1);
        emptyRow.append(emptyCell);
        state.tbody.append(emptyRow);
        state.generatedEmptyRow = emptyRow;
        renderTable(table, state);
    }
}

function setupTableSearch(table, state) {
    const tableId = table.id;
    if (!tableId) return;

    document.querySelectorAll('[data-search-target]').forEach((input) => {
        if (input.dataset.searchTarget !== tableId) return;

        input.addEventListener('input', () => {
            state.searchTerm = input.value.trim().toLocaleLowerCase();
            state.currentPage = 1;
            renderTable(table, state);
        });
    });
}

function setupTableSorting(table, state) {
    table.querySelectorAll('thead th[data-sort]').forEach((heading) => {
        heading.tabIndex = 0;
        heading.setAttribute('aria-sort', 'none');

        const sortRows = () => {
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
            state.rows.sort((left, right) => {
                const leftText = left.cells[columnIndex]?.textContent.trim() || '';
                const rightText = right.cells[columnIndex]?.textContent.trim() || '';
                const comparison = leftText.localeCompare(rightText, undefined, { numeric: true, sensitivity: 'base' });
                return ascending ? comparison : -comparison;
            });
            state.rows.forEach((row) => state.tbody.append(row));
            state.currentPage = 1;
            renderTable(table, state);
        };

        heading.addEventListener('click', sortRows);
        heading.addEventListener('keydown', (event) => {
            if (event.key === 'Enter' || event.key === ' ') {
                event.preventDefault();
                sortRows();
            }
        });
    });
}

function setupTableExport(table, state) {
    if (!table.id) return;

    document.querySelectorAll('[data-export-table]').forEach((button) => {
        if (button.dataset.exportTable !== table.id) return;

        button.addEventListener('click', () => {
            const filteredRows = new Set(getFilteredRows(state));
            state.rows.forEach((row) => {
                row.hidden = !filteredRows.has(row);
            });

            try {
                const workbook = XLSX.utils.table_to_book(table, { sheet: 'Data' });
                const filename = button.dataset.exportFilename || 'laporan-igatehr.xlsx';
                XLSX.writeFile(workbook, filename);
            } finally {
                renderTable(table, state);
            }
        });
    });
}

function initializeTable(table) {
    if (tableStates.has(table)) return;
    const tbody = table.tBodies[0];
    if (!tbody) return;

    const rows = Array.from(tbody.rows);
    const emptyRow = rows.find((row) => row.querySelector('.empty-cell')) || null;
    const state = {
        table,
        tbody,
        rows: rows.filter((row) => row !== emptyRow),
        emptyRow,
        emptyText: emptyRow?.querySelector('.empty-cell')?.textContent.trim() || '',
        generatedEmptyRow: null,
        pageSize: 10,
        currentPage: 1,
        searchTerm: '',
    };

    tableStates.set(table, state);
    createPaginationControls(table, state);
    setupTableSearch(table, state);
    setupTableSorting(table, state);
    setupTableExport(table, state);
    renderTable(table, state);
}

export function setupTables(root = document) {
    const tables = [];
    if (root instanceof Element && root.matches('.data-table')) tables.push(root);
    tables.push(...root.querySelectorAll?.('.data-table') || []);
    tables.forEach(initializeTable);
}
