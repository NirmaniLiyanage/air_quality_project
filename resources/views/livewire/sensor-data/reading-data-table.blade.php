<div class="col-xl-12">
    <div class="card mt-2">
        <div class="card-header">
            <h4 class="header-title">Sensor Readings</h4>
            <p class="text-muted mb-0">
                Sensor reading for each gas type.
            </p>
        </div>

        <div class="row g-2 align-items-end mx-3 mb-2">

            <div class="col-md-3">
                <label for="deviceId" class="form-label">Device</label>
                <select id="deviceId" class="form-select" wire:model="deviceId">
                    <option value="">All Devices</option>
                    @foreach ($this->devices as $d)
                        <option value="{{ $d['id'] }}">
                            {{ $d['code'] }} — {{ $d['location_name'] }}
                        </option>
                    @endforeach
                </select>
            </div>


            <div class="col-md-2">
                <label for="from" class="form-label">From Date</label>
                <input type="date" wire:model="from" class="form-control" id="from">
            </div>

            <div class="col-md-2">
                <label for="to" class="form-label">To Date</label>
                <input type="date" wire:model="to" class="form-control" id="to">
            </div>

            <div class="col-md-2">
                <label class="form-label d-none d-md-block">&nbsp;</label>
                <button wire:click="search" class="btn btn-primary w-100 fw-semibold">
                    <i class="fas fa-search"></i> Search
                </button>
            </div>

            @if ($hasResult)
                <div class="col-md-1">
                    <label class="form-label d-none d-md-block">&nbsp;</label>
                    <button wire:click="resetFilters" class="btn btn-danger w-100 fw-semibold">
                        <i class="fas fa-times"></i> Reset
                    </button>
                </div>

                <div class="col-md-2">
                    <label class="form-label d-none d-md-block">&nbsp;</label>
                    <button wire:click="export" class="btn btn-success w-100 fw-semibold">
                        <i class="fas fa-file-excel"></i> Export to Excel
                    </button>
                </div>
            @endif
        </div>


        <div class="card-body">
            <div class="table-responsive-sm">
                <table class="table table-sm table-centered mb-0">
                    <thead>
                        <tr>
                            <th>Recorded At</th>
                            <th>Device</th>
                            <th>Temperature (°C)</th>
                            <th>Humidity (%)</th>
                            <th>PM2.5 (µg/m³)</th>
                            <th>CO (ppm)</th>
                            <th>Methane (ppm)</th>
                            <th>Smoke (ppm)</th>
                            <th>Sound (dB)</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($readings as $reading)
                            <tr>
                                <td>{{ $reading->recorded_at?->format('Y-m-d H:i') }}</td>
                                <td>{{ $reading->device?->code }}</td>
                                <td>{{ number_format($reading->temperature, 2) }}</td>
                                <td>{{ number_format($reading->humidity, 2) }}</td>
                                <td>{{ number_format($reading->pm2_5, 2) }}</td>
                                <td>{{ number_format($reading->co, 2) }}</td>
                                <td>{{ number_format($reading->methane, 2) }}</td>
                                <td>{{ number_format($reading->multiple_gas, 2) }}</td>
                                <td>{{ number_format($reading->sound, 2) }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="text-center">No sensor readings found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div> <!-- end table-responsive-->
        </div> <!-- end card body-->
    </div> <!-- end card -->
</div><!-- end col -->
