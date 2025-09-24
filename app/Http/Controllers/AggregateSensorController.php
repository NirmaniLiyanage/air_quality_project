<?php

namespace App\Http\Controllers;

use App\Enums\WeatherStatusEnum;
use App\Events\WeatherStatusBatchCreated;
use App\Helpers\AqiHelper;
use App\Models\WeatherStatus;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class AggregateSensorController extends Controller
{
    /**
     * Run the 5-minute aggregation window via HTTP.
     * Optional query: ?minutes=5 (default 5)
     */
    public function scheduleRun (Request $request)
    {

        $now = Carbon::now('Asia/Colombo')->startOfMinute();
        $start = $now->copy()->subHour();   // subtract 1 hour
        $end = $now;

        Log::info("Aggregating sensor readings between $start and $end (via controller)");

        $sensorReadings = DB::table('sensor_readings')
            ->select(
                'device_id',
                DB::raw('AVG(co) as co_avg'),
                DB::raw('AVG(methane) as methane_avg'),
                DB::raw('AVG(sound) as sound_avg'),
                DB::raw('AVG(temperature) as temperature_avg'),
                DB::raw('AVG(humidity) as humidity_avg'),
                DB::raw('AVG(pm2_5) as pm2_5_avg'),
                DB::raw('AVG(multiple_gas) as multiple_gas_avg')
            )
            ->whereBetween('recorded_at', [$start, $end])
            ->groupBy('device_id')
            ->get();

        if ($sensorReadings->isEmpty()) {
            Log::info('No sensor readings found in window.');
            return response()->json([
                'created' => 0,
                'ids' => [],
                'message' => 'No sensor readings found in window.'
            ]);
        }

        $createdIds = [];

        foreach ($sensorReadings as $data) {
            // AQI
            $coAqi = AqiHelper::calculateCoAqi((float) $data->co_avg);
            $pm25Aqi = AqiHelper::calculatePm25Aqi((float) $data->pm2_5_avg);
            $overallAqi = max($coAqi, $pm25Aqi);


            $status = WeatherStatus::create([
                'device_id' => $data->device_id,
                'recorded_at' => $start,

                'co_avg' => $data->co_avg,
                'methane_avg' => $data->methane_avg,
                'sound_avg' => $data->sound_avg,
                'temperature_avg' => $data->temperature_avg,
                'humidity_avg' => $data->humidity_avg,
                'pm2_5_avg' => $data->pm2_5_avg,
                'multiple_gas_avg' => $data->multiple_gas_avg,

                'co_status' => AqiHelper::coStatus($data->co_avg),
                'methane_status' => AqiHelper::methaneStatus($data->methane_avg),
                'sound_status' => AqiHelper::soundStatus($data->sound_avg),
                'temperature_status' => AqiHelper::temperatureStatus($data->temperature_avg),
                'humidity_status' => AqiHelper::humidityStatus($data->humidity_avg),
                'pm2_5_status' => AqiHelper::pm25Status($data->pm2_5_avg),
                'multiple_gas_status' => AqiHelper::co2Status($data->multiple_gas_avg),

                'overall_status' => $this->determineOverallStatus($data),

                'reference_data' => ['auto_aggregated' => true],

                'pm2_5_aqi' => $pm25Aqi,
                'co_aqi' => $coAqi,
                'overall_aqi' => $overallAqi,
            ]);

            $createdIds[] = $status->id;
        }

        if (!empty($createdIds)) {
            Log::info('Firing WeatherStatusBatchCreated event with IDs: ' . implode(',', $createdIds));
            event(new WeatherStatusBatchCreated($createdIds));
        }

        Log::info('WeatherStatus aggregation completed (controller).');

        return response()->json([
            'created' => count($createdIds),
            'ids' => $createdIds,
            'window' => ['start' => $start->toDateTimeString(), 'end' => $end->toDateTimeString()],
        ]);
    }

    private function determineOverallStatus($data): WeatherStatusEnum
    {
        $statuses = [
            AqiHelper::coStatus($data->co_avg),
            AqiHelper::methaneStatus($data->methane_avg),
            AqiHelper::soundStatus($data->sound_avg),
            AqiHelper::temperatureStatus($data->temperature_avg),
            AqiHelper::humidityStatus($data->humidity_avg),
            AqiHelper::pm25Status($data->pm2_5_avg),
        ];

        if (in_array(WeatherStatusEnum::BAD->value, $statuses)) {
            return WeatherStatusEnum::BAD;
        }

        if (in_array(WeatherStatusEnum::MODERATE->value, $statuses)) {
            return WeatherStatusEnum::MODERATE;
        }

        return WeatherStatusEnum::GOOD;
    }
}
