<?php

namespace Database\Factories;

use App\Models\Course;
use App\Models\lesson;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Lesson>
 */
class LessonFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'course_id' => rand(1, count(Course::all())),
            'url' => "url",
            "title" => fake()->title,
            'type' => rand(1,2),
            'locked' => rand(1,2),
            'sourceFile' => 'source',
            'version' => rand(1, 9)
        ];
    }
}
