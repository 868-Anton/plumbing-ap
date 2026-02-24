<?php

namespace App\Domain\Intake\Pipes;

use App\Domain\Intake\Pipelines\IntakePipelinePayload;
use App\Enums\JobType;
use Closure;
use InvalidArgumentException;

class ResolveJobType
{
    public function handle(IntakePipelinePayload $payload, Closure $next): mixed
    {
        $type = $payload->data->job->type;

        if (! $type instanceof JobType) {
            throw new InvalidArgumentException(
                "Invalid job type provided. Valid values are: "
                . implode(', ', array_column(JobType::cases(), 'value'))
            );
        }

        return $next($payload);
    }
}
