<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\User;
use App\Models\Course;
use App\Models\Category;
use App\Models\Comments;
use Illuminate\Http\Request;
use App\Events\sendEventNotfication;
use Illuminate\Support\Facades\Auth;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        $courses = Course::whereIn('status', [1,4,5])->latest()->paginate(10);
        $books = Book::where('status', 1)->latest()->paginate(10);
        $categories = Category::all();
        $counter = [
            'user' => count(User::all()),
            'course' => count(Course::where('status', '1')->get()),
            'category' => count(Category::all())
        ];
        return view('index', ['courses' => $courses, 'books' => $books, 'counter' => $counter, 'categories' => $categories]);
    }

    public function profile($user){
        return view('profile', [
            'user'=>user::where('username',$user)->firstOrFail(),
            'courses'=>Course::where('teacher', user::where('username',$user)->firstOrFail()->id)->whereIn('status', [1,4,5])->paginate(30),
            'books'=>book::where('user_id', user::where('username',$user)->firstOrFail()->id)->where('status', 1)->paginate(30)
        ]);
    }

    public function sendComment(Request $request){
        $status = false;
        $validate = $request->validate([
            'course' => 'nullable|integer',
            'book' => 'nullable|integer',
            'text' => 'required|max:500',
            'rating' => 'required|integer|min:1|max:5'
        ]);

        if($validate && (!empty($request->course) || !empty($request->book))){
            Comments::create([
                'course_id' => !empty($request->course) ? Course::findOrFail($request->course)->id : null,
                'book_id' => !empty($request->book) ? Book::findOrFail($request->book)->id : null,
                'user_id' => auth()->user()->id,
                'star' => $request->rating,
                'message' => $request->text,
                'status' => '1'
            ]);
            $status = true;

            if(!empty($request->course)){
                event( new sendEventNotfication('نظر جدید', ' کاربر ' . auth()->user()->name . ' روی دوره ' . Course::findOrFail($request->course)->title . ' نظر داد ', User::find(Course::findOrFail($request->course)->teacher)->id, true) );
                event( new sendEventNotfication('ثبت نظر', ' شما  روی دوره ' . Course::findOrFail($request->course)->title . ' نظر دادید ', auth()->user()->id, false) );
            }else if(!empty($request->book)){
                event( new sendEventNotfication('نظر جدید', ' کاربر ' . auth()->user()->name . ' روی کتاب ' . Book::findOrFail($request->book)->name . ' نظر داد ', User::find(Book::findOrFail($request->book)->user_id)->id, true) );
                event( new sendEventNotfication('ثبت نظر', ' شما  روی کتاب ' . Book::findOrFail($request->book)->name . ' نظر دادید ', auth()->user()->id, false) );
            }


        }
        return redirect()->back()->with('commentStatus',  $status);
    }

    public function logout(){
        Auth::logout();
        return redirect(route('login'));
    }
}
