/**
 * Chart.js Helper Functions - دوال مساعدة للرسوم البيانية
 * يتطلب Chart.js CDN في الصفحة
 */

/**
 * رسم بياني دائري (Doughnut)
 */
function createDoughnutChart(canvasId, labels, data, colors) {
    const ctx = document.getElementById(canvasId);
    if (!ctx) return null;

    const isDark = document.body.classList.contains('dark-mode');

    return new Chart(ctx, {
        type: 'doughnut',
        data: {
            labels: labels,
            datasets: [{
                data: data,
                backgroundColor: colors || [
                    '#6366f1', '#06b6d4', '#10b981', '#f59e0b', '#ef4444', '#8b5cf6'
                ],
                borderWidth: 2,
                borderColor: isDark ? '#1e293b' : '#fff'
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: {
                        color: isDark ? '#94a3b8' : '#4b5563',
                        padding: 15,
                        font: { family: 'Cairo', size: 12 }
                    }
                }
            },
            cutout: '65%'
        }
    });
}

/**
 * رسم بياني أعمدة (Bar)
 */
function createBarChart(canvasId, labels, datasets, options) {
    const ctx = document.getElementById(canvasId);
    if (!ctx) return null;

    const isDark = document.body.classList.contains('dark-mode');
    const defaultColors = ['#6366f1', '#06b6d4', '#10b981', '#f59e0b', '#ef4444'];

    const chartDatasets = datasets.map(function (ds, i) {
        return {
            label: ds.label,
            data: ds.data,
            backgroundColor: ds.color || defaultColors[i % defaultColors.length],
            borderRadius: 6,
            borderSkipped: false,
        };
    });

    return new Chart(ctx, {
        type: 'bar',
        data: { labels: labels, datasets: chartDatasets },
        options: Object.assign({
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    labels: {
                        color: isDark ? '#94a3b8' : '#4b5563',
                        font: { family: 'Cairo', size: 12 }
                    }
                }
            },
            scales: {
                x: {
                    grid: { color: isDark ? '#334155' : '#e5e7eb' },
                    ticks: { color: isDark ? '#94a3b8' : '#6b7280', font: { family: 'Cairo' } }
                },
                y: {
                    grid: { color: isDark ? '#334155' : '#e5e7eb' },
                    ticks: { color: isDark ? '#94a3b8' : '#6b7280', font: { family: 'Cairo' } },
                    beginAtZero: true
                }
            }
        }, options || {})
    });
}

/**
 * رسم بياني خطي (Line)
 */
function createLineChart(canvasId, labels, datasets, options) {
    const ctx = document.getElementById(canvasId);
    if (!ctx) return null;

    const isDark = document.body.classList.contains('dark-mode');
    const defaultColors = ['#6366f1', '#06b6d4', '#10b981', '#f59e0b'];

    const chartDatasets = datasets.map(function (ds, i) {
        const color = ds.color || defaultColors[i % defaultColors.length];
        return {
            label: ds.label,
            data: ds.data,
            borderColor: color,
            backgroundColor: color + '20',
            fill: true,
            tension: 0.4,
            pointBackgroundColor: color,
            pointBorderColor: isDark ? '#1e293b' : '#fff',
            pointBorderWidth: 2,
            pointRadius: 4,
        };
    });

    return new Chart(ctx, {
        type: 'line',
        data: { labels: labels, datasets: chartDatasets },
        options: Object.assign({
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    labels: {
                        color: isDark ? '#94a3b8' : '#4b5563',
                        font: { family: 'Cairo', size: 12 }
                    }
                }
            },
            scales: {
                x: {
                    grid: { color: isDark ? '#334155' : '#e5e7eb' },
                    ticks: { color: isDark ? '#94a3b8' : '#6b7280', font: { family: 'Cairo' } }
                },
                y: {
                    grid: { color: isDark ? '#334155' : '#e5e7eb' },
                    ticks: { color: isDark ? '#94a3b8' : '#6b7280', font: { family: 'Cairo' } },
                    beginAtZero: true
                }
            }
        }, options || {})
    });
}
