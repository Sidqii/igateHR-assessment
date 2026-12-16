import ApexCharts from 'apexcharts';
import { createCommonChartOptions, readChartTheme } from './config.js';
import { createPageChartOptions } from './pages.js';

const instances = new Map();
let observer;
let cleanupScheduled = false;

function readPayload(element) {
    const payloadNode = element.querySelector('[data-apex-chart-payload]');
    if (!payloadNode) return { emptyMessage: 'Data grafik belum tersedia.' };

    try {
        const payload = JSON.parse(payloadNode.textContent);
        if (!Array.isArray(payload.categories) || !Array.isArray(payload.series)) {
            return { error: 'Struktur kategori atau series tidak valid.' };
        }
        if (payload.categories.length === 0 || payload.series.length === 0) {
            return { emptyMessage: 'Belum ada periode atau kategori untuk ditampilkan.' };
        }

        const series = payload.series.map((item) => {
            if (!item || typeof item.name !== 'string' || !Array.isArray(item.data)) return null;
            if (item.data.length !== payload.categories.length) return null;

            return {
                name: item.name,
                data: item.data.map((value) => {
                    if (value === null || value === '') return null;
                    const number = Number(value);
                    return Number.isFinite(number) ? number : null;
                }),
            };
        });

        if (series.some((item) => item === null)) {
            return { error: 'Panjang kategori dan data grafik tidak sesuai.' };
        }
        if (!series.some((item) => item.data.some((value) => Number.isFinite(value)))) {
            return { error: 'Nilai grafik kosong atau tidak valid.' };
        }
        return { payload: { categories: payload.categories.map(String), series } };
    } catch {
        return { error: 'Data grafik tidak dapat dibaca.' };
    }
}

function chartOptions(element, payload) {
    const theme = readChartTheme();
    const height = Number(element.dataset.chartHeight) || 250;
    const common = createCommonChartOptions(theme, height);
    const pageOptions = createPageChartOptions(element, payload, common);
    if (pageOptions.emptyMessage) return { emptyMessage: pageOptions.emptyMessage };

    return {
        ...pageOptions,
        chart: { ...pageOptions.chart, height },
        series: pageOptions.series || payload.series,
    };
}

function showEmptyState(element, isEmpty, emptyMessage = 'Data grafik tidak tersedia.') {
    const canvas = element.querySelector('[data-apex-chart-canvas]');
    const message = element.querySelector('[data-apex-chart-empty]');
    if (canvas) canvas.hidden = isEmpty;
    if (message) {
        message.textContent = emptyMessage;
        message.hidden = !isEmpty;
    }
}

function renderChart(element) {
    try {
        renderChartInstance(element);
    } catch (error) {
        const existing = instances.get(element);
        if (existing) {
            existing.destroy();
            instances.delete(element);
        }
        showEmptyState(element, true, 'Grafik gagal ditampilkan. Silakan muat ulang halaman.');
        console.error('ApexCharts gagal menyiapkan grafik.', element.dataset.chartId, error);
    }
}

function renderChartInstance(element) {
    const result = readPayload(element);
    const existing = instances.get(element);
    if (!result.payload) {
        if (existing) {
            existing.destroy();
            instances.delete(element);
        }
        showEmptyState(element, true, result.error || result.emptyMessage);
        if (result.error) {
            console.warn('ApexCharts melewati inisialisasi karena payload tidak valid.', element.dataset.chartId, result.error);
        }
        return;
    }

    const options = chartOptions(element, result.payload);
    if (options.emptyMessage) {
        if (existing) {
            existing.destroy();
            instances.delete(element);
        }
        showEmptyState(element, true, options.emptyMessage);
        return;
    }

    showEmptyState(element, false);
    if (existing) {
        existing.updateOptions(options, false, false, false);
        return;
    }

    const canvas = element.querySelector('[data-apex-chart-canvas]');
    if (!canvas || !canvas.isConnected) return;
    const chart = new ApexCharts(canvas, options);
    instances.set(element, chart);
    chart.render().catch((error) => {
        if (instances.get(element) === chart) instances.delete(element);
        chart.destroy();
        showEmptyState(element, true, 'Grafik gagal ditampilkan. Silakan muat ulang halaman.');
        console.error('ApexCharts gagal merender grafik.', element.dataset.chartId, error);
    });
}

export function initializeApexCharts(root = document) {
    const elements = [];
    if (root instanceof Element && root.matches('[data-apex-chart]')) elements.push(root);
    elements.push(...root.querySelectorAll?.('[data-apex-chart]') || []);
    elements.forEach(renderChart);
}

export function updateApexChartThemes() {
    instances.forEach((chart, element) => {
        try {
            const result = readPayload(element);
            if (result.payload) {
                const options = chartOptions(element, result.payload);
                if (!options.emptyMessage) chart.updateOptions(options, false, false, false);
            }
        } catch (error) {
            console.error('ApexCharts gagal memperbarui tema.', element.dataset.chartId, error);
        }
    });
}

export function destroyApexCharts(root = document) {
    instances.forEach((chart, element) => {
        if (root === document || root === element || root.contains?.(element)) {
            chart.destroy();
            instances.delete(element);
        }
    });
}

function scheduleRemovedChartCleanup() {
    if (cleanupScheduled) return;
    cleanupScheduled = true;
    queueMicrotask(() => {
        cleanupScheduled = false;
        instances.forEach((chart, element) => {
            if (!element.isConnected) {
                chart.destroy();
                instances.delete(element);
            }
        });
    });
}

export function startApexCharts() {
    initializeApexCharts();
    if (!observer) {
        observer = new MutationObserver((mutations) => {
            let payloadChanged = false;
            mutations.forEach((mutation) => {
                if (mutation.type === 'childList') {
                    if (mutation.target instanceof Element && mutation.target.matches('[data-apex-chart-payload]')) {
                        payloadChanged = true;
                    }
                    mutation.addedNodes.forEach((node) => {
                        if (node instanceof Element) initializeApexCharts(node);
                    });
                    scheduleRemovedChartCleanup();
                }
                if (mutation.type === 'characterData' && mutation.target.parentElement?.matches('[data-apex-chart-payload]')) {
                    payloadChanged = true;
                }
            });
            if (payloadChanged) initializeApexCharts();
        });
        observer.observe(document.body, { childList: true, subtree: true, characterData: true });
    }
}

document.addEventListener('app:theme-change', updateApexChartThemes);
document.addEventListener('livewire:navigating', () => destroyApexCharts());
document.addEventListener('livewire:navigated', () => startApexCharts());
