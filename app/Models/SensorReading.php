<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SensorReading extends Model
{
    /** @use HasFactory<\Database\Factories\SensorReadingFactory> */
    use HasFactory;

    use HasFactory;

    protected $fillable = [
        'temperature',
        'device_id',
        'humidity',
        'pm2_5',
        'co',
        'methane',
        'multiple_gas',
        'sound',
        'recorded_at',
    ];
    protected $casts = [
        'recorded_at' => 'datetime',
    ];

    public function device()
    {
        return $this->belongsTo(Device::class);
    }

}
