<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Diagnosis extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'greenhouse_id',
        'image_path',
        'predicted_disease',
        'confidence',
        'all_probabilities',
        'description_en',
        'description_bm',
        'treatment_en',
        'treatment_bm',
        'severity',
        'environmental_recommendations',
        'diagnosed_at',
    ];

    protected $casts = [
        'confidence' => 'float',
        'all_probabilities' => 'json',
        'environmental_recommendations' => 'json',
        'diagnosed_at' => 'datetime',
    ];

    public function getDisplayNameAttribute(): string
    {
        $map = [
            'normal'                   => 'Healthy',
            'healthy'                  => 'Healthy',
            'blast'                    => 'Rice Blast',
            'brown_spot'               => 'Brown Spot',
            'bacterial_leaf_blight'    => 'Bacterial Leaf Blight',
            'bacterial_leaf_streak'    => 'Bacterial Leaf Streak',
            'bacterial_panicle_blight' => 'Bacterial Panicle Blight',
            'black_stem_borer'         => 'Black Stem Borer',
            'downy_mildew'             => 'Downy Mildew',
            'hispa'                    => 'Hispa',
            'leaf_roller'              => 'Leaf Roller',
            'tungro'                   => 'Tungro Virus',
            'white_stem_borer'         => 'White Stem Borer',
            'yellow_stem_borer'        => 'Yellow Stem Borer',
        ];
        return $map[$this->predicted_disease] ?? ucwords(str_replace('_', ' ', $this->predicted_disease));
    }

    public function getSeverityColorAttribute(): string
    {
        return match($this->severity) {
            'low'      => 'green',
            'medium'   => 'yellow',
            'high'     => 'red',
            'critical' => 'red',
            default    => 'gray',
        };
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function greenhouse()
    {
        return $this->belongsTo(Greenhouse::class);
    }

    public function alert()
    {
        return $this->hasOne(Alert::class);
    }
}
