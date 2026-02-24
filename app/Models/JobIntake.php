<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;


class JobIntake extends Model
{
    /** @use HasFactory<\Database\Factories\JobIntakeFactory> */
    use HasFactory;

    protected $fillable = [
        'session_id',
        'job_id',
        'raw_payload',
        'response_status',
        'attempt_number',
    ];
    protected function casts(): array
    {
        return [
            'raw_payload' => 'array',
        ];
    }
    public function session(): BelongsTo
    {
        return $this->belongsTo(Job::class);
    }
}
