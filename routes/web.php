<?php

use App\Models\book;
use Illuminate\Foundation\Auth\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\WebsiteController;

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

Route::get('/', function () {
     $books=book::all();
                    return view('user.index',compact('books'));
});

Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {
    Route::get('/dashboard', function () {

        if(Auth::id()){

               if(Auth::User()->user_role == "0"){
                
   $books=book::all();
                    return view('user.index',compact('books'));
               }
               else{
                $totalUsers = User::count();  
                $totalBooks = book::count();  
                 return view('admin.index',compact('totalUsers', 'totalBooks'));
               }
        }
        else{
            return redirect()->back();
        }





        return view('dashboard');
    })->name('dashboard');
});





// website


Route::get('/about',[WebsiteController::class,'about']);
Route::get('/coming_soon',[WebsiteController::class,'coming_soon']);
Route::get('/top_seller',[WebsiteController::class,'top_seller']);
Route::get('/books',[WebsiteController::class,'books']);
Route::get('/blog',[WebsiteController::class,'blog']);
Route::get('/contact',[WebsiteController::class,'contact']);
Route::get('/order/{id}' , [WebsiteController::class , 'order']);
Route::post('/add_order/{id}' , [WebsiteController::class , 'add_order']);







// admin
Route::get('/add_books',[AdminController::class,'add_books']);
Route::get('/all_books',[AdminController::class,'all_books']);
Route::post('/add_books_data',[AdminController::class,'add_books_data']);
Route::post('/edit_books_data',[AdminController::class,'edit_books_data']);
Route::get('/delete_book/{id}',[AdminController::class,'delete_book']);
  Route::get('/show_order' , [AdminController::class , 'show_order']);
  Route::get('/order_app/{id}' , [AdminController::class , 'order_app']);
   Route::get('/order_can/{id}' , [AdminController::class , 'order_can']);


