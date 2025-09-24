<div wire:poll.{{ $pollSeconds }}s>

    <style>
        .aqi-card {
            border: 1px solid #e8e8e8;
            border-radius: 14px;
            background: #fff;
            box-shadow: 0 4px 14px rgba(0, 0, 0, .06);
            padding: 14px 16px
        }

        .aqi-header {
            color: #2e7d32;
            font-weight: 700;
            font-size: 1.05rem
        }

        .aqi-time {
            color: #7a8899;
            font-size: .85rem
        }

        .aqi-grid {
            display: grid;
            grid-template-columns: 120px 1fr 120px 1fr;
            gap: 12px;
            align-items: center
        }

        @media (max-width:576px) {
            .aqi-grid {
                grid-template-columns: 1fr 1fr
            }
        }

        .aqi-box {
            border-radius: 12px;
            padding: 10px 12px;
            text-align: center
        }

        .aqi-score {
            font-size: 1.8rem;
            font-weight: 800;
            line-height: 1
        }

        .aqi-sub {
            font-size: .8rem;
            color: #4f5b67
        }

        .aqi-metric {
            display: flex;
            align-items: center;
            gap: 10px;
            border: 1px dashed #e1e6ec;
            border-radius: 12px;
            padding: 10px 12px
        }

        .aqi-metric .icon {
            font-size: 1.4rem
        }

        .aqi-metric .value {
            font-weight: 700;
            font-size: 1.25rem
        }

        /* AQI categories */
        .aqi-good {
            background: #dff7df;
            color: #106a10
        }

        .aqi-moderate {
            background: #fff3cd;
            color: #8a6d00
        }

        .aqi-usg {
            background: #ffe0b2;
            color: #8a4a00
        }

        .aqi-unhealthy {
            background: #ffd6d6;
            color: #8a1b1b
        }

        .aqi-veryun {
            background: #f3d1ff;
            color: #6b1b8a
        }

        .aqi-hazardous {
            background: #f2c6c6;
            color: #5b0a0a
        }

        .aqi-missing {
            background: #eef1f4;
            color: #5c6b7a
        }
    </style>

    <div class="row my-2">
        <h4>Latest Air Quality Index of the Locations</h4>
    </div>

    <div class="d-flex flex-wrap gap-2 align-items-end mb-3">
        <div>
            <label class="form-label mb-1">Search</label>
            <input type="text" class="form-control" placeholder="Search By location"
                wire:model.live="search">
        </div>

        <div>
            <label class="form-label mb-1">Sort</label>
            <select class="form-select" wire:model.live="sort">
                <option value="desc">High → Low AQI</option>
                <option value="asc">Low → High AQI</option>
            </select>
        </div>

    </div>

    @foreach ($devices as $device)
        @php
            $s = $device->latestStatus;
            $cls = $this->aqiClass(optional($s)->overall_aqi);
        @endphp

        <div class="aqi-card mb-3">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <div class="aqi-header">
                    {{ $device->name ?? 'Device #' . $device->id }}
                    @if (!empty($device->location_name))
                        <span class="text-secondary fw-normal"> — {{ $device->location_name }}</span>
                    @endif
                </div>
                <div class="aqi-time">
                    @if ($s?->recorded_at)
                        {{ \Carbon\Carbon::parse($s->recorded_at)->format('M d, g:i A') }}
                        ({{ $device->location_name }})
                    @else
                        No recent data
                    @endif
                </div>
            </div>

            <div class="aqi-grid">
                <div class="aqi-box {{ $cls }}">
                    <div class="aqi-score">{{ $s->overall_aqi ?? '—' }}</div>
                    <div class="aqi-sub">SL AQI</div>
                </div>

                <div class="aqi-metric">
                    <div class="icon"><i class="bi bi-circle-fill"></i></div>
                    <div>
                        <div class="small text-muted">PM2.5 μg/m³</div>
                        <div class="value">{{ isset($s) ? number_format($s->pm2_5_avg, 1) : '—' }}</div>
                    </div>
                </div>

                {{-- Temperature --}}
                @php
                    // Prefer DB column; fall back to reference_data keys if column is null
                    $tempVal =
                        $s?->temperature_avg ??
                        (data_get($s?->reference_data, 'temp_c') ??
                            (data_get($s?->reference_data, 'temperature_c') ??
                                (data_get($s?->reference_data, 'temp') ??
                                    data_get($s?->reference_data, 'temperature'))));
                @endphp
                <div class="aqi-metric">
                    <div class="icon"><i class="bi bi-thermometer-half"></i></div>
                    <div>
                        <div class="small text-muted">Temperature</div>
                        <div class="value">
                            {{ is_numeric($tempVal) ? rtrim(rtrim(number_format((float) $tempVal, 1, '.', ''), '0'), '.') . '°C' : '—' }}
                        </div>
                    </div>
                </div>

                {{-- Humidity --}}
                @php
                    // Prefer DB column; fall back to reference_data keys if column is null
                    $humVal =
                        $s?->humidity_avg ??
                        (data_get($s?->reference_data, 'humidity') ??
                            (data_get($s?->reference_data, 'hum') ??
                                data_get($s?->reference_data, 'humidity_percent')));
                @endphp
                <div class="aqi-metric">
                    <div class="icon"><i class="bi bi-droplet"></i></div>
                    <div>
                        <div class="small text-muted">Humidity</div>
                        <div class="value">
                            {{ is_numeric($humVal) ? rtrim(rtrim(number_format((float) $humVal, 1, '.', ''), '0'), '.') . ' %' : '—' }}
                        </div>
                    </div>
                </div>
            </div>

            {{-- Optional: extra row for CO / PM2.5 AQI badges --}}
            <div class="d-flex flex-wrap gap-2 mt-2 small">
                <span class="badge text-bg-light">PM2.5 AQI: <b>{{ $s->pm2_5_aqi ?? '—' }}</b></span>
                <span class="badge text-bg-light">CO AQI: <b>{{ $s->co_aqi ?? '—' }}</b></span>
            </div>
        </div>
    @endforeach

    <div class="mt-3">
        {{ $devices->links() }}
    </div>
</div>
