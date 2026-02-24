<?php

namespace Database\Factories;

use App\Models\Technician;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\IntakeSession>
 */
class IntakeSessionFactory extends Factory
{
    /** @var list<string> */
    private const POSSIBLE_FIELDS = ['client_name', 'address', 'phone', 'job_type', 'start_date', 'budget', 'notes'];

    public function definition(): array
    {
        $missingFields = fake()->randomElements(self::POSSIBLE_FIELDS, fake()->numberBetween(1, 3));

        return [
            'session_id' => Str::uuid()->toString(),
            'whatsapp_number' => fake()->numerify('+1868#######'),
            'technician_id' => Technician::factory(),
            'partial_data' => [
                'client_name' => fake()->name(),
                'address' => fake()->streetAddress(),
            ],
            'missing_fields' => $missingFields,
            'attempt_count' => fake()->numberBetween(0, 2),
            'resolved_at' => null,
        ];
    }

    public function stuck(): static
    {
        return $this->state(fn (array $attributes) => [
            'attempt_count' => fake()->numberBetween(3, 7),
            'resolved_at' => null,
        ]);
    }

    public function resolved(): static
    {
        return $this->state(fn (array $attributes) => [
            'missing_fields' => [],
            'attempt_count' => fake()->numberBetween(1, 4),
            'resolved_at' => fake()->dateTimeBetween('-1 month', 'now'),
        ]);
    }
}
