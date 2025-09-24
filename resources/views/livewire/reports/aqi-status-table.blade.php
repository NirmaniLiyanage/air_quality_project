<div class="col-xl-12">
    <div class="card mt-2">
        <div class="card-header">
            <h4 class="header-title">AQI Status Overview</h4>
            <p class="text-muted mb-0">
                Filter and export Air Quality Index (AQI) readings for PM2.5 and CO.
            </p>
        </div>

        <div class="row g-2 align-items-end mx-3">
            <div class="col-md-3">
                <label for="from" class="form-label">From Date</label>
                <input type="date" wire:model="from" class="form-control" id="from">
            </div>

            <div class="col-md-3">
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

                <div class="col-md-2">
                    <label class="form-label d-none d-md-block">&nbsp;</label>
                    <button wire:click="resetFilters" class="btn btn-outline-secondary w-100">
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
                            <th>PM2.5 AQI</th>
                            <th>CO AQI</th>
                            <th>Overall AQI</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($statuses as $item)
                            <tr>
                                <td>{{ $item->recorded_at?->format('Y-m-d H:i') }}</td>
                                <td>{{ $item->device->location_name ?? 'N/A' }}</td>
                                <td>{{ $item->pm2_5_aqi }}</td>
                                <td>{{ $item->co_aqi }}</td>
                                <td>{{ $item->overall_aqi }}</td>
                                <td><strong>{{ $item->overall_status->toString() }}</strong></td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center">No AQI data found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div> <!-- end table-responsive -->
        </div> <!-- end card-body -->
    </div> <!-- end card -->
</div> <!-- end col -->
