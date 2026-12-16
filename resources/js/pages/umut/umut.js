export function setupUmutDialog() {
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