<?php

use App\Models\lesson;
use App\Models\tempLesson;
use Smalot\PdfParser\Parser;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\apiController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\courseController;
use App\Http\Controllers\UserPanelController;
use App\Http\Controllers\AdminPanelController;
use App\Http\Controllers\BookController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/



Auth::routes();

Route::get('/', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
Route::get('/logout', [App\Http\Controllers\HomeController::class, 'logout'])->name('logout');
Route::get('/profile/{user}', [HomeController::class, 'profile']);
Route::post('/send/comment', [HomeController::class, 'sendComment'])->name('sendComment')->middleware('auth');
Route::prefix('/course')->group(function(){
    Route::get('/', [courseController::class, 'courseList'])->name('courses');
    Route::get('/{course}', [courseController::class, 'course']);
});
Route::prefix('/book')->group(function(){
    Route::get('/', [BookController::class, 'bookList'])->name('books');
    Route::get('/{book}', [BookController::class, 'book']);
});
Route::prefix('/dashboard')->middleware('auth')->group(function(){
    Route::get('/', [UserPanelController::class, 'dashboard'])->name('dash');
    Route::get('/learning', [UserPanelController::class, 'learning'])->name('learning');
    Route::get('/pay/{id}', [UserPanelController::class, 'pay']);
    Route::get('/profile', [UserPanelController::class, 'profileForm'])->name('editProfileForm');
    Route::post('/profile', [UserPanelController::class, 'profileEdition'])->name('editProfile');
    Route::get('/teachingCourses', [UserPanelController::class, 'teachingCourses'])->name('teachingCourses');
    Route::get('/courseDetailesForm/{course?}', [UserPanelController::class, 'courseDetailesForm'])->name('courseDetailesForm');
    Route::post('/courseDetailes', [UserPanelController::class, 'courseDetailes'])->name('courseDetailes');
    Route::get('/sendCourseForm/{course?}', [UserPanelController::class, 'sendCourseForm'])->name('sendCourseForm');
    Route::post('/uploadLesson', [UserPanelController::class, 'uploadLesson'])->name('uploadLesson');
    Route::get('/delete/section/{course}/{section}', [UserPanelController::class, 'deleteSection']);
    Route::get('/insert/section/{course}', [UserPanelController::class, 'insertSection']);
    Route::get('/delete/lesson/{course}/{section}', [UserPanelController::class, 'deleteSection']);
    Route::get('/insert/lesson/{course}/{section}', [UserPanelController::class, 'insertLesson']);
    Route::get('/delete/lesson/{course}/{lesson}', [UserPanelController::class, 'deleteLesson']);
    Route::get('/lock/lesson/{course}/{lesson}', [UserPanelController::class, 'lockLesson']);
    Route::get('/notfications', [UserPanelController::class, 'notfications'])->name( 'notifications' );
    Route::prefix('/operateTeachingCourse')->group(function(){
        Route::get('/send/{course}', [UserPanelController::class, 'sendCourseToAdmin']);
        Route::get('/cancle/{course}', [UserPanelController::class, 'cancleSendCourseToAdmin']);
        Route::get('/forget/{course}', [UserPanelController::class, 'forgetCourse']);
    });
    Route::get('/factor', [UserPanelController::class, 'factor'])->name('userFactor');
    Route::get('/meSendedBooks', [UserPanelController::class, 'meSendedBooks'])->name('meSendedBooks');
    Route::get('/bookDetailesForm/{book?}', [UserPanelController::class, 'bookDetailesForm'])->name('bookDetailesForm');
    Route::post('/bookDetailes', [UserPanelController::class, 'bookDetailes'])->name('bookDetailes');
    Route::prefix('/operateMeSendedBooks')->group(function(){
        Route::get('/send/{book}', [UserPanelController::class, 'sendBookToAdmin']);
        Route::get('/cancle/{book}', [UserPanelController::class, 'cancelSendBookToAdmin']);
        Route::get('/delete/{book}', [UserPanelController::class, 'deleteBook']);
    });
    Route::get('/deleteComment/{comment}', [AdminPanelController::class, 'deleteComment']);
    Route::prefix('/admin')->middleware('admin')->group(function(){
        Route::get('/categories', [AdminPanelController::class, 'categories'])->name('adminCategories');
        Route::post('/add/category', [AdminPanelController::class, 'addCategory'])->name('addCategory');
        Route::get('sendedCourses', [AdminPanelController::class, 'sendedCoursesList'])->name('adminSendedCoursesList');
        Route::get('/ok/course/{course}', [AdminPanelController::class, 'okCourse']);
        Route::get('/factor', [AdminPanelController::class, 'factor'])->name('adminFactor');
        Route::get('/factorOld', [AdminPanelController::class, 'factorOld'])->name('adminFactorOld');
        Route::get('/factor/{teacher}', [AdminPanelController::class, 'factorOk']);
        Route::get('/sendedBooks', [AdminPanelController::class, 'sendedBooks'])->name('adminSendedBooks');
        Route::get('/okBook/{book}', [AdminPanelController::class, 'okBook']);
    });
});