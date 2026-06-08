<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Configuration extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'greenhouse_id',
        'high_humidity_threshold',
        'low_soil_moisture_threshold',
        'high_temperature_threshold',
        'low_temperature_threshold',
        'email_notifications',
        'disease_alerts',
        'environmental_alerts',
    ];

    protected $casts = [
        'high_humidity_threshold' => 'decimal:2',
        'low_soil_moisture_threshold' => 'decimal:2',
        'high_temperature_threshold' => 'decimal:2',
        'low_temperature_threshold' => 'decimal:2',
        'email_notifications' => 'boolean',
        'disease_alerts' => 'boolean',
        'environmental_alerts' => 'boolean',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function greenhouse()
    {
        return $this->belongsTo(Greenhouse::class);
    }
}
