<?php

namespace App\Domain\Intake\Data;

use App\Enums\JobType;
use Spatie\LaravelData\Attributes\Validation\Enum;
use Spatie\LaravelData\Attributes\Validation\IntegerType;
use Spatie\LaravelData\Attributes\Validation\Min;
use Spatie\LaravelData\Attributes\Validation\Required;
use Spatie\LaravelData\Data;
use Spatie\LaravelData\Optional;

class JobData extends Data
{
    public function __construct(
        #[Required, Enum(JobType::class)]
        public readonly JobType $type,

        public readonly string|Optional $start_date,

        #[IntegerType, Min(1)]
        public readonly int|Optional $duration_days,

        #[IntegerType, Min(0)]
        public readonly int|Optional $budget,

        public readonly string|Optional $notes,
    ) {}
}
