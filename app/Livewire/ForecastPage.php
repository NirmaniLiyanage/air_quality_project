<?php

namespace App\Livewire;

use App\Models\Device;
use App\Models\WeatherStatus;
use Livewire\Component;

class ForecastPage extends Component
{
    public $devices;
    public $selectedDeviceId;
    public $hourly = [];
    public $daily = [];

    public function mount()
    {
        $this->devices = Device::select('id', 'code', 'location_name')->orderBy('code')->get();

        if ($this->devices->isNotEmpty()) {
            $this->selectedDeviceId = $this->devices->first()->id;
            $this->loadForecast();
        }
    }

    public function updatedSelectedDeviceId()
    {
        $this->loadForecast();
    }

    public function loadForecast()
    {
        if (!$this->selectedDeviceId)
            return;

        $now = now();

        // Last 24 hours (group by hour) - ascending so hours stay chronological
        $this->hourly = WeatherStatus::query()
            ->where('device_id', $this->selectedDeviceId)
            ->where('recorded_at', '>=', $now->copy()->subHours(24))
            ->selectRaw('
                DATE_FORMAT(recorded_at, "%Y-%m-%d %H:00:00") as bucket,
                AVG(overall_aqi)       as avg_overall_aqi,
                AVG(pm2_5_avg)         as avg_pm2_5,
                AVG(co_avg)            as avg_co,
                AVG(temperature_avg)   as avg_temp,
                AVG(humidity_avg)      as avg_hum
            ')
            ->groupBy('bucket')
            ->orderByDesc('bucket') // today first
            ->get();

        // Last 7 days (group by day) - Today first
        $this->daily = WeatherStatus::query()
            ->where('device_id', $this->selectedDeviceId)
            ->where('recorded_at', '>=', $now->copy()->subDays(7))
            ->selectRaw('
                DATE(recorded_at)      as bucket,
                AVG(overall_aqi)       as avg_overall_aqi,
                AVG(pm2_5_avg)         as avg_pm2_5,
                AVG(co_avg)            as avg_co,
                AVG(temperature_avg)   as avg_temp,
                AVG(humidity_avg)      as avg_hum,
                COUNT(*)               as samples
            ')
            ->groupBy('bucket')
            ->orderByDesc('bucket') // today first
            ->get();
    }

    public function render()
    {
        return view('livewire.forecast-page');
    }
}
