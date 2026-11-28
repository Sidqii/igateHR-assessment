import './bootstrap.js';
import * as XLSX from 'xlsx';
import { startApexCharts } from './charts/lifecycle.js';
import { createChartSnapshot } from './charts/snapshot.js';
import { initializeTheme } from './charts/theme.js';

window.XLSX = XLSX;

const monthOptions = [
    ['januari', 'Januari'], ['februari', 'Februari'], ['maret', 'Maret'],
    ['april', 'April'], ['mei', 'Mei'], ['juni', 'Juni'],
    ['juli', 'Juli'], ['agustus', 'Agustus'], ['september', 'September'],
    ['oktober', 'Oktober'], ['november', 'November'], ['desember', 'Desember'],
];

const periodChoices = {
    monthly: monthOptions,
    quarterly: [['q1', 'Kuartal 1'], ['q2', 'Kuartal 2'], ['q3', 'Kuartal 3'], ['q4', 'Kuartal 4']],
    semester: [['semester1', 'Semester 1'], ['semester2', 'Semester 2']],
    annual: Array.from({ length: 6 }, (_, offset) => {
        const year = new Date().getFullYear() - offset;
        return [String(year), String(year)];
    }),
};

function setupMobileNavigation() {
    const toggle = document.querySelector('[data-mobile-nav-toggle]');
    const navigation = document.querySelector('[data-mobile-nav]');

    if (!toggle || !navigation) return;

    const setNavigationOpen = (isOpen) => {
        navigation.classList.toggle('is-open', isOpen);
        toggle.setAttribute('aria-expanded', String(isOpen));
        toggle.setAttribute('aria-label', isOpen ? 'Tutup navigasi' : 'Buka navigasi');
    };

    toggle.addEventListener('click', () => {
        const isOpen = toggle.getAttribute('aria-expanded') !== 'true';
        setNavigationOpen(isOpen);
    });

    navigation.addEventListener('click', (event) => {
        if (event.target.closest('a')) {
            setNavigationOpen(false);
        }
    });

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && toggle.getAttribute('aria-expanded') === 'true') {
            setNavigationOpen(false);
            toggle.focus();
        }
    });

    document.addEventListener('click', (event) => {
        if (!navigation.contains(event.target) && !toggle.contains(event.target)) setNavigationOpen(false);
    });
}

function setupSidebar() {
    const toggle = document.querySelector('[data-sidebar-toggle]');
    if (!toggle) return;

    const applySidebarState = (state, shouldSave = false) => {
        const collapsed = state === 'collapsed';
        document.documentElement.dataset.sidebar = collapsed ? 'collapsed' : 'expanded';
        toggle.setAttribute('aria-expanded', String(!collapsed));
        const actionLabel = collapsed ? 'Buka sidebar' : 'Ciutkan sidebar';
        toggle.setAttribute('aria-label', actionLabel);
        toggle.setAttribute('title', actionLabel);

        if (shouldSave) {
            try {
                localStorage.setItem('igatehr-sidebar', collapsed ? 'collapsed' : 'expanded');
            } catch {
                // Keep the current page state when browser storage is unavailable.
            }
        }
    };

    applySidebarState(document.documentElement.dataset.sidebar);
    toggle.addEventListener('click', () => {
        const nextState = document.documentElement.dataset.sidebar === 'collapsed' ? 'expanded' : 'collapsed';
        applySidebarState(nextState, true);
    });
}

function setupProfileMenus() {
    const menus = Array.from(document.querySelectorAll('[data-profile-menu]'));

    const closeMenu = (menu) => {
        const trigger = menu.querySelector('[data-profile-trigger]');
        const dropdown = menu.querySelector('[data-profile-dropdown]');
        if (!trigger || !dropdown) return;
        trigger.setAttribute('aria-expanded', 'false');
        dropdown.hidden = true;
    };

    const openMenu = (menu) => {
        menus.forEach((item) => {
            if (item !== menu) closeMenu(item);
        });
        const trigger = menu.querySelector('[data-profile-trigger]');
        const dropdown = menu.querySelector('[data-profile-dropdown]');
        if (!trigger || !dropdown) return;
        trigger.setAttribute('aria-expanded', 'true');
        dropdown.hidden = false;
    };

    menus.forEach((menu) => {
        const trigger = menu.querySelector('[data-profile-trigger]');
        if (!trigger) return;
        trigger.addEventListener('click', () => {
            if (trigger.getAttribute('aria-expanded') === 'true') closeMenu(menu);
            else openMenu(menu);
        });
    });

    document.addEventListener('click', (event) => {
        menus.forEach((menu) => {
            if (!menu.contains(event.target)) closeMenu(menu);
        });
    });

    document.addEventListener('keydown', (event) => {
        if (event.key !== 'Escape') return;
        menus.forEach((menu) => {
            const trigger = menu.querySelector('[data-profile-trigger]');
            if (trigger?.getAttribute('aria-expanded') === 'true') {
                closeMenu(menu);
                trigger.focus();
            }
        });
    });
}

function setupToasts() {
    const durations = { success: 4000, info: 5000, warning: 8000, error: 8000 };

    document.querySelectorAll('[data-toast]').forEach((toast) => {
        const closeButton = toast.querySelector('[data-toast-dismiss]');
        const isPersistent = toast.hasAttribute('data-toast-persistent');
        const duration = durations[toast.dataset.toastType] || durations.info;
        let timer;
        let remaining = duration;
        let startedAt = 0;

        const dismiss = () => {
            if (toast.dataset.dismissed === 'true') return;
            toast.dataset.dismissed = 'true';
            window.clearTimeout(timer);
            toast.classList.add('is-dismissing');
            window.setTimeout(() => toast.remove(), 180);
        };

        const pause = () => {
            if (isPersistent || !startedAt) return;
            remaining = Math.max(0, remaining - (Date.now() - startedAt));
            startedAt = 0;
            window.clearTimeout(timer);
        };

        const resume = () => {
            if (isPersistent || startedAt || toast.dataset.dismissed === 'true') return;
            startedAt = Date.now();
            timer = window.setTimeout(dismiss, remaining);
        };

        closeButton?.addEventListener('click', dismiss);
        toast.addEventListener('pointerenter', pause);
        toast.addEventListener('pointerleave', resume);
        toast.addEventListener('focusin', pause);
        toast.addEventListener('focusout', (event) => {
            if (!toast.contains(event.relatedTarget)) resume();
        });
        resume();
    });
}

function setupLoginForms() {
    document.querySelectorAll('[data-login-form]').forEach((form) => {
        const submitButton = form.querySelector('[data-login-submit]');
        const label = form.querySelector('[data-login-label]');
        if (!submitButton || !label) return;

        const resetSubmittingState = () => {
            form.dataset.submitting = 'false';
            form.removeAttribute('aria-busy');
            submitButton.disabled = false;
            submitButton.classList.remove('is-loading');
            label.textContent = 'Masuk ke I-GATE HR';
        };

        form.addEventListener('submit', (event) => {
            if (form.dataset.submitting === 'true') {
                event.preventDefault();
                return;
            }

            form.dataset.submitting = 'true';
            form.setAttribute('aria-busy', 'true');
            submitButton.disabled = true;
            submitButton.classList.add('is-loading');
            label.textContent = 'Sedang masuk...';
        });

        window.addEventListener('pageshow', resetSubmittingState);
    });
}

function setupConfirmationModal() {
    const dialog = document.querySelector('[data-confirm-dialog]');
    if (!dialog) return;

    const title = dialog.querySelector('[data-confirm-title]');
    const description = dialog.querySelector('[data-confirm-description]');
    const cancelButton = dialog.querySelector('[data-confirm-cancel]');
    const acceptButton = dialog.querySelector('[data-confirm-accept]');
    const acceptLabel = dialog.querySelector('[data-confirm-label]');
    let trigger;
    let isSubmitting = false;

    const closeDialog = () => {
        if (isSubmitting || !dialog.open) return;
        dialog.close();
    };

    const resetDialog = () => {
        isSubmitting = false;
        acceptButton.disabled = false;
        cancelButton.disabled = false;
        acceptButton.classList.remove('is-loading');
    };

    document.querySelectorAll('[data-confirm-modal]').forEach((link) => {
        link.addEventListener('click', (event) => {
            event.preventDefault();
            trigger = link;
            title.textContent = link.dataset.confirmTitle || 'Konfirmasi tindakan';
            description.textContent = link.dataset.confirmDescription || '';
            acceptLabel.textContent = link.dataset.confirmLabel || 'Konfirmasi';
            resetDialog();
            dialog.showModal();
            cancelButton.focus();
        });
    });

    cancelButton.addEventListener('click', closeDialog);
    dialog.addEventListener('cancel', (event) => {
        if (isSubmitting) event.preventDefault();
    });
    dialog.addEventListener('close', () => {
        if (!isSubmitting) trigger?.focus();
    });
    acceptButton.addEventListener('click', () => {
        if (isSubmitting || !trigger) return;
        isSubmitting = true;
        acceptButton.disabled = true;
        cancelButton.disabled = true;
        acceptButton.classList.add('is-loading');
        acceptLabel.textContent = trigger.dataset.confirmLoadingLabel || 'Memproses...';
        window.location.assign(trigger.href);
    });
}

function setupPeriodForms() {
    document.querySelectorAll('[data-period-form]').forEach((form) => {
        const periodSelect = form.querySelector('[name="periode"]');
        const rangeSelect = form.querySelector('[name="range"]');
        if (!periodSelect || !rangeSelect) return;

        const updateRanges = () => {
            const selectedPeriod = periodSelect.value;
            const choices = periodChoices[selectedPeriod] || [];
            const previousValue = rangeSelect.value;
            rangeSelect.replaceChildren();

            choices.forEach(([value, label]) => {
                const option = document.createElement('option');
                option.value = value;
                option.textContent = label;
                rangeSelect.append(option);
            });

            const firstRender = form.dataset.periodReady !== 'true';
            const hasPreviousRange = form.dataset.hasOldRange === 'true';

            if (firstRender && selectedPeriod === 'monthly' && !hasPreviousRange) {
                rangeSelect.value = monthOptions[new Date().getMonth()][0];
            } else if (choices.some(([value]) => value === previousValue)) {
                rangeSelect.value = previousValue;
            } else if (selectedPeriod === 'monthly') {
                rangeSelect.value = monthOptions[new Date().getMonth()][0];
            }
            form.dataset.periodReady = 'true';
        };

        periodSelect.addEventListener('change', updateRanges);
        updateRanges();
    });
}

async function postFormData(url, values) {
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content || '';
    const payload = new URLSearchParams(values);
    const response = await fetch(url, {
        method: 'POST',
        headers: {
            Accept: 'application/json',
            'Content-Type': 'application/x-www-form-urlencoded;charset=UTF-8',
            'X-CSRF-TOKEN': csrfToken,
            'X-Requested-With': 'XMLHttpRequest',
        },
        body: payload.toString(),
    });

    if (!response.ok) throw new Error('Data tidak dapat dimuat. Silakan coba kembali.');
    return response.json();
}

function setupDivisionFilters() {
    document.querySelectorAll('[data-division-form]').forEach((form) => {
        const companySelect = form.querySelector('[name="pt"]');
        const divisionSelect = form.querySelector('[name="divisi"]');
        const employeeList = form.querySelector('[data-employee-list]');
        const selectAllControl = form.querySelector('[data-select-all]');
        const divisionUrl = form.dataset.divisionUrl;
        const employeeUrl = form.dataset.employeeUrl;

        if (!companySelect || !divisionSelect || !employeeList || !divisionUrl || !employeeUrl) return;

        const emptyOption = (label) => {
            const option = document.createElement('option');
            option.value = '';
            option.textContent = label;
            option.disabled = true;
            option.selected = true;
            return option;
        };

        const clearEmployees = (message) => {
            employeeList.replaceChildren();
            const empty = document.createElement('p');
            empty.className = 'text-muted text-small';
            empty.textContent = message;
            employeeList.append(empty);
        };

        const loadEmployees = async () => {
            const company = companySelect.value;
            const division = divisionSelect.value;
            if (selectAllControl) selectAllControl.checked = false;
            clearEmployees('Memuat karyawan…');

            if (!company || !division) {
                clearEmployees('Pilih perusahaan dan divisi untuk melihat daftar karyawan.');
                return;
            }

            try {
                const employees = await postFormData(employeeUrl, { pt: company, divisi: division });
                employeeList.replaceChildren();

                if (!employees.length) {
                    clearEmployees('Tidak ada karyawan aktif pada divisi ini.');
                    return;
                }

                employees.forEach((employee) => {
                    const label = document.createElement('label');
                    label.className = 'check-option';
                    const checkbox = document.createElement('input');
                    checkbox.type = 'checkbox';
                    checkbox.name = 'karyawan[]';
                    checkbox.value = employee.user_id;
                    const name = document.createElement('span');
                    name.textContent = [employee.personal_first_name, employee.personal_last_name].filter(Boolean).join(' ');
                    label.append(checkbox, name);
                    employeeList.append(label);
                });
                updateSelectionCount(form);
            } catch (error) {
                clearEmployees(error.message);
            }
        };

        const loadDivisions = async () => {
            const company = companySelect.value;
            if (selectAllControl) selectAllControl.checked = false;
            divisionSelect.replaceChildren(emptyOption('Pilih divisi'));
            clearEmployees('Pilih perusahaan dan divisi untuk melihat daftar karyawan.');
            if (!company) return;

            divisionSelect.disabled = true;
            try {
                const response = await postFormData(divisionUrl, { pt: company });
                const divisions = Array.isArray(response) ? response : [response];
                divisions.filter(Boolean).forEach((division) => {
                    const option = document.createElement('option');
                    option.value = division.employment_organization_id;
                    option.textContent = division.employment_organization_name;
                    divisionSelect.append(option);
                });
                divisionSelect.disabled = divisions.length === 0 || !divisions[0]?.employment_organization_id;
                if (divisions.length === 1 && divisions[0]?.employment_organization_id) {
                    divisionSelect.value = String(divisions[0].employment_organization_id);
                    await loadEmployees();
                }
            } catch (error) {
                divisionSelect.disabled = true;
                clearEmployees(error.message);
            }
        };

        companySelect.addEventListener('change', loadDivisions);
        divisionSelect.addEventListener('change', loadEmployees);
        divisionSelect.addEventListener('change', () => updateSelectionCount(form));
        if (form.dataset.autoLoad === 'true' && companySelect.value) loadDivisions();
    });
}

function updateSelectionCount(form) {
    const checked = form.querySelectorAll('input[name="karyawan[]"]:checked').length;
    const output = form.querySelector('[data-selection-count]');
    if (output) output.textContent = checked + ' karyawan dipilih';
}

function setupSelectionControls() {
    document.querySelectorAll('[data-select-all]').forEach((control) => {
        control.addEventListener('change', () => {
            const form = control.closest('form');
            const list = form?.querySelector('[data-employee-list]');
            if (!list) return;
            list.querySelectorAll('input[name="karyawan[]"]').forEach((checkbox) => {
                checkbox.checked = control.checked;
            });
            updateSelectionCount(form);
        });
    });

    document.querySelectorAll('[data-division-form]').forEach((form) => {
        form.addEventListener('change', (event) => {
            if (event.target.matches('input[name="karyawan[]"]')) updateSelectionCount(form);
        });
        form.addEventListener('submit', (event) => {
            if (form.querySelectorAll('input[name="karyawan[]"]:checked').length === 0) {
                event.preventDefault();
                const message = form.querySelector('[data-form-message]');
                if (message) {
                    message.hidden = false;
                    message.textContent = 'Pilih setidaknya satu karyawan sebelum membuat rekap.';
                }
            }
        });
    });
}

function setupTableSearch() {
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

function setupTableSorting() {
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

function setupTableExports() {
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

function makeChartImage(title, values) {
    const canvas = document.createElement('canvas');
    canvas.width = 720;
    canvas.height = 360;
    const context = canvas.getContext('2d');
    const styles = getComputedStyle(document.documentElement);
    const readColor = (name, fallback) => styles.getPropertyValue(name).trim() || fallback;
    const palette = [
        readColor('--accent', '#416f9f'),
        readColor('--green', '#3c745b'),
        readColor('--warning', '#ad6a1c'),
    ];

    context.fillStyle = readColor('--surface', '#fafbfc');
    context.fillRect(0, 0, canvas.width, canvas.height);
    context.fillStyle = readColor('--ink', '#263748');
    context.font = 'bold 24px sans-serif';
    context.fillText(title, 34, 48);

    const labels = Object.keys(values);
    const numbers = labels.map((label) => Math.max(0, Number(values[label]) || 0));
    const maximum = Math.max(1, ...numbers);
    const chartLeft = 42;
    const chartTop = 90;
    const chartHeight = 205;
    const columnGap = 20;
    const columnWidth = (canvas.width - (chartLeft * 2) - columnGap * Math.max(0, labels.length - 1)) / Math.max(1, labels.length);

    labels.forEach((label, index) => {
        const height = Math.max(4, (numbers[index] / maximum) * chartHeight);
        const x = chartLeft + index * (columnWidth + columnGap);
        context.fillStyle = palette[index % palette.length];
        context.fillRect(x, chartTop + chartHeight - height, columnWidth, height);
        context.fillStyle = readColor('--muted', '#68798a');
        context.font = '14px sans-serif';
        context.fillText(label, x, chartTop + chartHeight + 28, columnWidth + 14);
        context.font = 'bold 16px sans-serif';
        context.fillStyle = readColor('--ink', '#263748');
        context.fillText(String(numbers[index]), x, chartTop + chartHeight - height - 9);
    });

    return canvas.toDataURL('image/png');
}

function setupReportExports() {
    document.querySelectorAll('[data-report-export]').forEach((form) => {
        form.addEventListener('submit', async (event) => {
            if (form.dataset.snapshotsReady === 'true') return;
            event.preventDefault();

            const fields = {
                chart_hadir_pie: {
                    Hadir: form.querySelector('[name="nilai_kehadiran"]')?.value,
                    'Tidak hadir': Math.max(0,
                        Number(form.querySelector('[name="nilai_hari_kerja"]')?.value || 0) -
                        Number(form.querySelector('[name="nilai_kehadiran"]')?.value || 0)),
                },
                chart_telat_pie: {
                    Tepat: form.querySelector('[name="nilai_ontime"]')?.value,
                    'Telat ≤15': form.querySelector('[name="nilai_telat15"]')?.value,
                    'Telat >15': form.querySelector('[name="nilai_telat_lebih15"]')?.value,
                },
                chart_cuti_pie: {
                    Sisa: form.querySelector('[data-leave-remaining]')?.value || 0,
                    Terpakai: form.querySelector('[data-leave-used]')?.value || 0,
                },
                chart_hadir_bar: {
                    'Hari kerja': form.querySelector('[name="nilai_hari_kerja"]')?.value || 0,
                    Hadir: form.querySelector('[name="nilai_kehadiran"]')?.value || 0,
                },
                chart_telat_bar: {
                    Tepat: form.querySelector('[name="nilai_ontime"]')?.value || 0,
                    'Telat ≤15': form.querySelector('[name="nilai_telat15"]')?.value || 0,
                    'Telat >15': form.querySelector('[name="nilai_telat_lebih15"]')?.value || 0,
                },
                chart_cuti_bar: {
                    Sisa: form.querySelector('[data-leave-remaining]')?.value || 0,
                    Terpakai: form.querySelector('[data-leave-used]')?.value || 0,
                },
            };

            const snapshots = await Promise.all(Object.entries(fields).map(async ([name, values]) => {
                const selector = '[name="' + name + '"], [name^="' + name + '["]';
                const image = await createChartSnapshot(name.replaceAll('_', ' '), values)
                    .catch(() => makeChartImage(name.replaceAll('_', ' '), values));
                return { selector, image };
            }));

            snapshots.forEach(({ selector, image }) => {
                form.querySelectorAll(selector).forEach((input) => {
                    input.value = image;
                });
            });

            form.dataset.snapshotsReady = 'true';
            form.requestSubmit(event.submitter);
        });
    });
}

function setupUmutDialog() {
    const dialog = document.querySelector('[data-umut-dialog]');
    const form = dialog?.querySelector('form');
    if (!dialog || !form) return;

    document.querySelectorAll('[data-umut-edit]').forEach((button) => {
        button.addEventListener('click', () => {
            const baseUrl = form.dataset.updateBase;
            form.action = baseUrl + '/' + button.dataset.id;
            form.querySelector('[name="meal"]').value = button.dataset.meal || '';
            form.querySelector('[name="transport"]').value = button.dataset.transport || '';
            dialog.querySelector('[data-employee-code]').textContent = button.dataset.employeeCode || '';
            dialog.querySelector('[data-employee-name]').textContent = button.dataset.employeeName || '';
            dialog.showModal();
        });
    });

    dialog.querySelectorAll('[data-dialog-close]').forEach((button) => {
        button.addEventListener('click', () => dialog.close());
    });
}

function setupYearOptions() {
    document.querySelectorAll('[data-year-select]').forEach((select) => {
        const currentYear = new Date().getFullYear();
        for (let year = currentYear; year >= currentYear - 5; year -= 1) {
            const option = document.createElement('option');
            option.value = String(year);
            option.textContent = String(year);
            if (year === currentYear) option.selected = true;
            select.append(option);
        }
    });
}

setupMobileNavigation();
setupSidebar();
setupProfileMenus();
setupToasts();
setupLoginForms();
setupConfirmationModal();
setupPeriodForms();
setupDivisionFilters();
setupSelectionControls();
setupTableSearch();
setupTableSorting();
setupTableExports();
setupReportExports();
setupUmutDialog();
setupYearOptions();
initializeTheme();
startApexCharts();
