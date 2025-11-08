<?php

namespace Database\Factories;

use App\Models\Course;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\UserCourseAssets>
 */
class UserCourseAssetsFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => rand(1, count(User::all())),
            'course_id' => rand(1, count(Course::all())),
            'price' => round(rand(10000, 50000)),
            'status' => rand(0,1),
            'paymented' => rand(0, 2)
        ];
    }
}
