<?php

namespace Database\Factories;

use App\Enums\JobStatus;
use App\Enums\JobType;
use App\Models\Client;
use App\Models\Technician;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Job>
 */
class JobFactory extends Factory
{
    public function definition(): array
    {
        return [
            'client_id' => Client::factory(),
            'technician_id' => Technician::factory(),
            'type' => fake()->randomElement(JobType::cases()),
            'status' => JobStatus::Draft,
            'start_date' => fake()->dateTimeBetween('now', '+2 months')->format('Y-m-d'),
            'duration_days' => fake()->numberBetween(1, 14),
            'budget' => fake()->numberBetween(50000, 500000),
            'notes' => fake()->optional(0.6)->sentence(),
        ];
    }

    public function confirmed(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => JobStatus::Scheduled,
        ]);
    }

    public function inProgress(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => JobStatus::InProgress,
            'start_date' => fake()->dateTimeBetween('-1 month', 'now')->format('Y-m-d'),
        ]);
    }

    public function completed(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => JobStatus::Completed,
            'start_date' => fake()->dateTimeBetween('-3 months', '-1 week')->format('Y-m-d'),
        ]);
    }
}
