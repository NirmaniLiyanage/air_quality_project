<?php

namespace App\Livewire\Sensors;

use App\Exports\WeatherStatusExport;
use App\Models\Device;
use App\Models\WeatherStatus;
use Livewire\Component;
use Livewire\WithPagination;
use Maatwebsite\Excel\Facades\Excel;

class AnalysedSensorDataTable extends Component
{
    use WithPagination;

       public $from;
    public $to;
    public $hasResult = false;
    public $perPage = 10;

    // ✅ NEW
    public $deviceId = '';
    public $devices = [];

    protected $queryString = ['from', 'to', 'deviceId', 'perPage', 'page'];

    public function mount()
    {
        // preload devices for dropdown (only id, code, location)
        $this->devices = Device::orderBy('code')
            ->get(['id', 'code', 'location_name'])
            ->toArray();
    }

    // reset pagination when filters change
    public function updatingFrom() { $this->resetPage(); }
    public function updatingTo() { $this->resetPage(); }
    public function updatingDeviceId() { $this->resetPage(); }
    public function updatingPerPage() { $this->resetPage(); }

    public function search()
    {
        $this->hasResult = true;
        $this->resetPage();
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
        return Excel::download(
            // ✅ pass the device id along
            new WeatherStatusExport($this->from, $this->to, $this->deviceId),
            'weather_status_report.xlsx'
        );
    }

    public function render()
    {
        $weatherStatuses = WeatherStatus::with('device')
            ->when($this->from, fn($q) => $q->whereDate('recorded_at', '>=', $this->from))
            ->when($this->to, fn($q) => $q->whereDate('recorded_at', '<=', $this->to))
            ->when($this->deviceId, fn($q) => $q->where('device_id', $this->deviceId))
            ->latest('recorded_at')
            ->get(); // ✅ use pagination


        $this->hasResult = $weatherStatuses->isNotEmpty();

        return view('livewire.sensors.analysed-sensor-data-table', [
            'weatherStatuses' => $weatherStatuses,
        ]);
    }
}
