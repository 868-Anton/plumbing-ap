<?php

namespace App\Domain\Intake\Pipes;

use App\Domain\Intake\Pipelines\IntakePipelinePayload;
use App\Models\Client;
use Closure;

class ResolveOrCreateClient
{
    public function handle(IntakePipelinePayload $payload, Closure $next): mixed
    {
        $clientData = $payload->data->client;

        $client = Client::query()
            ->where('phone', $clientData->phone)
            ->first();

        if ($client === null) {
            $client = Client::query()->create([
                'name' => $clientData->name,
                'phone' => $clientData->phone,
                'address' => $clientData->address,
            ]);
        }

        $payload->client = $client;

        return $next($payload);
    }
}
