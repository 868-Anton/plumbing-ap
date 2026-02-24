<?php

namespace App\Jobs;

use App\Models\Client;
use App\Models\Job;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class JobIntakeCompletedJob implements ShouldQueue
{
    use Queueable;

    public function __construct(
        public readonly Job $job,
        public readonly Client $client,
    ) {}

    public function handle(): void
    {
        // Notify dispatcher or trigger downstream workflows.
    }
}
