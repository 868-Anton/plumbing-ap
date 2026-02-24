<?php

namespace Database\Factories;

use App\Models\Job;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\JobObservation>
 */
class JobObservationFactory extends Factory
{
    /** @var array<int, array{category: string, notes: list<string>}> */
    private const CATEGORIES = [
        [
            'category' => 'site_condition',
            'notes' => [
                'Heavy corrosion found on existing supply lines.',
                'Ground is rocky, will require additional excavation time.',
                'Access to main shutoff is restricted by landscaping.',
            ],
        ],
        [
            'category' => 'materials',
            'notes' => [
                'Customer supplied fittings are non-standard size.',
                'Existing copper pipe in good condition, no full replacement needed.',
                'PVC selected over copper due to soil acidity.',
            ],
        ],
        [
            'category' => 'safety',
            'notes' => [
                'Live electrical conduit runs parallel to pipe — caution required.',
                'Asbestos wrap visible on old pipes — specialist removal needed.',
                'Unstable trench walls, shoring boards required.',
            ],
        ],
        [
            'category' => 'client_note',
            'notes' => [
                'Client requests work be completed before 3 PM each day.',
                'Client allergic to dust — wet-cutting method preferred.',
                'Client away on Friday; neighbour will provide access.',
            ],
        ],
    ];

    public function definition(): array
    {
        $entry = fake()->randomElement(self::CATEGORIES);

        return [
            'job_id' => Job::factory(),
            'category' => $entry['category'],
            'note' => fake()->randomElement($entry['notes']),
        ];
    }
}
