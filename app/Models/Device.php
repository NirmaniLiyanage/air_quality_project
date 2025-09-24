<?php

namespace App\Models;

use App\Enums\DeviceStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Device extends Model
{
    use HasFactory;

    protected $fillable = [
        'code',
        'location_name',
        'ip_address',
        'lat',
        'lng',
        'status',
    ];

    protected $casts = [
        'status' => DeviceStatus::class,
    ];

    public function sensorReadings()
    {
        return $this->hasMany(SensorReading::class);
    }

    public function weatherStatuses()
    {
        return $this->hasMany(WeatherStatus::class);
    }

    public function responsibleUsers()
    {
        return $this->belongsToMany(User::class, 'device_user')->withTimestamps();
    }

    public function latestStatus()
    {
        return $this->hasOne(\App\Models\WeatherStatus::class, 'device_id')
            ->latestOfMany('recorded_at');
    }
}
