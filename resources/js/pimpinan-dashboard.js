import Chart from 'chart.js/auto';

const payload = window.executiveDashboard;

if (payload) {
    Chart.defaults.font.family = "'Instrument Sans', ui-sans-serif, system-ui, sans-serif";
    Chart.defaults.color = '#64748b';

    const grid = { color: 'rgba(148, 163, 184, 0.16)' };
    const commonPlugins = {
        legend: {
            position: 'bottom',
            labels: { usePointStyle: true, pointStyle: 'rectRounded', padding: 18 },
        },
    };

    new Chart(document.getElementById('attendanceChart'), {
        type: 'bar',
        data: {
            labels: payload.attendance.labels,
            datasets: [
                { label: 'Hadir', data: payload.attendance.hadir, backgroundColor: '#b4233b', borderRadius: 5, maxBarThickness: 34 },
                { label: 'Terlambat', data: payload.attendance.terlambat, backgroundColor: '#f3a8ad', borderRadius: 5, maxBarThickness: 34 },
            ],
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: commonPlugins,
            scales: {
                y: { beginAtZero: true, max: 100, grid, ticks: { callback: (value) => `${value}%` } },
                x: { grid: { display: false } },
            },
        },
    });

    const turnoverValueLabels = {
        id: 'turnoverValueLabels',
        afterDatasetsDraw(chart) {
            const { ctx } = chart;

            ctx.save();
            ctx.fillStyle = '#475569';
            ctx.font = '10px Instrument Sans, sans-serif';
            ctx.textBaseline = 'middle';

            chart.data.datasets.forEach((dataset, datasetIndex) => {
                const meta = chart.getDatasetMeta(datasetIndex);

                meta.data.forEach((bar, index) => {
                    const value = dataset.data[index];
                    ctx.textAlign = value === 0 ? 'left' : 'right';
                    ctx.fillText(String(value), value === 0 ? bar.base + 3 : bar.x - 4, bar.y);
                });
            });

            ctx.restore();
        },
    };

    new Chart(document.getElementById('turnoverChart'), {
        type: 'bar',
        data: {
            labels: payload.turnover.labels,
            datasets: payload.turnover.datasets.map((dataset, index) => ({
                ...dataset,
                backgroundColor: ['#8174e8', '#f29a9d', '#42bdc8'][index],
                borderRadius: 0,
                barThickness: 5,
                categoryPercentage: 0.82,
                barPercentage: 0.9,
            })),
        },
        plugins: [turnoverValueLabels],
        options: {
            indexAxis: 'y',
            responsive: true,
            maintainAspectRatio: false,
            layout: { padding: { right: 8 } },
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: {
                        usePointStyle: true,
                        pointStyle: 'rect',
                        boxWidth: 8,
                        boxHeight: 8,
                        padding: 18,
                    },
                },
                tooltip: {
                    callbacks: {
                        label: (context) => `${context.dataset.label}: ${context.raw} karyawan resign`,
                    },
                },
            },
            scales: {
                x: {
                    beginAtZero: true,
                    position: 'top',
                    suggestedMax: 2,
                    grid,
                    ticks: { stepSize: 1, precision: 0 },
                    title: { display: true, text: 'Jumlah Karyawan Resign' },
                },
                y: {
                    grid: { color: 'rgba(148, 163, 184, 0.14)', borderDash: [2, 2] },
                    ticks: { autoSkip: false },
                },
            },
        },
    });

    const colors = ['#8b7bd8', '#e99b9f', '#50bfca', '#e5b95a', '#b4233b'];
    new Chart(document.getElementById('performanceChart'), {
        type: 'line',
        data: {
            labels: payload.performance.labels,
            datasets: payload.performance.datasets.map((dataset, index) => ({
                ...dataset,
                borderColor: colors[index % colors.length],
                backgroundColor: colors[index % colors.length],
                pointBackgroundColor: '#fff',
                pointBorderWidth: 2,
                pointRadius: 3,
                tension: 0.25,
                spanGaps: false,
            })),
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: commonPlugins,
            scales: {
                y: { beginAtZero: true, max: 100, grid },
                x: { grid: { display: false } },
            },
        },
    });
}
