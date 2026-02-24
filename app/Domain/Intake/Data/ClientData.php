<?php

namespace App\Domain\Intake\Data;

use Spatie\LaravelData\Attributes\Validation\Required;
use Spatie\LaravelData\Data;

class ClientData extends Data
{
    public function __construct(
        #[Required]
        public readonly string $name,

        #[Required]
        public readonly string $phone,

        #[Required]
        public readonly string $address,
    ) {}
}
