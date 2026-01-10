<?php

namespace Database\Seeders;

use App\Models\Organizer;
use Faker\Factory as Faker;
use Illuminate\Database\Seeder;

class OrganizerSeeder extends Seeder
{
    public function run(): void
    {

        Organizer::factory(20)->create();
        //        $faker = Faker::create();
        //
        //        for ($i = 0; $i < 10; $i++) {
        //            Organizer::create([
        //                'full_name' => $faker->name(),
        //                'email' => $faker->unique()->safeEmail(),
        //                'phone' => $faker->phoneNumber(),
        //            ]);
        //        }
    }
}
