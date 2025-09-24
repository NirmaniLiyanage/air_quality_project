<div class="col-xl-12" wire:init="loadChart">
    <div class="card mt-2">
        <div class="card-header">
            <h4 class="header-title">Temperature Line Chart</h4>
            <p class="text-muted mb-0">Temperature readings trend (last {{ $limit }} records)</p>
        </div>

        <div class="row g-2 align-items-end px-3 mt-2">
            <div class="col-md-3">
                <label for="from" class="form-label">From Date</label>
                <input type="date" wire:model="from" class="form-control" id="from">
            </div>
            <div class="col-md-3">
                <label for="to" class="form-label">To Date</label>
                <input type="date" wire:model="to" class="form-control" id="to">
            </div>
            <div class="col-md-3">
                <label for="limit" class="form-label">No. of Readings</label>
                <input type="number" wire:model="limit" class="form-control" min="5" step="1">
            </div>
        </div>

        <div class="card-body">
            <canvas id="temperatureChart" height="100"></canvas>

            {{-- Optional Debug Output --}}
            <pre class="mt-3">
Labels: {{ json_encode($labels) }}
Data: {{ json_encode($data) }}
            </pre>
        </div>
    </div>
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    let ctx = document.getElementById('temperatureChart').getContext('2d');

    window.tempChart = new Chart(ctx, {
        type: 'line',
        data: {
            labels: [],
            datasets: [{
                label: 'Temperature (°C)',
                data: [],
                fill: true,
                borderColor: 'rgb(75, 192, 192)',
                backgroundColor: 'rgba(75, 192, 192, 0.2)',
                tension: 0.3
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    display: true,
                    position: 'top'
                }
            },
            scales: {
                y: {
                    title: {
                        display: true,
                        text: 'Temperature (°C)'
                    }
                    // ✅ no beginAtZero — let Chart.js auto-scale
                },
                x: {
                    ticks: {
                        autoSkip: true,
                        maxTicksLimit: 10
                    }
                }
            }
        }
    });

    window.addEventListener('chart-data-updated', event => {
        if (!event.detail) return;

        const { labels, data } = event.detail;

        if (labels && data && labels.length && data.length) {
            window.tempChart.data.labels = labels;
            window.tempChart.data.datasets[0].data = data;
            window.tempChart.update();
        }
    });
</script>
@endpush
