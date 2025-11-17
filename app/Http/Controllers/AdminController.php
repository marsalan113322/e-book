<?php

namespace App\Http\Controllers;
use App\Models\book;
use App\Models\Order;
use App\Models\User; 
use Illuminate\Http\Request;

class AdminController extends Controller
{
 public function add_books(){
    return view('admin.add_books');
 }

 public function all_books(){



   $books=book::all();
    return view('admin.all_books',compact('books'));
 }


 

 public function delete_book($id){
    $books = book::find($id);
    $books->delete();
    return redirect()->back();

  }

 
   public function show_order(){
        $order = Order::all();
        return view('admin.show_order' , compact('order'));
    }


    public function order_app($id){


        $order = Order::find($id);
        $order->payment_status = "Approved";
        $order->save();
        return redirect()->back();


    }

    public function order_can($id){
      $order = Order::find($id);

      $order->delete();
    //   $order->save();
      return redirect()->back();


    }











public function add_books_data(Request $request){
    
    // $request->validate([
    //     'book_name' => 'required|string|max:255',
    //     'book_desc' => 'required|string',
    //     'book_price' => 'required|numeric',
    //     'cover_image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
    //     'book_pdf' => 'nullable|mimes:pdf|max:10240',
    // ]);

    $book = new Book();

    
    if ($request->hasFile('cover_image')) {
        $image = $request->file('cover_image');
        $imagename = time() . "." . $image->getClientOriginalExtension();
        $image->move(public_path('book_cover_image'), $imagename);
        $book->cover_image = $imagename;
    } else {
        $book->cover_image = null; 
    }

    
    if ($request->hasFile('book_pdf')) {
        $book_pdf = $request->file('book_pdf');
        $imagename_pdf = time() . "." . $book_pdf->getClientOriginalExtension();
        $book_pdf->move(public_path('book_pdf'), $imagename_pdf);
        $book->book_pdf = $imagename_pdf;
    } else {
        $book->book_pdf = null;
    }

   
    $book->book_name = $request->book_name;
    $book->book_desc = $request->book_desc;
    $book->book_price = $request->book_price;

    $book->save();

 
    return redirect()->back()->with('success', 'Book Added Successfully!');
}







}
