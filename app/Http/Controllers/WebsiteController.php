<?php

namespace App\Http\Controllers;

use App\Models\book;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class WebsiteController extends Controller
{
    public function about(){
        return view('user.about');
    }
    
    public function coming_soon(){
        return view('user.coming_soon');
    }
     public function top_seller(){
        $books=book::all();
        return view('user.top_seller',compact('books'));
    }

public function books(){
    $books = book::all();
    return view('user.books', compact('books'));
}


public function blog(){
    return view('user.blog');
}

public function contact(){
    return view('user.contact');
}
     public function order($id){
        $book = Book::find($id);
        return view('user.order' , compact('book'));
    }

    public function add_order(Request $request , $id){
     $order = new Order();
     $book = book::find($id);
     $order->user_name = Auth::User()->name;
     $order->user_address = Auth::User()->address;
     $order->user_phone = Auth::User()->phone;
     $order->book_name = $book->book_name;
      $order->payment_method = $request->payment_method;
      $order->payment_status = "pending";
      $order->save();
      return redirect('/dashboard');

    }

}
