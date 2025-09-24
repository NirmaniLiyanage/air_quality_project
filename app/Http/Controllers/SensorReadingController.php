<?php

namespace App\Http\Controllers;

use App\Models\SensorReading;
use Illuminate\Http\Request;

class SensorReadingController extends Controller
{

    public function index(Request $request)
    {
        $search = $request->query('search');

        $readings = SensorReading::when($search, function ($query, $search) {
            return $query->where('sensor_id', 'like', "%$search%");
        })
            ->orderByDesc('recorded_at')
            ->paginate(10);

        return view('sensor-readings.index', compact('readings', 'search'));
    }

    public function store(Request $request)
    {
        // Validate incoming sensor data
        $validated = $request->validate([
            'device_id' => 'required|integer|exists:devices,id',
            'temperature' => 'nullable|numeric',
            'humidity' => 'nullable|numeric',
            'pm2_5' => 'nullable|numeric',    // GP2Y1010AU0F
            'pm10' => 'nullable|numeric',    // placeholder or future sensor
            'co' => 'nullable|numeric',    // MQ-7
            'methane' => 'nullable|numeric',    // MQ-4
            'multiple_gas' => 'nullable|numeric',    // MQ-135
            'sound' => 'nullable|numeric',    // KY-038
            'recorded_at' => 'nullable|date',
        ]);

        // Store validated data in DB
        $reading = SensorReading::create([
            'device_id' => $validated['device_id'],
            'temperature' => $validated['temperature'] ?? null,
            'humidity' => $validated['humidity'] ?? null,
            'pm2_5' => $validated['pm2_5'] ?? null,
            'pm10' => $validated['pm10'] ?? null,
            'co' => $validated['co'] ?? null,
            'methane' => $validated['methane'] ?? null,
            'multiple_gas' => $validated['multiple_gas'] ?? null,
            'sound' => $validated['sound'] ?? null,
            'recorded_at' => $validated['recorded_at'] ?? now(),
        ]);

        return response()->json([
            'message' => 'Reading stored successfully.',
            'data' => $reading,
        ], 201);
    }
}

