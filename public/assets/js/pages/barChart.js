let barChartInstance;

function loadChart(filter = 'month') {
    $.get('{{ route("dashboard.chart-data") }}', { filter: filter }, function(data) {
        const ctx = document.getElementById('barChart').getContext('2d');

        if (barChartInstance) barChartInstance.destroy();

        barChartInstance = new Chart(ctx, {
            type: 'bar',
            data: {
                labels: data.labels,
                datasets: [{
                    label: 'Employees',
                    data: data.values,
                    backgroundColor: '#0dddfd',
                    borderRadius: 6,
                    maxBarThickness: 50
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            stepSize: 1,      // ✅ show whole numbers
                            callback: function(value) { return Number(value); }, // remove decimals
                            font: {
                                weight: 'bold' // ✅ make y-axis text bold
                            }
                        }
                    },
                    x: {
                        grid: { display: false },
                        ticks: {
                            font: {
                                weight: 'bold' // ✅ make x-axis text bold
                            }
                        }
                    }
                },
                plugins: { legend: { display: false } }
            }
        });
    });
}
// Initial load
loadChart($('#filterSelect').val());

// Reload chart on filter change
$('#filterSelect').change(function() {
    loadChart($(this).val());
});