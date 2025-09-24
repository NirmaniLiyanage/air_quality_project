<?php

namespace App\Livewire\Reports;

use App\Exports\AqiStatusExport;
use App\Models\WeatherStatus;
use Livewire\Component;
use Livewire\WithPagination;
use Maatwebsite\Excel\Facades\Excel;

class AqiStatusTable extends Component
{
    use WithPagination;

    public $perPage = 10;
    public $from;
    public $to;
    public $hasResult = false;

    public function search()
    {
        $this->hasResult = true;
        $this->resetPage();
    }

    public function resetFilters()
    {
        $this->from = null;
        $this->to = null;
        $this->hasResult = false;
        $this->resetPage();
    }

    public function export()
    {
        return Excel::download(
            new AqiStatusExport($this->from, $this->to),
            'aqi_status_report.xlsx'
        );
    }

    public function render()
    {
        $data = WeatherStatus::with('device')
            ->when($this->from, fn($q) => $q->whereDate('recorded_at', '>=', $this->from))
            ->when($this->to, fn($q) => $q->whereDate('recorded_at', '<=', $this->to))
            ->latest('recorded_at')
            ->get();

        $this->hasResult = $data->isNotEmpty();

        return view('livewire.reports.aqi-status-table', [
            'statuses' => $data,
        ]);
    }
}
