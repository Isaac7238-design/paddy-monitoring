<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Greenhouse extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'owner_id',
        'location',
        'paddy_variety',
        'planting_date',
        'cultivation_stage',
        'notes',
        'status',
    ];

    protected $casts = [
        'thresholds' => 'array',
        'planting_date' => 'date',
    ];

    public function owner()
    {
        return $this->belongsTo(User::class, 'owner_id');
    }

    public function environmentalReadings()
    {
        return $this->hasMany(EnvironmentalReading::class);
    }

    public function diagnoses()
    {
        return $this->hasMany(Diagnosis::class);
    }

    public function alerts()
    {
        return $this->hasMany(Alert::class);
    }

    public function configurations()
    {
        return $this->hasMany(Configuration::class);
    }

    public function latestEnvironmentalReading()
    {
        return $this->hasOne(EnvironmentalReading::class)->latest('recorded_at');
    }
}
