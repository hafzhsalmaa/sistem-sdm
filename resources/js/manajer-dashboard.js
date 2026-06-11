import Chart from 'chart.js/auto';

const payload = window.managerDashboard;

if (payload) {
    Chart.defaults.font.family = "'Instrument Sans', ui-sans-serif, system-ui, sans-serif";
    Chart.defaults.color = '#64748b';

    new Chart(document.getElementById('managerPerformanceChart'), {
        type: 'bar',
        data: {
            labels: payload.labels,
            datasets: [{
                label: 'Nilai Kinerja',
                data: payload.values,
                backgroundColor: payload.values.map((value) => value >= 90 ? '#9f1239' : '#f3a8b5'),
                borderRadius: 7,
                maxBarThickness: 42,
            }],
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false },
                tooltip: {
                    callbacks: {
                        label: (context) => `Nilai: ${context.raw}`,
                    },
                },
            },
            scales: {
                y: {
                    beginAtZero: true,
                    max: 100,
                    grid: { color: 'rgba(148, 163, 184, 0.16)' },
                },
                x: {
                    grid: { display: false },
                    ticks: { maxRotation: 35, minRotation: 0 },
                },
            },
        },
    });
}
