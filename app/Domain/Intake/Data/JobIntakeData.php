<?php

namespace App\Domain\Intake\Data;

use Spatie\LaravelData\Attributes\Validation\Required;
use Spatie\LaravelData\Data;
use Spatie\LaravelData\Optional;

class JobIntakeData extends Data
{
    public function __construct(
        #[Required]
        public readonly string $whatsapp_number,

        #[Required]
        public readonly ClientData $client,

        #[Required]
        public readonly JobData $job,

        /** @var array<string, mixed> */
        public readonly array $raw_payload,

        public readonly string|Optional $session_id,
    ) {}
}
