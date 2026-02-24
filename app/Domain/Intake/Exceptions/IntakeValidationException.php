<?php

namespace App\Domain\Intake\Exceptions;

use RuntimeException;

class IntakeValidationException extends RuntimeException
{
    /**
     * @param array<int, array{field: string, message: string, hint: string}> $missingFields
     */
    public function __construct(public readonly array $missingFields)
    {
        parent::__construct('Intake validation failed: missing required fields.');
    }
}
