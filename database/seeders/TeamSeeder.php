<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Team;

class TeamSeeder extends Seeder
{
    public function run(): void
    {
        Team::truncate();

        $teams = [
            ['name' => 'McLaren', 'livery_image_path' => 'liveries/mclaren.jpg'],
            ['name' => 'Ferrari', 'livery_image_path' => 'liveries/ferrari.jpg'],
            ['name' => 'Red Bull Racing', 'livery_image_path' => 'liveries/red_bull_racing.jpg'],
            ['name' => 'Mercedes', 'livery_image_path' => 'liveries/mercedes.jpg'],
            ['name' => 'Aston Martin', 'livery_image_path' => 'liveries/aston_martin.jpg'],
            ['name' => 'Alpine', 'livery_image_path' => 'liveries/alpine.jpg'],
            ['name' => 'Haas', 'livery_image_path' => 'liveries/haas.jpg'],
            ['name' => 'Racing Bulls', 'livery_image_path' => 'liveries/racing_bulls.jpg'],
            ['name' => 'Williams', 'livery_image_path' => 'liveries/williams.jpg'],
            ['name' => 'Audi', 'livery_image_path' => 'liveries/audi.jpg'],
            ['name' => 'Cadillac', 'livery_image_path' => 'liveries/cadillac.jpg'],
        ];

        foreach ($teams as $team) {
            $teamModel = Team::create($team);

            // Add drivers from DatabaseSeeder logic
            $drivers = match ($team['name']) {
                'McLaren' => ['Lando Norris', 'Oscar Piastri'],
                'Ferrari' => ['Charles Leclerc', 'Lewis Hamilton'],
                'Red Bull Racing' => ['Max Verstappen', 'Isack Hadjar'],
                'Mercedes' => ['George Russell', 'Kimi Antonelli'],
                'Aston Martin' => ['Fernando Alonso', 'Lance Stroll'],
                'Alpine' => ['Pierre Gasly', 'Franco Colapinto'],
                'Haas' => ['Esteban Ocon', 'Oliver Bearman'],
                'Racing Bulls' => ['Liam Lawson', 'Arvid Lindblad'],
                'Williams' => ['Carlos Sainz', 'Alex Albon'],
                'Audi' => ['Nico Hülkenberg', 'Gabriel Bortoleto'],
                'Cadillac' => ['Sergio Pérez', 'Valtteri Bottas'],
                default => [],
            };

            foreach ($drivers as $driverName) {
                $teamModel->drivers()->create(['name' => $driverName]);
            }
        }
    }
}

