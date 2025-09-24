<?php

namespace App\Models;

use App\Enums\WeatherStatusEnum;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WeatherStatus extends Model
{
    use HasFactory;

    protected $fillable = [
        'device_id',
        'temperature_status',
        'temperature_avg',
        'humidity_status',
        'humidity_avg',
        'pm2_5_status',
        'pm2_5_avg',
        'co_status',
        'co_avg',
        'methane_status',
        'methane_avg',
        'sound_status',
        'sound_avg',
        'multiple_gas_avg',
        'multiple_gas_status',
        'overall_status',
        'reference_data',
        'recorded_at',
        'pm2_5_aqi',
        'co_aqi',
        'overall_aqi',
    ];

    protected $casts = [
        'temperature_status' => WeatherStatusEnum::class,
        'humidity_status' => WeatherStatusEnum::class,
        'pm2_5_status' => WeatherStatusEnum::class,
        'co_status' => WeatherStatusEnum::class,
        'methane_status' => WeatherStatusEnum::class,
        'sound_status' => WeatherStatusEnum::class,
        'overall_status' => WeatherStatusEnum::class,
        'reference_data' => 'array',
        'recorded_at' => 'datetime',
    ];

    // Relationship: This status belongs to a device
    public function device()
    {
        return $this->belongsTo(Device::class);
    }

}
