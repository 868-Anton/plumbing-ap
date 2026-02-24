<?php

namespace App\Domain\Intake\Pipes;

use App\Domain\Intake\Pipelines\IntakePipelinePayload;
use App\Enums\JobStatus;
use App\Models\Job;
use App\Models\Technician;
use Closure;
use Spatie\LaravelData\Optional;

class PersistJob
{
    public function handle(IntakePipelinePayload $payload, Closure $next): mixed
    {
        $jobData = $payload->data->job;
        $session = $payload->session;

        $technician = Technician::query()
            ->where('whatsapp_number', $payload->data->whatsapp_number)
            ->firstOrFail();

        $job = Job::query()->create([
            'client_id' => $payload->client->id,
            'technician_id' => $technician->id,
            'type' => $jobData->type,
            'status' => JobStatus::Draft,
            'start_date' => $jobData->start_date instanceof Optional ? null : $jobData->start_date,
            'duration_days' => $jobData->duration_days instanceof Optional ? null : $jobData->duration_days,
            'budget' => $jobData->budget instanceof Optional ? null : $jobData->budget,
            'notes' => $jobData->notes instanceof Optional ? null : $jobData->notes,
        ]);

        $session->update(['resolved_at' => now()]);

        $payload->job = $job;

        return $next($payload);
    }
}
