export function readChartTheme() {
    const styles = getComputedStyle(document.documentElement);
    const preference = document.documentElement.dataset.theme || 'system';
    const systemDark = window.matchMedia?.('(prefers-color-scheme: dark)').matches || false;
    const isDark = preference === 'dark' || (preference === 'system' && systemDark);

    return {
        mode: isDark ? 'dark' : 'light',
        ink: styles.getPropertyValue('--ink').trim(),
        muted: styles.getPropertyValue('--muted').trim(),
        line: styles.getPropertyValue('--line').trim(),
        surface: styles.getPropertyValue('--surface').trim(),
        chartPrimary: styles.getPropertyValue('--chart-primary').trim(),
        green: styles.getPropertyValue('--green').trim(),
        warning: styles.getPropertyValue('--warning').trim(),
        neutral: styles.getPropertyValue('--chart-neutral').trim(),
        signal: styles.getPropertyValue('--signal').trim(),
    };
}

export function createCommonChartOptions(theme, height) {
    return {
        chart: {
            background: 'transparent',
            foreColor: theme.ink,
            fontFamily: getComputedStyle(document.documentElement).fontFamily,
            height,
            parentHeightOffset: 0,
            redrawOnParentResize: true,
            redrawOnWindowResize: true,
            animations: { enabled: false },
            toolbar: { show: false },
        },
        theme: { mode: theme.mode },
        colors: [theme.neutral, theme.chartPrimary, theme.green, theme.warning, theme.signal],
        dataLabels: { enabled: false },
        grid: {
            borderColor: theme.line,
            strokeDashArray: 3,
            padding: { left: 8, right: 12, top: 0, bottom: 0 },
        },
        legend: {
            show: true,
            position: 'top',
            horizontalAlign: 'left',
            fontSize: '11px',
            labels: { colors: theme.ink },
            itemMargin: { horizontal: 10, vertical: 3 },
            markers: { width: 8, height: 8, radius: 8 },
        },
        tooltip: {
            enabled: true,
            theme: theme.mode,
            style: { fontSize: '12px' },
            y: { formatter: (value) => Number.isFinite(value) ? String(value) : '—' },
        },
        noData: {
            text: 'Belum ada data untuk ditampilkan.',
            align: 'center',
            verticalAlign: 'middle',
            style: { color: theme.muted, fontSize: '12px' },
        },
        responsive: [{
            breakpoint: 640,
            options: {
                chart: { height: Math.min(height, 280) },
                legend: { fontSize: '10px', itemMargin: { horizontal: 6, vertical: 2 } },
                grid: { padding: { left: 2, right: 4, top: 0, bottom: 0 } },
            },
        }],
    };
}
