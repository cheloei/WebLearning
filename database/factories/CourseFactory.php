<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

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
        return [
            'poster' => $this->faker->imageUrl,
            'title' => $this->faker->title,
            'shortDescription' => $this->faker->text(rand(20, 150)),
            'longDescription' => $this->faker->text(rand(100, 500)),
            'price' => rand(50000, 800000),
            'descount' => rand(0,100),
            'level' => rand(0,3),
            'required' => $this->faker->text(rand(20, 150)),
            'target' => $this->faker->text(rand(20, 150)),
            'teacher' => rand(1, count(User::all())),
            'category' => rand(1, count(Category::all())),
            'language' => rand(1,2),
            'status' => rand(0,4),
            'version' => rand(1, 10)
        ];
    }
}
