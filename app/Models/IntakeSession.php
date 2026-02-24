<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class IntakeSession extends Model
{
    /** @use HasFactory<\Database\Factories\IntakeSessionFactory> */
    use HasFactory;
    protected $fillable = [
        'session_id',
        'whatsapp_number',
        'technician_id',
        'partial_data',
        'missing_fields',
        'attempt_count',
        'resolved_at',
    ];
    protected function casts(): array
    {
        return [
            'partial_data' => 'array',
            'missing_fields' => 'array',
            'resolved_at' => 'datetime',
        ];
    }
    public function technician(): BelongsTo
    {
        return $this->belongsTo(Technician::class);
    }
    public function intakes(): HasMany
    {
        return $this->hasMany(JobIntake::class);
    }

    public function isResolved(): bool
    {
        return $this->resolved_at !== null;
    }
    public function isStuck(): bool
    {
        return $this->attempt_count >= 3 && !$this->isResolved();
    }
}
