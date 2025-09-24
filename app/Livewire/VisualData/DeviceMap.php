<?php

namespace App\Livewire\VisualData;

use App\Models\Device;
use App\Models\SensorReading;
use Illuminate\Database\Eloquent\Collection;
use Livewire\Component;

class DeviceMap extends Component
{
    public $devices = [];

    public function mount()
    {
        // Get all devices with their latest weather status
        $this->devices = Device::with([
            'weatherStatuses' => function ($query) {
                $query->latest('recorded_at')->limit(1);
            }
        ])
            ->whereNotNull('lat')
            ->whereNotNull('lng')
            ->get()
            ->map(function ($device) {
                $latestStatus = $device->weatherStatuses->first();

                return [
                    'lat' => (float) $device->lat,
                    'lng' => (float) $device->lng,
                    'location' => $device->location_name,
                    'code' => $device->code,
                    'overall_aqi' => isset($latestStatus?->overall_aqi) ? round($latestStatus->overall_aqi, 2) : 'N/A',
                    'temperature_avg' => isset($latestStatus?->temperature_avg) ? round($latestStatus->temperature_avg, 2) : 'N/A',
                    'humidity_avg' => isset($latestStatus?->humidity_avg) ? round($latestStatus->humidity_avg, 2) : 'N/A',
                    'pm2_5_avg' => isset($latestStatus?->pm2_5_avg) ? round($latestStatus->pm2_5_avg, 2) : 'N/A',
                    'avg_co' => isset($latestStatus?->co_avg) ? round($latestStatus->co_avg, 2) : 'N/A',
                    'avg_methane' => isset($latestStatus?->methane_avg) ? round($latestStatus->methane_avg, 2) : 'N/A',
                    'avg_sound' => isset($latestStatus?->sound_avg) ? round($latestStatus->sound_avg, 2) : 'N/A',
                    'overall' => $latestStatus?->overall_status?->toString() ?? 'Unknown',
                    'recorded_at' => $latestStatus?->recorded_at?->format('Y-m-d H:i:s') ?? 'No data',
                ];
            })
            ->toArray();
    }

    public function render()
    {
        return view('livewire.visual-data.device-map');
    }
}
