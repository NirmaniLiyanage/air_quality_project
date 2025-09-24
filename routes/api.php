<?php

use App\Http\Controllers\AggregateSensorController;
use App\Http\Controllers\SensorReadingController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::post('/sensor-reading', [SensorReadingController::class, 'store']);

Route::get('/aggregate-sensors', [AggregateSensorController::class, 'scheduleRun']);
