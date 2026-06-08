<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EnvironmentalReading extends Model
{
    use HasFactory;

    protected $fillable = [
        'greenhouse_id',
        'temperature',
        'humidity',
        'soil_moisture',
        'light_intensity',
        'ph_level',
        'risk_level',
        'risk_description',
        'recorded_at',
    ];

    protected $casts = [
        'temperature'    => 'float',
        'humidity'       => 'float',
        'soil_moisture'  => 'float',
        'light_intensity'=> 'float',
        'ph_level'       => 'float',
        'recorded_at'    => 'datetime',
    ];

    public function greenhouse()
    {
        return $this->belongsTo(Greenhouse::class);
    }
}
