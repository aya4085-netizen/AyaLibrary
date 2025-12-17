<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\cart;
use Illuminate\Http\Request;

class cartController extends Controller
{
   public function index(){
    $cartitem = cart::with('book')->where('user_id', auth('web')->id())->get();
    return view('User.cart.index', compact('cartitem'));

}
    public function store (Request $request){
        $input=$request->validate([
            'book_id'=>['required ','exists:books,id'],
        ]);
        $input['user_id']=auth('web')->id();
        $cartitem=cart::where('user_id',$input['user_id'])->where('book_id',$input['book_id'])->first();
        if(!$cartitem){
            cart::create($input);

            return redirect()->route('cart.index')->with('success','book is added');
        }
        $cartqty=$cartitem->quntity +1;
        if ($cartqty > $cartitem->book->quantity){
            return redirect()->back()->with('error','qty is not availlable');
        }
        $cartitem->quntity=$cartqty;
        $cartitem->save();
        
        return redirect()->route('cart.index')->with('success','qty increase added');
        


    }
   public function update(Request $request){
    $request->validate([
        'book_id' => ['required','exists:books,id'],
    ]);

    $cartitem = cart::where('user_id', auth('web')->id())
        ->where('book_id', $request->book_id)
        ->first();
        $cartqty=$cartitem->quntity +1;

  
    if ($cartqty > $cartitem->book->quantity) {
        return redirect()->back()->with('error','qty is not available');
    }
    $cartitem->quntity=$cartqty;

  $cartitem->save();
        
     
    return redirect()->route('cart.index')->with('success','qty increased');
}

    public function remove(Request $request){
    $request->validate([
        'book_id' => ['required','exists:books,id'],
    ]);

    $cartitem = cart::where('user_id', auth('web')->id())
        ->where('book_id', $request->book_id)
        ->first();
        $cartqty=$cartitem->quntity -1;

  
    if ($cartqty <= 0) {
        return redirect()->back()->with('error','qty is not available');
    }
    $cartitem->quntity=$cartqty;

  $cartitem->save();
        
     
    return redirect()->route('cart.index')->with('success','qty descresed');
}

    public function destroy (string $id){

        
        $cartitem=cart::where('user_id',auth('web')->id())->where('book_id',$id)->first();
        $cartitem->delete();
        return redirect()->route('cart.index')->with('success','qty is deleted');
        
  
    }
}
