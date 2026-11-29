export function setupYearOptions() {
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