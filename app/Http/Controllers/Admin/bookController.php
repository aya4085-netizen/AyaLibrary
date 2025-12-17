<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\Type;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class bookController extends Controller
{
    public function index()
    {
 
        $books = Book::with('type')->get();

        return view('Admin.book.index', compact('books'));
    } //live search 
//     public function index(Request $request)
// {
    // $search = $request->input('search');

    // $books = Book::with('type')
    //     ->when($search, function ($query) use ($search) {
    //         $query->where('titel', 'like', "%{$search}%")
    //               ->orWhere('author', 'like', "%{$search}%");
    //     })
    //     ->get();

//     return view('Admin.book.index', compact('books', 'search'));
// }


    public function create()
    {
        $types = Type::all();
        return view('Admin.book.create', compact('types'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'titel'       => 'required|string|max:255',
            'Picture'     => 'nullable|image|mimes:png,jpg',  
            'author'      => 'required|string|max:255',
            'publisher'   => 'required|string|max:255',
            'description' => 'required|string',
            'quantity'    => 'required|integer|min:0',
            'price'       => 'required|numeric|min:0',
            'type_id'     => 'required|exists:types,id',
        ]);
        $input=$request->except("Picture");
        if($request->hasFile("Picture")){
            $image=$request->file("Picture");
            $path=$image->store("Books","public");
            $input["Picture"]=Storage::url($path);
        }

        Book::create($input);

        return redirect()->route('book.index')->with('success', 'Book added successfully!');
    }

    public function show(Book $book)
    {
        return view('Admin.book.details', compact('book'));
    }

    public function edit(Book $book)
    {
        $types = Type::all();
        return view('Admin.book.edit', compact('book', 'types'));
    }

    public function update(Request $request, Book $book)
    {
        $request->validate([
            'titel'       => 'required|string|max:255',
            'Picture'     => 'nullable|image|mimes:png,jpg',  
            'author'      => 'required|string|max:255',
            'publisher'   => 'required|string|max:255',
            'description' => 'required|string',
            'quantity'    => 'required|integer|min:0',
            'price'       => 'required|numeric|min:0',
            'type_id'     => 'required|exists:types,id',
        ]);
        $input=$request->except("Picture");
        if($request->hasFile("Picture")){
            if($book->imageurl){
                Storage::disk("public")->delete(str_replace("/storge","public",$book->imageurl));
            }
            $image=$request->file("Picture");
            $path=$image->store("Books","public");
            $input["Picture"]=Storage::url($path);
            $book->update($input);
            return redirect()->route('book.index')->with('success', 'Book updated successfully!');


        }


    }

    public function destroy(Book $book)
    {
        if($book->imageurl){
            Storage::disk("public")->delete(str_replace("/storge","public",$book->imageurl));
        }
        $book->delete();
        return redirect()->route('book.index')->with('success', 'Book deleted successfully!');
    }
}
