<div class="col-xl-12">
    <div class="card mt-2">
        <div class="card-header">
            <h4 class="header-title">Analysed Sensor Readings</h4>
            <p class="text-muted mb-0">
                Analysed environmental conditions recorded per device.
            </p>
        </div>

        <div class="row g-2 align-items-end mx-3">

            <div class="col-md-3">
                <label for="deviceId" class="form-label">Device</label>
                <select id="deviceId" class="form-select" wire:model="deviceId">
                    <option value="">All Devices</option>
                    @foreach ($this->devices as $d)
                        <option value="{{ $d['id'] }}">{{ $d['code'] }} — {{ $d['location_name'] }}</option>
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
                <button wire:click="search" class="btn btn-primary w-100">
                    <i class="fas fa-search"></i> Search
                </button>
            </div>

            @if ($hasResult)
                <div class="col-md-2">
                    <label class="form-label d-none d-md-block">&nbsp;</label>
                    <button wire:click="export" class="btn btn-success w-100">
                        <i class="fas fa-file-excel"></i> Export
                    </button>
                </div>

                <div class="col-md-1">
                    <label class="form-label d-none d-md-block">&nbsp;</label>
                    <button wire:click="resetFilters"
                        class="btn btn-outline-secondary bg-opacity-10 btn-danger text-white w-100">
                        <i class="fas fa-times"></i> Reset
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
                            <th>Temperature</th>
                            <th>Humidity</th>
                            <th>PM2.5</th>
                            <th>CO</th>
                            <th>Methane</th>
                            <th>Sound</th>
                            <th>Overall</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($weatherStatuses as $status)
                            <tr>
                                <td>{{ $status->recorded_at?->format('Y-m-d H:i') }}</td>
                                <td>{{ $status->device->location_name ?? 'N/A' }}</td>
                                <td>{{ number_format($status->temperature_avg, 2) }}
                                </td>
                                <td>{{ number_format($status->humidity_avg, 2) }}
                                </td>
                                <td>{{ number_format($status->pm2_5_avg, 2) }}
                                </td>
                                <td>{{ number_format($status->co_avg, 2) }} </td>
                                <td>{{ number_format($status->methane_avg, 2) }}
                                </td>
                                <td>{{ number_format($status->sound_avg, 2) }}
                                </td>
                                <td><strong>{{ $status->overall_status->toString() }}</strong></td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="text-center">No analysed data found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div> <!-- end table-responsive -->
        </div> <!-- end card-body -->


    </div> <!-- end card -->
</div> <!-- end col -->
