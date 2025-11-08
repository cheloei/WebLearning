<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;

use App\Models\Category;
use App\Models\Comments;
use App\Models\Course;
use App\Models\lesson;
use App\Models\orginalVersion;
use App\Models\User;
use App\Models\UserCourseAssets;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        Category::factory()->count(5)->create();
        User::factory()->count(100)->create();
        Course::factory()->count(50)->create();
        lesson::factory()->count(500)->create();
        foreach (lesson::all() as $lesson) {
            if($lesson['type'] != 1){
                lesson::find($lesson['id'])->update([
                    'section' => lesson::query()->where('type', '1')->get()[rand(0, count(lesson::query()->where('type', '1')->get())-1)]->id
                ]);
            }
        }
        UserCourseAssets::factory()->count(250)->create();
        Comments::factory()->count(300)->create();
    }
}
