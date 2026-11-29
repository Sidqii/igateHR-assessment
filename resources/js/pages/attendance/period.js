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

export function setupPeriodForms() {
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