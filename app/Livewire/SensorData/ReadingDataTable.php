<?php

namespace App\Livewire\SensorData;

use App\Exports\SensorReadingExport;
use App\Models\Device;
use App\Models\SensorReading;
use Livewire\Component;
use Livewire\WithPagination;
use Maatwebsite\Excel\Facades\Excel;

class ReadingDataTable extends Component
{
    use WithPagination;
       public $perPage = 10;
    public $from;
    public $to;
    public $hasResult;

    // ✅ NEW: device filter + list
    public $deviceId = '';     // empty = all devices
    public $devices = [];

    protected $queryString = ['from', 'to', 'deviceId', 'page', 'perPage'];

    public function mount()
    {
        // preload devices for the dropdown
        $this->devices = Device::query()
            ->orderBy('code')
            ->get(['id', 'code', 'location_name'])
            ->toArray();
    }

    public function updatingFrom() { $this->resetPage(); }
    public function updatingTo() { $this->resetPage(); }
    public function updatingDeviceId() { $this->resetPage(); }
    public function updatingPerPage() { $this->resetPage(); }

    public function search()
    {
        // optional button; query actually runs in render()
        $this->hasResult = true;
    }

    public function resetFilters()
    {
        $this->from = null;
        $this->to = null;
        $this->deviceId = '';
        $this->hasResult = false;
        $this->resetPage();
    }

    public function export()
    {
        $from = $this->from ?: now()->startOfMonth()->toDateString();
        $to   = $this->to   ?: now()->toDateString();

        return Excel::download(
            // ✅ pass deviceId to export too
            new SensorReadingExport($from, $to, $this->deviceId),
            'sensor_readings_report.xlsx'
        );
    }

    public function render()
    {
         $readings = SensorReading::query()
            ->with('device') // avoid N+1
            ->when($this->from, fn($q) => $q->whereDate('recorded_at', '>=', $this->from))
            ->when($this->to, fn($q)   => $q->whereDate('recorded_at', '<=', $this->to))
            ->when($this->deviceId, fn($q) => $q->where('device_id', $this->deviceId))
            ->orderByDesc('recorded_at')
            ->get();

        $this->hasResult = $readings->isNotEmpty();

        return view('livewire.sensor-data.reading-data-table', [
            'readings' => $readings,
        ]);
    }
}
