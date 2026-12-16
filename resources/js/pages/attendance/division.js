import { postFormData } from '../../services/request.js';

export function setupDivisionFilters() {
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

export function updateSelectionCount(form) {
    const checked = form.querySelectorAll('input[name="karyawan[]"]:checked').length;
    const output = form.querySelector('[data-selection-count]');
    if (output) output.textContent = checked + ' karyawan dipilih';
}

export function setupSelectionControls() {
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