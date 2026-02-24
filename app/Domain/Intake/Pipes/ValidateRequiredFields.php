<?php

namespace App\Domain\Intake\Pipes;

use App\Domain\Intake\Exceptions\IntakeValidationException;
use App\Domain\Intake\Pipelines\IntakePipelinePayload;
use Closure;
use Spatie\LaravelData\Optional;

class ValidateRequiredFields
{
    /**
     * @var array<string, array{message: string, hint: string}>
     */
    private array $fieldMeta = [
        'client.name' => [
            'message' => 'The client name field is required.',
            'hint' => 'Ask the technician for the full name of the client.',
        ],
        'client.phone' => [
            'message' => 'The client phone field is required.',
            'hint' => "Ask the technician for the client's best contact number.",
        ],
        'client.address' => [
            'message' => 'The client address field is required.',
            'hint' => 'Ask the technician for the full service address including street and suburb.',
        ],
        'job.type' => [
            'message' => 'The job type field is required.',
            'hint' => 'Ask the technician what kind of job this is (e.g. leak repair, kitchen repipe, fixture install).',
        ],
    ];

    public function handle(IntakePipelinePayload $payload, Closure $next): mixed
    {
        $client = $payload->data->client;
        $job = $payload->data->job;

        $missingFields = [];

        if (empty($client->name)) {
            $missingFields[] = array_merge(['field' => 'client.name'], $this->fieldMeta['client.name']);
        }

        if (empty($client->phone)) {
            $missingFields[] = array_merge(['field' => 'client.phone'], $this->fieldMeta['client.phone']);
        }

        if (empty($client->address)) {
            $missingFields[] = array_merge(['field' => 'client.address'], $this->fieldMeta['client.address']);
        }

        if ($job->type instanceof Optional || ! isset($job->type)) {
            $missingFields[] = array_merge(['field' => 'job.type'], $this->fieldMeta['job.type']);
        }

        if (! empty($missingFields)) {
            throw new IntakeValidationException($missingFields);
        }

        return $next($payload);
    }
}
