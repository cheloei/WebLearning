<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Course;
use App\Models\Category;
use Illuminate\Http\Request;
use App\Models\UserCourseAssets;


class courseController extends Controller
{
    public function course(Course $course){
        if($course->status == 1 || $course->status == 4 || $course->status == 5 || $course->students->where('user_id', auth()->user()->id)->count() == 1){
            $commentSumStar = 0;

            foreach ($course->comments as $comment) {
                $commentSumStar += $comment->star;
            }

            return view('courseDetails', [
                'courseData' => $course,
                'paied' => !empty(auth()->user()) ? UserCourseAssets::where('user_id', auth()->user()->id)->where('course_id', $course->id)->where('status', '1')->count() > 0 || $course->teacher == auth()->user()->id : false,
                'teacher' => User::find($course->teacher), 
                'lessons' => $course->lessons, 
                'firstLesson' => $course->lessons->where('type', '2')->first()->url['path'],
                'comments' => $course->comments()->latest()->where('status', '1')->get(),
                'counter' => [
                    'lesson' => count($course->lessons->where('type', '2')),
                    'student' => count(UserCourseAssets::query()->where('course_id', $course->id)->where('status', '1')->get()),
                    'comment' => [
                        'all' => count($course->comments->where('status', '1')),
                        'star1' => count($course->comments->where('star', '1')->where('status', '1')),
                        'star2' => count($course->comments->where('star', '2')->where('status', '1')),
                        'star3' => count($course->comments->where('star', '3')->where('status', '1')),
                        'star4' => count($course->comments->where('star', '4')->where('status', '1')),
                        'star5' => count($course->comments->where('star', '5')->where('status', '1')),
                        'avg' => round($course->comments->where('status', '1')->avg('star'))
                    ]
                ]
            ]);
        }else{
            return redirect(route('courses'));
        }
    }

    public function courseList(){
        $courses = null;
        if(empty(request('search')) && empty(request('category'))){
            $courses = Course::whereIn('status', [1,4,5])->orderBy('updated_at', 'DESC')->paginate(30);
        }else if(!empty(request('search')) && !empty(request('category'))){
            $courses = Course::query()->where('category', request('category'))->where('title', 'LIKE', '%' . request('search') .'%')->whereIn('status', [1,4,5])->orderBy('updated_at', 'DESC')->paginate(30);
        }else if(!empty(request('search'))){
            $courses = Course::query()->where('title', 'LIKE', '%' . request('search') .'%')->whereIn('status', [1,4,5])->orderBy('updated_at', 'DESC')->paginate(30);
        }else if(!empty(request('category'))){
            $courses = Course::query()->where('category', request('category'))->whereIn('status', [1,4,5])->orderBy('updated_at', 'DESC')->paginate(30);
        }


        if(count($courses) > 0){
            $stars = [];
            foreach (Course::where('status', '1')->get() as $course) {
                array_push($stars, [$course, 'star' => !empty($course->comments->where('status', '1')->avg('star')) ? $course->comments->where('status', '1')->avg('star') : 0]);
            }
    
            for ($i=0; $i < count($stars)-1; $i++) { 
                for ($k=0; $k < count($stars); $k++) { 
                    if($stars[$k]['star'] <= $stars[$i]['star']){
                        $temp = $stars[$k];
                        $stars[$k] = $stars[$i];
                        $stars[$i] = $temp;
                    }
                }
            }
            $categories = Category::all();
            return view('courses', ['courses' => $courses, 'categories' => $categories, 'bestCourses' => array_slice($stars, 0, 5)]);
        }else{
            return abort(404);
        }
    }
}
