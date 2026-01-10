<?php

namespace Database\Factories;

use App\Models\Course;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Course>
 */
class CourseFactory extends Factory
{

    protected $model = Course::class;
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            //
            'title' => $this->faker->sentence(3),
            'summary' => $this->faker->paragraph(),
            'level' => $this->faker->randomElement(['beginner','intermediate','advanced']),
            'start_date' => $this->faker->date(),
            'seats' => $this->faker->numberBetween(5, 30),
        ];
    }
}
