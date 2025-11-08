<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use App\Models\Book;
use App\Models\User;
use App\Models\Course;
use App\Models\lesson;
use App\Models\Category;
use PharIo\Manifest\Url;
use App\Models\tempLesson;
use App\Models\userEvents;
use Illuminate\Http\Request;
use App\Models\UserCourseAssets;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use App\Events\sendEventNotfication;

class UserPanelController extends Controller
{
    public function dashboard(){
        $courses = [
            'learning' => [
                'count' => UserCourseAssets::query()->where('user_id', auth()->user()->id)->where('status', '1')->count()
            ],
            'teaching' => [
                'stars' => [
                    'count' => 0,
                    'stars' => 0,
                    'avg' => 0
                ],
                'students' => [
                    'count' => 0
                ],
                'profit' =>  [
                    'sum' => 0,
                    'profit' =>  0,
                    'chart' => [
                        'tabs' => [],
                        'data' =>  []
                    ]
                ]
            ]
        ];
        $events = auth()->user()->notfications()->orderBy('created_at', 'DESC')->paginate(5);
        foreach  (Course::query()->where("teacher", auth()->user()->id)->get() as $course){
            $courses['teaching']['students']['count'] += $course->students->where('status', '1')->count();
            $courses['teaching']['stars']['count'] += $course->comments->where('status', '1')->count();
            $courses['teaching']['stars']['stars'] += $course->comments->where('status', '1')->sum('star');
            $courses['teaching']['profit']['sum'] += $course->students()->where('status', '1')->where('paymented', '0')->sum('price');
            foreach($course->students()->where('status', '1')->paginate(30) as $chart){
                array_push($courses['teaching']['profit']['chart']['tabs'], $chart->created_at->toDateString());
            }

            foreach ($courses['teaching']['profit']['chart']['tabs'] as $date){
                array_push($courses['teaching']['profit']['chart']['data'], DB::table('user_course_assets')->where('course_id', $course->id)->where('created_at', 'like', "$date%")->sum('price'));
            }
        }
        if($courses['teaching']['stars']['count'] > 0){
            $courses['teaching']['stars']['avg'] = round($courses['teaching']['stars']['stars'] / $courses['teaching']['stars']['count']);
        }
        if($courses['teaching']['profit']['sum'] > 0){
            $courses['teaching']['profit']['profit'] = round($courses['teaching']['profit']['sum']);
        }
        return view('panel.user.dashboard', ['courses' => $courses, 'events'=>$events]);
    }

    public function learning(){
        $courses = UserCourseAssets::query()->where('user_id', auth()->user()->id)->where('status', '1')->paginate(30);
        return view('panel.user.learningCourses', compact('courses'));
    }

    public function pay(Course $id){
        if(UserCourseAssets::where('user_id', auth()->user()->id)->where('course_id', $id->id)->where('status', '1')->count() > 0 || $id->teacher == auth()->user()->id){
            return redirect(url()->previous());
        }else{
            UserCourseAssets::create([
                'user_id' => auth()->user()->id,
                'course_id' => $id->id,
                'price' => $id->price - ($id->price * ($id->descount / 100)),
                'status' => 1
            ]);
            event( new sendEventNotfication('دانشجو جدید', ' کاربر ' . auth()->user()->name . ' دوره ' . $id->title . ' رو خرید ', User::find($id->teacher)->id, true) );
            event( new sendEventNotfication('خرید دوره', ' شما دوره ' . $id->title . ' رو خریداری کردید ', auth()->user()->id, false) );

            return redirect(url()->previous())->with('payStatus', true);
        }
    }

    public function profileForm(){
        $user = auth()->user();
        return view('panel.user.editProfile', compact('user'));
    }

    public function profileEdition(Request $request){
        $validate = $request->validate([
            'profile' => 'image',
            'username' => 'required|string|unique:users,username',
            'name' => 'required|max:50',
            'skill' => 'max:33',
            'bio' => 'max:400',
            'website' => 'url',
            'cardDigit' => 'nullable|min:16|max:16'
        ]);
        $status = false;
        if($validate){
            if(!empty($request->profile)){
                $imageName = Carbon::now()->microsecond . '.' . $request->profile->extension();
                $request->profile->storeAs('images/profile', $imageName, 'liara');
            }
            User::find(auth()->user()->id)->update([
                'profile' => $request->profile != null ? $imageName : auth()->user()->profile['orginal'],
                'name' => $request->name,
                'webSite' => $request->site,
                'skill' => $request->skill,
                'username' => $request->username,
                'bioGraphy' => $request->bio
            ]);
            event( new sendEventNotfication('پروفایل جدید', 'پروفایل شما با موفقیت بروز رسانی شد', auth()->user()->id, false ) );
            $status = true;
        }

        return redirect()->back()->with('status', $status);
    }

    public function teachingCourses(){
        $courses = Course::query()->where('teacher', auth()->user()->id)->paginate(30);
        return view('panel.user.teachingCourses', compact('courses'));
    }

    public function courseDetailesForm(Course $course = null){
        if($course != null){
            if($course->status == 1 && $course->teacher == auth()->user()->id){
                $oldLessons = lesson::where('course_id', $course->id)->get();
                foreach ($oldLessons as $lesson){
                    tempLesson::create([
                        'simulateId' => $lesson->id,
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
                    'status' => '4'
                ]);
            }
        }
        $categories = Category::all();
        $id = !empty($course) ? $course->id : Course::max('id') + 1;
        if($course != null){
            $course = Course::where('id', $course->id)->first();
            if($course == null && ( $course->teacher == auth()->user()->id || (auth()->user()->admin && ($course->status == 2 || $course->status == 5)) )){
                return abort(403);
            }
        }
        return view('panel.user.courseDetailesForm', ['course'=>$course, 'categories'=>$categories, 'id'=>$id]);
    }

    public function courseDetailes(Request $request){
        $validate = $request->validate([
            'poster' => ['nullable', "image"],
            'title' => 'required|string|max:30',
            'shortDescription' => 'required|string|max:250',
            'longDescription' => 'required|string',
            'price' => 'required|integer',
            'descount' => 'required|integer|max:100',
            'level' => 'required|integer|min:1|max:3',
            'required' => 'required',
            'target' => 'required',
            'lang' => 'required|string'
        ]);
        if($validate){
            if(!empty($request->poster)){
                $imageName = Carbon::now()->microsecond . '.' . $request->poster->extension();
                $request->poster->storeAs('images/post', $imageName, 'liara');
            }
            if(!empty($request->course)){
                Course::find($request->course)->update([
                    'newPoster' => !empty($request->poster) ? $imageName : Course::find($request->course)->newPoster['orginal'],
                    'newTitle' => $request->title,
                    'newShortDescription' => $request->shortDescription,
                    'newLongDescription' => $request->longDescription,
                    'newPrice' => $request->price,
                    'newDescount' => $request->descount,
                    'newLevel' => $request->level,
                    'newRequired' => $request->required,
                    'newTarget' => $request->target,
                    'newCategory' => $request->category,
                    'newLanguage' => $request->lang
                ]);
                event( new sendEventNotfication('ویرایش دوره', ' شما دوره ' . $request->title . ' را ویرایش کردید ', auth()->user()->id, false) );
            }else{
                Course::create([
                    'newPoster' => !empty($request->poster) ? $imageName : null,
                    'newTitle' => $request->title,
                    'newShortDescription' => $request->shortDescription,
                    'newLongDescription' => $request->longDescription,
                    'newPrice' => $request->price,
                    'newDescount' => $request->descount,
                    'newLevel' => $request->level,
                    'newRequired' => $request->required,
                    'newTarget' => $request->target,
                    'newCategory' => $request->category,
                    'newLanguage' => $request->lang,
                    'teacher' => auth()->user()->id
                ]);
            event( new sendEventNotfication('دوره جدید', ' شما دوره ' . $request->title . ' را ایجاد کردید ', auth()->user()->id, false) );
            }
        }
    }

    public function deleteSection(Course $course, $section){
        if($course->teacher == auth()->user()->id){
            tempLesson::find($section)->delete();
            tempLesson::where('section', $section)->delete();
        }
        return redirect()->back()->with('targetBack');
    }
    public function insertSection(Course $course){
        if($course->teacher == auth()->user()->id){
            tempLesson::create([
                'course_id' => $course->id,
                'type' => '1',
                'version' => $course->version + 1
            ]);
        }
        return redirect(route('courseDetailesForm') . '/' . $course->id)->with('targetBack');
    }

    public function insertLesson(Course $course, $section){
        if($course->teacher == auth()->user()->id){
            tempLesson::create([
                'course_id' => $course->id,
                'section' => !empty(tempLesson::find($section)->simulateId) ? tempLesson::find($section)->simulateId : tempLesson::find($section)->id,
                'type' => '2',
                'version' => $course->version + 1            
            ]);
        }
        return redirect()->back()->with('targetBack');
    }

    public function uploadLesson(Request $request){
        $validate = $request->validate([
            'course' => 'required|integer',
            'lesson' => 'required|integer',
            'name' => 'required|string',
            'video' => 'nullable',
            'source' => 'nullable'
        ]);

        if($validate && (!empty($request->video) || !empty(tempLesson::findOrFail($request->lesson)->url['url']))){
            set_time_limit(3600);

            if(!empty($request->video)){
                if(strtolower($request->file('video')->extension()) == 'mp4'){
                    $videoName = Carbon::now()->microsecond . '.' . $request->video->extension();
                    $request->video->storeAs('videos/post', $videoName, 'liara');
                }else{
                    return abort(422);
                }
            }
            if(!empty($request->source)){
                if(strtolower($request->file('source')->extension()) == 'zip'){
                    $sourceName = Carbon::now()->microsecond . '.' . $request->source->extension();
                    $request->source->storeAs('sources/post', $sourceName, 'liara');
                }else{
                    return abort(422);
                }
            }
            if(Course::findOrFail($request->course)->teacher == auth()->user()->id){
                tempLesson::findOrFail($request->lesson)->update([
                    'title' => $request->name,
                    'url' => !empty($request->video) ? $videoName : tempLesson::findOrFail($request->lesson)->url['url'],
                    'sourceFile' => !empty($request->source) ? $sourceName : (!empty(tempLesson::findOrFail($request->lesson)->sourceFile['orginal']) ? tempLesson::findOrFail($request->lesson)->sourceFile['orginal'] : null),
                    'version' => Course::findOrFail($request->course)->version + 1
                ]);
            }
        }else{
            return abort(422);
        }
    }

    public function deleteLesson(Course $course, tempLesson $lesson){
        if($course->teacher == auth()->user()->id){
            $lesson->delete();
        }
        return redirect()->back()->with('targetBack');
    }

    public function lockLesson(Course $course, tempLesson $lesson){
        if($course->teacher == auth()->user()->id){
            $lesson->update([
                'locked' => $lesson->locked == 1 ? 0 : 1
            ]);
        }
        return redirect()->back()->with('targetBack');
    }
    public function sendCourseToAdmin(Course $course){
        if(auth()->user()->admin){
            return redirect(route('dash') . '/admin/ok/course/' . $course->id);
        }
        if($course->teacher == auth()->user()->id){
            $course->update([
                'status' => $course->status == 1 ? 5 : 2
            ]);
            event( new sendEventNotfication('ارسال دوره', ' شما دوره ' . $course->title . ' را برای تایید ادمین ارسال کردید ', auth()->user()->id, false) );
        }
        return redirect()->back()->with('targetBack');
    }  
    public function forgetCourse(Course $course){
        if($course->teacher == auth()->user()->id){
            $course->update([
                'status' => $course->status == 1 ? 3 : 1
            ]);
        }
        return redirect()->back()->with('targetBack');
    }
    public function cancleSendCourseToAdmin(Course $course){
        if($course->teacher == auth()->user()->id){
            $course->update([
                'status' => $course->status == 1 ? 4 : 0 
            ]);
            event( new sendEventNotfication('دوره کنسلی', ' شما دوره ' . $course->title . ' را از ادمین باز گرفتید ', auth()->user()->id, false) );
        }
        return redirect()->back()->with('targetBack');
    }  

    public function notfications(){
        $events = auth()->user()->notfications()->orderBy('created_at', 'DESC')->paginate(66);
        return view('panel.user.notfications', compact('events'));
    }

    public function factor(){
        $assets = collect([]);
        foreach (UserCourseAssets::where('status', '1')->latest()->get() as $item) {
            if($item->user_id == auth()->user()->id || Course::find($item->course_id)->teacher == auth()->user()->id){
                $assets->push($item);
            }
        }
        return view('panel.user.factor', compact('assets'));
    }

    public function meSendedBooks(){
        $books = Book::latest()->where('user_id', auth()->user()->id)->paginate(30);
        return view('panel.user.meSendedBooks',compact('books'));
    }

    public function bookDetailesForm(Book $book = null){
        $categories = Category::all();
        if($book != null){
            $book = Book::where('id', $book->id)->first();
            if($book == null && ( $book->user_id == auth()->user()->id || (auth()->user()->admin && ($book->status == 2 || $book->status == 5)) )){
                return abort(403);
            }
        }
        return view('panel.user.bookDetailesForm', ['book'=>$book, 'categories'=>$categories]);
    }

    public function bookDetailes(Request $request){
        $validate = $request->validate([
            'poster' => ['nullable', "image"],
            'title' => 'required|string|max:30',
            'description' => 'required|string',
            'level' => 'required|integer|min:1|max:3',
            'lang' => 'required|string',
            'pdf' => 'nullable',
            'book' => 'nullable|integer'
        ]);
        if($validate){
            if(!empty($request->poster)){
                $imageName = Carbon::now()->microsecond . '.' . $request->poster->extension();
                $request->poster->storeAs('images/book', $imageName, 'liara');
            }
            if($request->pdf){
                if($request->pdf->extension() == 'pdf'){
                    $fileName = Carbon::now()->microsecond . '.' . $request->pdf->extension();
                    $request->pdf->storeAs('books', $fileName, 'liara');
                }else{
                    abort(422);
                }
            }

            if(!empty($request->book) && (Book::find($request->book)->user_id == auth()->user()->id || auth()->user()->admin)){
                Book::find($request->book)->update([
                    'poster' => !empty($request->poster) ? $imageName : Book::find($request->book)->poster['orginal'],
                    'pdf' => !empty($request->pdf) ? $fileName : Book::find($request->book)->pdf['orginal'],
                    'name' => $request->title,
                    'description' => $request->description,
                    'level' => $request->level,
                    'category' => $request->category,
                    'language' => $request->lang,
                    'status' => '0'
                ]);
                    event( new sendEventNotfication('ویرایش کتاب', ' شما کتاب ' . $request->title . ' را ویرایش کردید ', auth()->user()->id, false) );
            }else{
                Book::create([
                    'poster' => !empty($request->poster) ? $imageName : null,
                    'pdf' => $fileName,
                    'name' => $request->title,
                    'description' => $request->description,
                    'level' => $request->level,
                    'category' => $request->category,
                    'language' => $request->lang,
                    'user_id' => auth()->user()->id
                ]);
                    event( new sendEventNotfication('کتاب جدید', ' شما کتاب ' . $request->title . ' را ایجاد کردید ', auth()->user()->id, false) );
            }
        }
    }

    public function deleteBook(Book $book){
        if($book->user_id == auth()->user()->id){
            $book->delete();
            event( new sendEventNotfication('حذف کتاب', ' شما کتاب ' . $book->name . ' را حذف کردید ', auth()->user()->id, false) );
        }
        return redirect()->back()->with('targetBack');
    }

    public function sendBookToAdmin(Book $book){
        if(auth()->user()->admin){
            return redirect(route('dash') . '/admin/okBook/' . $book->id);
        }
        if($book->user_id == auth()->user()->id){
            $book->update([
                'status' => '2'
            ]);
            event( new sendEventNotfication('ارسال کتاب', ' شما کتاب ' . $book->name . ' را برای تایید ادمین ارسال کردید ', auth()->user()->id, false) );
        }
        return redirect()->back()->with('targetBack');
    }

    public function cancelSendBookToAdmin(Book $book){
        if($book->user_id == auth()->user()->id){
            $book->update([
                'status' => '0'
            ]);
            event( new sendEventNotfication('کنسل کتاب', ' شما کتاب ' . $book->name . ' را از ادمین پس گرفتید ', auth()->user()->id, false) );
        }
        return redirect()->back()->with('targetBack');
    }
}