<?php

namespace Database\Seeders;

use App\Models\Team;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Gawa tayo ng test user para makapag-login ka (skip if exists)
        User::firstOrCreate(
            ['email' => 'test@example.com'],
            [
                'name' => 'F1 Fan',
                'password' => bcrypt('password'),
            ]
        );

        $this->call(TeamSeeder::class);
    }
}
