<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\cart;
use App\Models\order;
use App\Models\orderitem;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index(){
        $orders=order::where('user_id',auth('web')->id())->with('book')->get();
        return view('',compact('orders'));
    }

    public function show(order $order){
        $myorder=$order->with('orderItems')->get();
        
        return view('',compact('myorder'));
    }
    public function store(Request $request){
        $input=$request->validate([
            'phoneNumber'=>['required'],
            'location'=>['required'],
            'note'=>['nullable']
            
        ]);
        $order=order::latest()->first();
        if(!$order){
            $orderId=1;
        }
        else{
            $orderId=$order->id +1;

        }
        $cartItem=cart::where('user_id',auth('web')->id())->get();
        $total=0;
        foreach($cartItem as $item){
            orderitem::create([
                'order_id'=>$orderId,
                'book_id'=>$item->bookId,
                'quantity'=>$item->quantity,
            ]);
            $total=$total + $item->total;
            $item->decrease();
            $item->delete();
        }
        order::create([
        'user_id'=>auth('web')->id(),
        'phoneNumber'=>$input['phoneNumber'],
        'location'=>$input['location'],
        'total'=>$total,
        'note'=>$input['note'] ?? null,

        ]);

        return redirect()->route('')->with('success','your order is created successfully');
    }
}
