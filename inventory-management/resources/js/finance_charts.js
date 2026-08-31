import Chart from 'chart.js/auto';

const container = document.getElementById('analytics-data');

if (container) {
    const MONTHS = [
        'Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun',
        'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec',
    ];

    const monthlyTotals = JSON.parse(container.dataset.monthly || '{}');
    const categories = JSON.parse(container.dataset.categories || '[]');
    const payMethods = JSON.parse(container.dataset.paymethods || '[]');
    const year = container.dataset.year || '';

    const monthlyLabels = MONTHS.map((m, i) => `${m} ${year}`);
    const monthlyValues = MONTHS.map((_, i) => Number(monthlyTotals[i + 1] ?? 0));

    const green = '#16a34a';
    const palette = [
        '#16a34a', '#0ea5e9', '#f59e0b', '#ef4444', '#8b5cf6',
        '#14b8a6', '#f97316', '#6366f1', '#ec4899',
    ];

    const hasMonthlyData = monthlyValues.some((v) => v > 0);
    const hasCategoryData = categories.some((c) => Number(c.value) > 0);
    const hasPayMethodData = payMethods.some((m) => Number(m.value) > 0);

    if (hasMonthlyData) {
        new Chart(document.getElementById('monthly-chart'), {
            type: 'bar',
            data: {
                labels: monthlyLabels,
                datasets: [{
                    label: 'ETB',
                    data: monthlyValues,
                    backgroundColor: green,
                    borderRadius: 6,
                }],
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        callbacks: {
                            label: (ctx) => ` ${ctx.raw.toLocaleString()} ETB`,
                        },
                    },
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: { callback: (v) => v.toLocaleString() },
                    },
                },
            },
        });
    }

    if (hasCategoryData) {
        new Chart(document.getElementById('category-chart'), {
            type: 'doughnut',
            data: {
                labels: categories.map((c) => c.label),
                datasets: [{
                    data: categories.map((c) => Number(c.value)),
                    backgroundColor: categories.map((_, i) => palette[i % palette.length]),
                    borderWidth: 2,
                }],
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { position: 'right' },
                    tooltip: {
                        callbacks: {
                            label: (ctx) => {
                                const total = ctx.dataset.data.reduce((a, b) => a + b, 0);
                                const pct = total > 0 ? ((ctx.raw / total) * 100).toFixed(1) : 0;
                                return ` ${ctx.raw.toLocaleString()} ETB (${pct}%)`;
                            },
                        },
                    },
                },
            },
        });
    }

    if (hasPayMethodData) {
        new Chart(document.getElementById('paymethod-chart'), {
            type: 'bar',
            data: {
                labels: payMethods.map((m) => m.label),
                datasets: [{
                    label: 'ETB',
                    data: payMethods.map((m) => Number(m.value)),
                    backgroundColor: payMethods.map((_, i) => palette[i % palette.length]),
                    borderRadius: 6,
                }],
            },
            options: {
                indexAxis: 'y',
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        callbacks: {
                            label: (ctx) => {
                                const total = payMethods.reduce((a, m) => a + Number(m.value), 0);
                                const pct = total > 0 ? ((ctx.raw / total) * 100).toFixed(1) : 0;
                                const count = payMethods[ctx.dataIndex]?.count ?? 0;
                                return ` ${ctx.raw.toLocaleString()} ETB (${pct}%, ${count} tx)`;
                            },
                        },
                    },
                },
                scales: {
                    x: {
                        beginAtZero: true,
                        ticks: { callback: (v) => v.toLocaleString() },
                    },
                    y: {
                        grid: { display: false },
                    },
                },
            },
        });
    }

    if (!hasMonthlyData || !hasCategoryData || !hasPayMethodData) {
        const charts = [
            ['monthly-chart', hasMonthlyData],
            ['category-chart', hasCategoryData],
            ['paymethod-chart', hasPayMethodData],
        ];

        charts.forEach(([id, hasData]) => {
            if (hasData || !document.getElementById(id)) return;
            const canvas = document.getElementById(id);
            const parent = canvas.parentElement;
            canvas.style.display = 'none';
            const msg = document.createElement('p');
            msg.className = 'flex h-full items-center justify-center text-sm text-slate-500';
            msg.textContent = 'No data available for this selection.';
            parent.appendChild(msg);
        });
    }
}
