<?php

namespace App\Livewire\Charts;

use App\Models\SensorReading;
use Livewire\Component;
use Livewire\WithDispatchesBrowserEvents;
use Livewire\Attributes\On; // optional, if you're using @on


class SensorTemperatureChart extends Component
{

   public $from;
    public $to;
    public $limit = 20;

    public $labels = [];
    public $data = [];

    public function mount()
    {
        $this->loadChart();
    }

    public function updated($property)
    {
        if (in_array($property, ['from', 'to', 'limit'])) {
            $this->loadChart();
        }
    }

    public function loadChart()
    {
        $query = SensorReading::query()
            ->when($this->from, fn($q) => $q->whereDate('recorded_at', '>=', $this->from))
            ->when($this->to, fn($q) => $q->whereDate('recorded_at', '<=', $this->to))
            ->orderBy('recorded_at', 'desc')
            ->limit($this->limit)
            ->get()
            ->reverse(); // chronological order

        $this->labels = $query->pluck('recorded_at')->map(fn($d) => $d->format('d M H:i'))->toArray();
        $this->data = $query->pluck('temperature')->toArray();

        $this->dispatch('chart-data-updated', [
            'labels' => $this->labels,
            'data' => $this->data,
        ]);
    }

    public function render()
    {
        return view('livewire.charts.sensor-temperature-chart');
    }
}
