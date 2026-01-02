<?php

namespace Database\Factories;

use App\Models\Program;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Course>
 */
class CourseFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $name = $this->faker->unique()->word();
        $courseTypes = ['University Preparation', 'College Preparation', 'General'];

        return [
            'program_id' => Program::factory(),
            'name' => ucfirst($name),
            'slug' => Str::slug($name),
            'course_code' => strtoupper($this->faker->lexify('???###')),
            'duration' => $this->faker->randomElement(['Semester', '1 Year', '2 Years']),
            'course_type' => $this->faker->randomElement($courseTypes),
            'description' => $this->faker->paragraph(2),
            'prerequisite' => $this->faker->sentence(),
            'display_order' => $this->faker->numberBetween(1, 10),
            'is_active' => true,
        ];
    }
}
