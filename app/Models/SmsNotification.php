<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SmsNotification extends Model
{
     use HasFactory;

    protected $fillable = [
        'user_id',
        'weather_status_id',
        'notify',
    ];

    protected $casts = [
        'notify' => 'boolean',
    ];

    // Relationships
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function weatherStatus()
    {
        return $this->belongsTo(WeatherStatus::class);
    }
}
