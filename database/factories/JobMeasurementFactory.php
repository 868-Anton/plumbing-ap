<?php

namespace Database\Factories;

use App\Models\Job;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\JobMeasurement>
 */
class JobMeasurementFactory extends Factory
{
    /** @var array<string, string> */
    private const MEASUREMENTS = [
        'pipe_length' => 'm',
        'pipe_diameter' => 'mm',
        'water_pressure' => 'psi',
        'flow_rate' => 'L/min',
        'trench_depth' => 'cm',
        'trench_width' => 'cm',
        'tank_capacity' => 'L',
        'valve_count' => 'units',
    ];

    public function definition(): array
    {
        $key = fake()->randomElement(array_keys(self::MEASUREMENTS));

        return [
            'job_id' => Job::factory(),
            'key' => $key,
            'value' => (string) fake()->randomFloat(1, 0.5, 200),
            'unit' => self::MEASUREMENTS[$key],
        ];
    }
}
