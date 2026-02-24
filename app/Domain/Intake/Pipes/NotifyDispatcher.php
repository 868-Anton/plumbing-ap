<?php

namespace App\Domain\Intake\Pipes;

use App\Domain\Intake\Pipelines\IntakePipelinePayload;
use App\Jobs\JobIntakeCompletedJob;
use Closure;

class NotifyDispatcher
{
    public function handle(IntakePipelinePayload $payload, Closure $next): mixed
    {
        JobIntakeCompletedJob::dispatch($payload->job, $payload->client);

        return $next($payload);
    }
}
