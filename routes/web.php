<?php

use App\Http\Controllers\SensorReadingController;
use App\Livewire\Charts\SensorReadingChart;
use App\Livewire\DashboardPage;
use App\Livewire\Device\DeviceManager;
use App\Livewire\Device\UserManager;
use App\Livewire\ForecastPage;
use App\Livewire\Reports\AqiStatusTable;
use App\Livewire\SensorData\ReadingDataTable;
use App\Livewire\SensorReadingTable;
use App\Livewire\Sensors\AnalysedSensorDataTable;
use App\Livewire\VisualData\DeviceMap;
use App\Mail\DeviceWarningMail;
use App\Models\Device;
use App\Models\WeatherStatus;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

Route::get('/', function () {
    return redirect()->route('login');
});


// Route::middleware([
//     'auth:sanctum',
//     config('jetstream.auth_session'),
//     'verified',
// ])->group(function () {

//     Route::get('/dashboard-page', DashboardPage::class)->name('dashboard.page');
// });

Route::get('/', function () {
    return Auth::check()
        ? redirect('/device-map')
        : redirect()->route('login');
});

// Route::middleware([
//     'auth:sanctum',
//     config('jetstream.auth_session'),
//     'verified',
// ])->group(function () {
//     Route::get('/dashboard', function () {
//         return view('dashboard');
//     })->name('dashboard');
// });


Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {
    Route::get('/dashboard', DashboardPage::class)->name('dashboard');

    Route::get('/readings', ReadingDataTable::class)->name('readings');

    Route::get('/device-map', DeviceMap::class)->name('device-map');

    Route::get('/device', DeviceManager::class)->name('device');

    Route::get('/user', UserManager::class)->name('user');

    Route::get('/sensor-reading-chart', SensorReadingChart::class)->name('sensor-reading-chart');

    Route::get('/analysed-reading', AnalysedSensorDataTable::class)->name('analysed-reading');

    Route::get('/aqi-report', AqiStatusTable::class)->name('aqi-status-table');

    Route::get('/forecast', ForecastPage::class)->name('forecast.index');
});






