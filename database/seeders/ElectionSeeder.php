<?php

namespace Database\Seeders;

use App\Models\Candidate;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class ElectionSeeder extends Seeder
{
    /**
     * Seed admin user and sample candidates for e-voting.
     */
    public function run(): void
    {
        User::firstOrCreate(
            ['email' => 'admin@evoting.test'],
            [
                'name' => 'Administrator',
                'password' => Hash::make('password'),
                'role' => User::ROLE_ADMIN,
            ]
        );

        User::firstOrCreate(
            ['email' => 'voter@evoting.test'],
            [
                'name' => 'Demo Voter',
                'password' => Hash::make('password'),
                'role' => User::ROLE_VOTER,
            ]
        );

        $candidates = [
            ['name' => 'Alice Johnson', 'party' => 'Progress Party', 'description' => 'Focused on education and healthcare.'],
            ['name' => 'Bob Smith', 'party' => 'Unity Party', 'description' => 'Economic growth and infrastructure.'],
            ['name' => 'Carol Williams', 'party' => 'Green Alliance', 'description' => 'Environment and sustainability.'],
        ];

        foreach ($candidates as $data) {
            Candidate::firstOrCreate(
                ['name' => $data['name']],
                $data
            );
        }
    }
}
