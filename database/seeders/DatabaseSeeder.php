<?php

namespace Database\Seeders;

use App\Enums\JobStatus;
use App\Models\Client;
use App\Models\Job;
use App\Models\JobMeasurement;
use App\Models\JobObservation;
use App\Models\Technician;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $adminRole = Role::create(['name' => 'admin']);
        $dispatcherRole = Role::create(['name' => 'dispatcher']);
        $technicianRole = Role::create(['name' => 'technician']);

        $admin = User::factory()->create([
            'name' => 'Admin',
            'email' => 'admin@plumbing.test',
            'password' => Hash::make('password'),
        ]);
        $admin->assignRole($adminRole);

        $dispatcher = User::factory()->create([
            'name' => 'Dispatcher',
        ]);
        $dispatcher->assignRole($dispatcherRole);

        $jobStatuses = [
            JobStatus::Draft,
            JobStatus::Scheduled,
            JobStatus::InProgress,
        ];

        User::factory(3)->create()->each(function (User $user) use ($technicianRole, $admin, $jobStatuses) {
            $user->assignRole($technicianRole);

            $technician = Technician::factory()->create(['user_id' => $user->id]);

            Client::factory(5)->create(['created_by' => $admin->id])->each(function (Client $client) use ($technician, $jobStatuses) {
                Job::factory(3)->create([
                    'client_id' => $client->id,
                    'technician_id' => $technician->id,
                    'status' => fake()->randomElement($jobStatuses),
                ])->each(function (Job $job) {
                    JobMeasurement::factory(fake()->numberBetween(2, 3))->create(['job_id' => $job->id]);
                    JobObservation::factory(fake()->numberBetween(1, 2))->create(['job_id' => $job->id]);
                });
            });
        });
    }
}
