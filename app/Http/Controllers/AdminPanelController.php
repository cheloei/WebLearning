<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use App\Models\Book;
use App\Models\User;
use App\Models\Course;
use App\Models\lesson;
use App\Models\Category;
use App\Models\Comments;
use App\Models\tempLesson;
use Illuminate\Http\Request;
use App\Models\UserCourseAssets;
use App\Events\sendEventNotfication;
use Illuminate\Support\Facades\Storage;

class AdminPanelController extends Controller
{
    public function categories(){
        $categories = Category::paginate(20);
        return view('panel.admin.categories', ['categories'=>$categories]);
    }
    public function addCategory(Request $request){
        $validate = $request->validate([
            'category' => 'nullable|integer',
            'name' => 'required',
            'poster' => 'nullable|image'
        ]);

        if($validate){
            if(!empty($request->poster)){
                $imageName = Carbon::now()->microsecond . '.' . $request->poster->extension();
                $request->poster->storeAs('images/category', $imageName, 'liara');
            }
            if(!empty($request->category)){
                Category::find($request->category)->update([
                    'poster' => !empty($request->poster) ? $imageName : category::find($request->category)->poster['orginal'],
                    'name' => $request->name,
                ]);
            }else{
                category::create([
                    'poster' => !empty($request->poster) ? $imageName : null,
                    'name' => $request->name
                ]);
                event( new sendEventNotfication('دسته جدید', ' شما دسته ' . $request->name . ' را ایجاد کردید ', auth()->user()->id, false) );
            }
        }
    }

    public function sendedCoursesList(){
        $courses = tempLesson::query()->groupBy('course_id')->get('course_id'); 
        return view('panel.admin.sendedCourses',['courses'=>$courses]);
    }

    public function okCourse(course $course){
        $course->update([
            'status' => '0'
        ]);
        foreach (lesson::where('course_id', $course->id)->get() as $lesson) {
            if(tempLesson::where('course_id', $course->id)->where('url', $lesson->url['url'])->count() == 0){
                if(Storage::disk('liara')->exists($lesson->url['local'])){
                    Storage::disk('liara')->delete($lesson->url['local']);
                }
            }
            if(tempLesson::where('course_id', $course->id)->where('sourceFile', $lesson->sourceFile['orginal'])->count() == 0){
                if(Storage::disk('liara')->exists($lesson->sourceFile['local'])){
                    Storage::disk('liara')->delete($lesson->sourceFile['local']);
                }
            }
        }
        lesson::where('course_id', $course->id)->delete();
        $tempLessons = tempLesson::where('course_id', $course->id)->get();
            foreach ($tempLessons as $lesson){
                lesson::create([
                    'id' => $lesson->simulateId,
                    'course_id' => $lesson->course_id,
                    'url' => $lesson->url['url'],
                    'type' => $lesson->type,
                    'section' => $lesson->section,
                    'title' => $lesson->title,
                    'locked' => $lesson->locked,
                    'sourceFile' => $lesson->sourceFile['orginal'],
                    'version' => $lesson->version + 1
                ]);
            }
        $course->update([
            'poster' => $course->newPoster['orginal'],
            'title' => $course->newTitle,
            'shortDescription' => $course->newShortDescription,
            'longDescription' => $course->newLongDescription,
            'price' => $course->newPrice,
            'descount' => $course->newDescount,
            'level' => $course->newLevel['orginal'],
            'required' => $course->newRequired['text'],
            'target' => $course->newTarget['text'],
            'category' => $course->newCategory['id'],
            'language' => $course->newLanguage['orginal']
        ]);
        tempLesson::where('course_id', $course->id)->delete();
        $course->update([
            'status' => '1'
        ]);
        event( new sendEventNotfication('تایید دوره', ' شما دوره ' . $course->title . ' را تایید کردید ', auth()->user()->id, false) );
        event( new sendEventNotfication('تایید دوره', ' تبریک میگم , دوره ' . $course->title . ' تایید شد ', User::find($course->teacher)->id, true) );

        return redirect()->back()->with('targetBack');
    }

    public function factor(){
        $data = [
            'profit' => [],
            'teacher' => []
        ];
        foreach (UserCourseAssets::query()->where('paymented', '0')->where('status', '1')->get() as $asset) {
            if(isset($data['profit'][$asset->course->teacher])){
                $data['profit'][$asset->course->teacher] += $asset->course->price;
            }else{
                $data['profit'][$asset->course->teacher] = $asset->course->price;
                $data['teacher'][$asset->course->teacher] = User::find($asset->course->teacher);
            }
        }
        return view('panel.admin.factor', compact('data'));
    }

    public function factorOk(User $teacher){
        // UserCourseAssets::where('status', '1')->where('paymented', '0')->where()
        foreach($teacher->courses->whereIn('status', [1,4,5]) as $course){
            foreach($course->students->where('status', '1') as $asset){
                $asset->update([
                    'paymented' => '1'
                ]);
            }
        }
        return redirect()->back()->with('targetBack');
    }

    public function factorOld(){
        $data = [
            'profit' => [],
            'teacher' => []
        ];
        foreach (UserCourseAssets::query()->where('paymented', '1')->where('status', '1')->get() as $asset) {
            if(isset($data['profit'][$asset->course->teacher])){
                $data['profit'][$asset->course->teacher] += $asset->course->price;
            }else{
                $data['profit'][$asset->course->teacher] = $asset->course->price;
                $data['teacher'][$asset->course->teacher] = User::find($asset->course->teacher);
            }
        }
        return view('panel.admin.factorOld', compact('data'));
    }

    public function sendedBooks(){
        $books = Book::latest()->where('status', '2')->paginate(30);
        return view('panel.admin.sendedBooks', ['books'=>$books]);
    }

    public function okBook(Book $book){
        $book->update([
            'status' => '1'
        ]);
        event( new sendEventNotfication('تایید کتاب', ' تبریک میگم , کتاب ' . $book->name . ' توسط ادمین تایید شد ', $book->user_id, true) );
        event( new sendEventNotfication('تایید کتاب', ' شما کتاب ' . $book->name . ' را تایید کردید ', auth()->user()->id, false) );
        
        return redirect()->back()->with('targetBack');
    }

    public function deleteComment(Comments $comment){
        if(!empty($comment->course_id)){
            if(Comments::find($comment->id)->course->teacher == auth()->user()->id || auth()->user()->admin || Comments::find($comment->id)->user_id == auth()->user()->id){
                $comment->delete();
            }
        }else if(!empty($comment->book_id)){
            if(Comments::find($comment->id)->book->user_id == auth()->user()->id || auth()->user()->admin || Comments::find($comment->id)->user_id == auth()->user()->id){
                $comment->delete();
            }
        }
        return redirect()->back()->with('targetBack');
    }
}