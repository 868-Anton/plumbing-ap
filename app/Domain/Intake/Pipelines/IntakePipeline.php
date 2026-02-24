<?php

namespace App\Domain\Intake\Pipelines;

use App\Domain\Intake\Contracts\IntakeResponseContract;
use App\Domain\Intake\Data\JobIntakeData;
use App\Domain\Intake\Exceptions\IntakeValidationException;
use App\Domain\Intake\Pipes\NotifyDispatcher;
use App\Domain\Intake\Pipes\PersistJob;
use App\Domain\Intake\Pipes\ResolveJobType;
use App\Domain\Intake\Pipes\ResolveOrCreateClient;
use App\Domain\Intake\Pipes\ValidateRequiredFields;
use App\Models\IntakeSession;
use Illuminate\Support\Facades\Pipeline;

class IntakePipeline
{
    /** @var array<int, class-string> */
    private array $pipes = [
        ValidateRequiredFields::class,
        ResolveOrCreateClient::class,
        ResolveJobType::class,
        PersistJob::class,
        NotifyDispatcher::class,
    ];

    /**
     * @return array<string, mixed>
     */
    public function run(JobIntakeData $data, IntakeSession $session): array
    {
        $payload = new IntakePipelinePayload($data, $session);

        try {
            /** @var IntakePipelinePayload $result */
            $result = Pipeline::send($payload)
                ->through($this->pipes)
                ->thenReturn();

            return IntakeResponseContract::success(
                $result->job,
                $result->client,
                $data->toArray(),
            );
        } catch (IntakeValidationException $exception) {
            $session->increment('attempt_count');
            $session->update(['missing_fields' => $exception->missingFields]);

            return IntakeResponseContract::incomplete($session->fresh(), $exception->missingFields);
        }
    }
}
