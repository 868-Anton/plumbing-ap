<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;


class JobMeasurement extends Model
{
    /** @use HasFactory<\Database\Factories\JobMeasurementFactory> */
    use HasFactory;

    protected $fillable = [
        'job_id',
        'key',
        'value',
        'unit',
    ];

    public function job(): BelongsTo
    {
        return $this->belongsTo(Job::class);
    }
}
