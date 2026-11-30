import { createChartSnapshot } from '../../charts/snapshot.js';

export function makeChartImage(title, values) {
    const canvas = document.createElement('canvas');
    canvas.width = 720;
    canvas.height = 360;
    const context = canvas.getContext('2d');
    const styles = getComputedStyle(document.documentElement);
    const readColor = (name, fallback) => styles.getPropertyValue(name).trim() || fallback;
    const palette = [
        readColor('--chart-primary', '#003adc'),
        readColor('--green', '#3c745b'),
        readColor('--warning', '#ad6a1c'),
    ];

    context.fillStyle = readColor('--surface', '#fafbfe');
    context.fillRect(0, 0, canvas.width, canvas.height);
    context.fillStyle = readColor('--ink', '#25334a');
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
        context.fillStyle = readColor('--muted', '#5d6f87');
        context.font = '14px sans-serif';
        context.fillText(label, x, chartTop + chartHeight + 28, columnWidth + 14);
        context.font = 'bold 16px sans-serif';
        context.fillStyle = readColor('--ink', '#25334a');
        context.fillText(String(numbers[index]), x, chartTop + chartHeight - height - 9);
    });

    return canvas.toDataURL('image/png');
}

export function setupReportExports() {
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