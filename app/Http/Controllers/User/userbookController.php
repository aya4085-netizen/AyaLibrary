<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Book;
use Illuminate\Http\Request;

class userbookController extends Controller
{
    public function index ()
    {
        $books = Book::orderBy('created_at', 'desc')->paginate(12);

     
        return view('User.Books.index', compact('books'));
    }

   public function search(Request $request)
{
    $query = Book::query();


    if ($request->filled('title')) {
        $query->where('titel', 'LIKE', '%' . $request->title . '%');
       
    }

    $books = $query->orderBy('created_at', 'desc')->paginate(12);

    return view('User.Books.index', compact('books'));
}

}
