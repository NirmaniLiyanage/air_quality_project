<div>
    <!-- ✅ Filters -->

    <h3 class="my-1">Sensor Readings Chart</h3>

    <div class="mb-3 d-flex gap-3 align-items-end">

        <div>
            <label class="form-label">Device</label>
            <select class="form-select" wire:model.live="selectedDevice">
                @foreach ($devices as $device)
                    <option value="{{ $device->id }}">{{ $device->code }} - {{ $device->location_name }}</option>
                @endforeach
            </select>
        </div>

        <div>
            <label class="form-label">Start Date</label>
            <input type="date" class="form-control" wire:model.live="startDate">
        </div>

        <div>
            <label class="form-label">End Date</label>
            <input type="date" class="form-control" wire:model.live="endDate">
        </div>
    </div>

    <!-- ✅ Chart -->
    <div >
        <canvas id="myChart"></canvas>
    </div>
</div>

@assets
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
@endassets

@script
    <script>
        let chartInstance;

        function renderChart(chartData) {
            const ctx = document.getElementById('myChart');

            const labels = chartData.map(i => i.Day);
            const temperature = chartData.map(i => i.Temperature);
            const humidity = chartData.map(i => i.Humidity);
            const pm25 = chartData.map(i => i.pm2_5);
            const co = chartData.map(i => i.co);
            const methane = chartData.map(i => i.methane);
            const sound = chartData.map(i => i.sound);

            if (chartInstance) chartInstance.destroy();

            chartInstance = new Chart(ctx, {
                type: 'line',
                data: {
                    labels,
                    datasets: [{
                            label: 'Temperature (°C)',
                            data: temperature,
                            borderColor: 'red',
                            borderWidth: 2,
                            fill: false,
                            tension: 0.3
                        },
                        {
                            label: 'Humidity (%)',
                            data: humidity,
                            borderColor: 'blue',
                            borderWidth: 2,
                            fill: false,
                            tension: 0.3
                        },
                        {
                            label: 'PM2.5 (µg/m³)',
                            data: pm25,
                            borderColor: 'green',
                            borderWidth: 2,
                            fill: false,
                            tension: 0.3
                        },
                        {
                            label: 'CO (ppm)',
                            data: co,
                            borderColor: 'orange',
                            borderWidth: 2,
                            fill: false,
                            tension: 0.3
                        },
                        {
                            label: 'Methane (ppm)',
                            data: methane,
                            borderColor: 'purple',
                            borderWidth: 2,
                            fill: false,
                            tension: 0.3
                        },
                        {
                            label: 'Sound (dB)',
                            data: sound,
                            borderColor: 'black',
                            borderWidth: 2,
                            fill: false,
                            tension: 0.3
                        },
                    ]
                },
                options: {
                    responsive: true,
                    interaction: {
                        mode: 'index',
                        intersect: false
                    },
                    plugins: {
                        legend: {
                            position: 'top'
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true
                        }
                    }
                }
            });
        }

        // 1) First render using server-provided data
        renderChart(@json($chartData));

        // 2) Re-render when Livewire tells the browser
        window.addEventListener('refreshChart', (e) => {
            renderChart(e.detail.data);
        });
    </script>
@endscript
