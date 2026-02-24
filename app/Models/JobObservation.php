<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;


class JobObservation extends Model
{
    /** @use HasFactory<\Database\Factories\JobObservationFactory> */
    use HasFactory;

    protected $fillable = [
        'job_id',
        'category',
        'note',
    ];

    public function job(): BelongsTo
    {
        return $this->belongsTo(Job::class);
    }
}
