<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\User;
use App\Models\Category;
use Illuminate\Http\Request;

class BookController extends Controller
{
    public function book(Book $book){
        if($book->status == 1){
            $commentSumStar = 0;

            foreach ($book->comments as $comment) {
                $commentSumStar += $comment->star;
            }

            return view('bookDetails', [
                'bookData' => $book,
                'user' => User::find($book->user_id)->first(), 
                'comments' => $book->comments()->latest()->where('status', '1')->get(),
                'counter' => [
                    'comment' => [
                        'all' => count($book->comments->where('status', '1')),
                        'star1' => count($book->comments->where('star', '1')->where('status', '1')),
                        'star2' => count($book->comments->where('star', '2')->where('status', '1')),
                        'star3' => count($book->comments->where('star', '3')->where('status', '1')),
                        'star4' => count($book->comments->where('star', '4')->where('status', '1')),
                        'star5' => count($book->comments->where('star', '5')->where('status', '1')),
                        'avg' => round($book->comments->where('status', '1')->avg('star'))
                    ]
                ]
            ]);
        }else{
            return redirect(route('books'));
        }
    }

    public function bookList(){
        $books = null;
        if(empty(request('search')) && empty(request('category'))){
            $books = Book::where('status', '1')->orderBy('updated_at', 'DESC')->paginate(30);
        }else if(!empty(request('search')) && !empty(request('category'))){
            $books = Book::query()->where('category', request('category'))->where('name', 'LIKE', '%' . request('search') .'%')->where('status', '1')->orderBy('updated_at', 'DESC')->paginate(30);
        }else if(!empty(request('search'))){
            $books = Book::query()->where('name', 'LIKE', '%' . request('search') .'%')->where('status', '1')->orderBy('updated_at', 'DESC')->paginate(30);
        }else if(!empty(request('category'))){
            $books = Book::query()->where('category', request('category'))->where('status', '1')->orderBy('updated_at', 'DESC')->paginate(30);
        }


        if(count($books) > 0){
            $stars = [];
            foreach (Book::where('status', '1')->get() as $book) {
                array_push($stars, [$book, 'star' => !empty($book->comments->where('status', '1')->avg('star')) ? $book->comments->where('status', '1')->avg('star') : 0]);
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
            return view('books', ['books' => $books, 'categories' => $categories, 'bestBooks' => array_slice($stars, 0, 5)]);
        }else{
            return abort(404);
        }
    }
}
