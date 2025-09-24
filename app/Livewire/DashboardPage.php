<?php

namespace App\Livewire;

use App\Models\Device;
use Livewire\Component;
use Livewire\WithPagination;

class DashboardPage extends Component
{
    use WithPagination;

    public string $search = '';
    public $minAqi = null;        // filter by minimum overall AQI
    public string $sort = 'desc';       // desc|asc by overall_aqi
    public int $perPage = 12;           // cards per page
    public int $pollSeconds = 30;       // auto-refresh

    protected $queryString = ['search', 'minAqi', 'sort', 'page'];

    public function aqiClass(?int $aqi): string
    {
        if ($aqi === null)
            return 'aqi-missing';
        if ($aqi <= 50)
            return 'aqi-good';
        if ($aqi <= 100)
            return 'aqi-moderate';
        if ($aqi <= 150)
            return 'aqi-usg';
        if ($aqi <= 200)
            return 'aqi-unhealthy';
        if ($aqi <= 300)
            return 'aqi-veryun';
        return 'aqi-hazardous';
    }

    public function render()
    {
        // Grab each device with its latest status (single row per device)
        $devices = Device::query()
            ->with([
                'latestStatus' => function ($q) {
                    // simplest and safest: grab all columns from the base table
                    $q->select('weather_statuses.*');
                    // If you prefer a subset, ALWAYS prefix with the table name:
                    // $q->select([
                    //   'weather_statuses.id',
                    //   'weather_statuses.device_id',
                    //   'weather_statuses.temperature_avg',
                    //   'weather_statuses.humidity_avg',
                    //   'weather_statuses.pm2_5_avg',
                    //   'weather_statuses.pm2_5_aqi',
                    //   'weather_statuses.co_avg',
                    //   'weather_statuses.co_aqi',
                    //   'weather_statuses.overall_aqi',
                    //   'weather_statuses.overall_status',
                    //   'weather_statuses.reference_data',
                    //   'weather_statuses.recorded_at',
                    // ]);
                }
            ])
            ->when($this->search, function ($q) {
                $term = "%{$this->search}%";
                $q->where(function ($qq) use ($term) {
                    $qq
                        ->Where('code', 'like', $term)
                        ->orWhere('location_name', 'like', $term);
                });
            })
            ->get()
            ->sortBy(
                fn($d) => optional($d->latestStatus)->overall_aqi ?? -1,
                SORT_REGULAR,
                $this->sort === 'desc'   // true = descending
            )
            ->values();

        // Manual pagination for collection
        $page = request('page', 1);
        $items = $devices->values();
        $paginated = new \Illuminate\Pagination\LengthAwarePaginator(
            $items->forPage($page, $this->perPage),
            $items->count(),
            $this->perPage,
            $page,
            ['path' => request()->url(), 'query' => request()->query()]
        );

        return view('livewire.dashboard-page', [
            'devices' => $paginated,
        ]);
    }
}
