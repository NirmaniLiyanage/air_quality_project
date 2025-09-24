<div>
    <style>
        /* --- Lightweight styles --- */
        .forecast-wrap { max-width: 1280px; }
        .section-card { border-radius: 14px; border: 1px solid #e9ecef; background: #fff; }
        .section-head { padding: 16px 20px; border-bottom: 1px solid #eef1f4; font-weight: 700; }

        .chip-aqi { display:inline-flex; align-items:center; justify-content:center; min-width:42px; height:28px;
            border-radius:8px; font-weight:700; font-size:.9rem; }
        .chip-aqi.good { background:#E6F7E6; color:#2E7D32; }
        .chip-aqi.moderate { background:#FFF6E5; color:#D47B00; }
        .chip-aqi.usg { background:#FFF0F0; color:#B71C1C; }
        .chip-aqi.unhealthy { background:#FDE2E2; color:#9A0007; }
        .chip-aqi.verybad { background:#F5E1FF; color:#6A1B9A; }
        .chip-aqi.hazard { background:#EDE7F6; color:#4A148C; }

        .hour-scroller { overflow:auto; padding:14px 16px 6px; }
        .hour-card { min-width:108px; border-radius:12px; background:#fff; border:1px solid #eef1f4; padding:10px 10px; text-align:center; }
        .hour-time { font-weight:700; font-size:.92rem; color:#444; }
        .hour-icon { font-size:1.1rem; opacity:.8; }
        .hour-metric { font-size:.88rem; color:#555; line-height:1.15; }
        .hour-sub { font-size:.72rem; color:#8b8b8b; }

        .daily-row { display:grid; grid-template-columns:120px 80px 1fr; gap:14px; align-items:center;
            padding:10px 16px; border-top:1px solid #eef1f4; }
        .daily-left .day-name { font-weight:700; }
        .metric-icon { width:18px; text-align:center; opacity:.85; }
        .metric-line { display:flex; align-items:center; gap:8px; font-size:.92rem; color:#333; }
        .muted { color:#8b8b8b; }
    </style>

    <div class="forecast-wrap container my-4">

        {{-- Header + device picker --}}
        <div class="d-flex flex-wrap align-items-center gap-3 mb-3">
            <h3 class="col-md-6 mb-0">Device Forecast</h3>

            <div class="ms-auto d-flex align-items-center gap-2">
                <label for="device" class="mb-0 fw-semibold d-inline-block" style="min-width: 100px">Select device</label>
                <select wire:model.live="selectedDeviceId" id="device" class="form-select form-select-sm" style="min-width: 280px">
                    @foreach ($devices as $d)
                        <option value="{{ $d->id }}">{{ $d->code }} — {{ $d->location_name }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        {{-- HOURLY FORECAST (Now on left; others on right) --}}
        <div class="section-card mb-4">
            <div class="section-head">Hourly forecast</div>
            <div class="px-3 pt-1 muted">Last 24 hours</div>

            @php
                $nowHour = now()->format('Y-m-d H:00:00');
                $hourlyCol = collect($hourly);
                $nowRow = $hourlyCol->firstWhere('bucket', $nowHour);
                $otherHrs = $hourlyCol->reject(fn($r) => $r->bucket === $nowHour)->values();

                $aqiClassFn = function ($aqi) {
                    if ($aqi <= 50) return 'good';
                    if ($aqi <= 100) return 'moderate';
                    if ($aqi <= 150) return 'usg';
                    if ($aqi <= 200) return 'unhealthy';
                    if ($aqi <= 300) return 'verybad';
                    return 'hazard';
                };
            @endphp

            <div class="hour-scroller d-flex gap-3 pb-3 align-items-stretch">
                {{-- LEFT: Now --}}
                @if($nowRow)
                    @php
                        $aqi = (float) $nowRow->avg_overall_aqi;
                        $aqiClass = $aqiClassFn($aqi);
                    @endphp
                    <div class="hour-card border-2" style="border-color:#d0e7ff">
                        <div class="hour-time">Now</div>
                        <div class="my-2">
                            <span class="chip-aqi {{ $aqiClass }}">{{ number_format($aqi, 0) }}</span>
                        </div>
                        <div class="hour-icon mb-2">
                            <i class="bi bi-cloud-rain-fill"></i>
                        </div>
                        <div class="hour-metric">
                            {{ number_format($nowRow->avg_temp, 1) }}° <span class="hour-sub">temp</span>
                        </div>
                        <div class="hour-metric">
                            {{ number_format($nowRow->avg_pm2_5, 1) }} <span class="hour-sub">µg/m³ PM2.5</span>
                        </div>
                        <div class="hour-metric">
                            {{ number_format($nowRow->avg_co, 2) }} <span class="hour-sub">ppm CO</span>
                        </div>
                        <div class="hour-metric">
                            {{ number_format($nowRow->avg_hum, 0) }}% <span class="hour-sub">RH</span>
                        </div>
                    </div>
                @endif

                {{-- RIGHT: other hours --}}
                <div class="d-flex gap-3 ms-auto">
                    @forelse ($otherHrs as $row)
                        @php
                            $t   = \Carbon\Carbon::parse($row->bucket);
                            $aqi = (float) $row->avg_overall_aqi;
                            $aqiClass = $aqiClassFn($aqi);
                        @endphp

                        <div class="hour-card">
                            <div class="hour-time">{{ $t->format('H:i') }}</div>
                            <div class="my-2">
                                <span class="chip-aqi {{ $aqiClass }}">{{ number_format($aqi, 0) }}</span>
                            </div>
                            <div class="hour-icon mb-2">
                                <i class="bi bi-cloud-rain-fill"></i>
                            </div>
                            <div class="hour-metric">
                                {{ number_format($row->avg_temp, 1) }}° <span class="hour-sub">temp</span>
                            </div>
                            <div class="hour-metric">
                                {{ number_format($row->avg_pm2_5, 1) }} <span class="hour-sub">µg/m³ PM2.5</span>
                            </div>
                            <div class="hour-metric">
                                {{ number_format($row->avg_co, 2) }} <span class="hour-sub">ppm CO</span>
                            </div>
                            <div class="hour-metric">
                                {{ number_format($row->avg_hum, 0) }}% <span class="hour-sub">RH</span>
                            </div>
                        </div>
                    @empty
                        <div class="px-3 pb-3 text-muted">No data for last 24 hours.</div>
                    @endforelse
                </div>
            </div>
        </div>

        {{-- DAILY FORECAST (Today first) --}}
        <div class="section-card mb-4">
            <div class="section-head">Daily forecast</div>
            <div class="px-3 pt-1 muted">Last 7 days</div>

            @forelse ($daily as $row)
                @php
                    $d = \Carbon\Carbon::parse($row->bucket);
                    $aqi = (float) $row->avg_overall_aqi;
                    $aqiClass = $aqiClassFn($aqi);
                @endphp

                <div class="daily-row">
                    {{-- Left: day + date --}}
                    <div class="daily-left">
                        <div class="day-name">{{ $d->isToday() ? 'Today' : $d->format('D') }}</div>
                        <div class="muted">{{ $d->format('Y-m-d') }}</div>
                    </div>

                    {{-- Middle: AQI chip --}}
                    <div>
                        <span class="chip-aqi {{ $aqiClass }}">{{ number_format($aqi, 0) }}</span>
                    </div>

                    {{-- Right: metrics --}}
                    <div class="d-flex flex-wrap gap-4">
                        <div class="metric-line">
                            <span class="metric-icon"><i class="bi bi-thermometer-half"></i></span>
                            <span>{{ number_format($row->avg_temp, 1) }}°C</span>
                        </div>
                        <div class="metric-line">
                            <span class="metric-icon"><i class="bi bi-droplet-fill"></i></span>
                            <span>{{ number_format($row->avg_hum, 0) }}% RH</span>
                        </div>
                        <div class="metric-line">
                            <span class="metric-icon"><i class="bi bi-cloud-haze2-fill"></i></span>
                            <span>{{ number_format($row->avg_pm2_5, 1) }} µg/m³ PM2.5</span>
                        </div>
                        <div class="metric-line">
                            <span class="metric-icon"><i class="bi bi-wind"></i></span>
                            <span>{{ number_format($row->avg_co, 2) }} ppm CO</span>
                        </div>
                    </div>
                </div>
            @empty
                <div class="p-3 text-muted">No data for last 7 days.</div>
            @endforelse
        </div>
    </div>
</div>
