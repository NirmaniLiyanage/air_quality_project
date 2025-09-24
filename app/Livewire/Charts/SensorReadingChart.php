<?php

namespace App\Livewire\Charts;

use App\Models\Device;
use App\Models\SensorReading;
use Illuminate\Support\Carbon;
use Livewire\Component;

class SensorReadingChart extends Component
{
    public $chartData = [];
    public $devices = [];
    public $selectedDevice = null;
    public $startDate;
    public $endDate;

    public function mount()
    {
        // ✅ Load all devices for filter dropdown
        $this->devices = Device::orderBy('code')->get();

        // ✅ Default: current month
        $this->startDate = Carbon::now()->startOfMonth()->toDateString();
        $this->endDate = Carbon::now()->endOfMonth()->toDateString();

        $this->loadData();
    }

    public function updatedSelectedDevice()
    {
        $this->loadData();
    }

    public function updatedStartDate()
    {
        $this->loadData();
    }

    public function updatedEndDate()
    {
        $this->loadData();
    }

    public function loadData()
    {
        $start = Carbon::parse($this->startDate)->startOfDay();
        $end = Carbon::parse($this->endDate)->endOfDay();

        $query = SensorReading::query()
            ->when($this->selectedDevice, fn($q) => $q->where('device_id', (int) $this->selectedDevice))
            ->whereBetween('recorded_at', [$start, $end])
            ->orderBy('recorded_at');

        $readings = $query->get();

        $groupedReadings = $readings->groupBy(fn($r) => Carbon::parse($r->recorded_at)->toDateString());

        $this->chartData = $groupedReadings->map(function ($group) {
            $day = Carbon::parse($group->first()->recorded_at)->format('Y-m-d');
            return [
                'Day' => $day,
                'Temperature' => $group->avg('temperature'),
                'Humidity' => $group->avg('humidity'),
                'pm2_5' => $group->avg('pm2_5'),
                'co' => $group->avg('co'),
                'methane' => $group->avg('methane'),
                'sound' => $group->avg('sound'),
            ];
        })->values()->toArray();

    }

    public function render()
    {
        // dd($this->chartData);
        return view('livewire.charts.sensor-reading-chart');
    }
}
