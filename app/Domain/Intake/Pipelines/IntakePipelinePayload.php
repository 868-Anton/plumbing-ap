<?php

namespace App\Domain\Intake\Pipelines;

use App\Domain\Intake\Data\JobIntakeData;
use App\Models\Client;
use App\Models\IntakeSession;
use App\Models\Job;

class IntakePipelinePayload
{
    public function __construct(
        public readonly JobIntakeData $data,
        public readonly IntakeSession $session,
        public ?Client $client = null,
        public ?Job $job = null,
    ) {}
}
