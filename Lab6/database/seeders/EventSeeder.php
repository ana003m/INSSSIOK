<?php

namespace Database\Seeders;

use App\Models\Event;
use App\Models\Organizer;
use Faker\Factory as Faker;
use Illuminate\Database\Seeder;

class EventSeeder extends Seeder
{
    public function run(): void
    {
        Event::factory(20)->create();
        //        $faker = Faker::create();
        //        $organizers = Organizer::all();
        //
        //        foreach ($organizers as $organizer) {
        //            for ($i = 0; $i < 2; $i++) {
        //                Event::create([
        //                    'name' => $faker->sentence(3),
        //                    'description' => $faker->paragraph(2),
        //                    'type' => $faker->randomElement(['Seminar', 'Workshop', 'Lecture']),
        //                    'date' => $faker->dateTimeBetween('now', '+1 year')->format('Y-m-d'),
        //                    'organizer_id' => $organizer->id,
        //                ]);
        //            }
        //        }
    }
}
