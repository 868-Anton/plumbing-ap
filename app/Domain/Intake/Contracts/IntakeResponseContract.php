<?php

namespace App\Domain\Intake\Contracts;

use App\Models\Client;
use App\Models\IntakeSession;
use App\Models\Job;

final class IntakeResponseContract
{
    /**
     * @param  array<string, mixed>  $canonical
     * @return array{status: string, job_id: int, client_id: int, canonical: array<string, mixed>}
     */
    public static function success(Job $job, Client $client, array $canonical): array
    {
        return [
            'status' => 'ok',
            'job_id' => $job->id,
            'client_id' => $client->id,
            'canonical' => $canonical,
        ];
    }

    /**
     * @param  array<int, array{field: string, message: string, hint: string}>  $missingFields
     * @return array{status: string, session_id: string, attempt: int, filled_fields: array<int, string>, missing_fields: array<int, array{field: string, message: string, hint: string}>}
     */
    public static function incomplete(IntakeSession $session, array $missingFields): array
    {
        $allFields = ['client.name', 'client.phone', 'client.address', 'job.type', 'job.start_date', 'job.duration_days', 'job.budget', 'job.notes'];
        $missingFieldNames = array_column($missingFields, 'field');
        $filledFields = array_values(array_diff($allFields, $missingFieldNames));

        return [
            'status' => 'incomplete',
            'session_id' => $session->session_id,
            'attempt' => $session->attempt_count,
            'filled_fields' => $filledFields,
            'missing_fields' => $missingFields,
        ];
    }
}
