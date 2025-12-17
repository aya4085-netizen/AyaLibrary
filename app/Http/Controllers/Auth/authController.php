<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use App\Models\User;
use Hash;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class authController extends Controller
{
    public function adminLogin(){
        return view("Auth.admin");
    }
    public function adminCheckLogin(Request $request){
        $credential=$request->validate([
            "email"=>["required","email"],
            "password"=>["required"]
        ]);
        $admin=Admin::where('email',$credential['email'])->first();
        if($admin && Hash::check($credential['password'],$admin->password)) {
    Auth::guard('admin')->login($admin);
    return redirect(route('dashboard.index'))->with('success','Login Successfully');
}

        return redirect()->back()->with('error','invalid email or password');
       
    }

    public function logout (Request $request){
        $gurads=['admin','web'];
        foreach ($gurads as $gurad ){
            if(Auth::guard($gurad)->check()){
                Auth::guard($gurad)->logout();
            }

        }
        $request->session()->invalidate();
        $request->session()->regenerate();
        return redirect('/');
    }

    public function register (){
        return view('Auth.userRe');
    }

    public function userCheckregister (Request $request){
        $request->validate([
           'name'=>['required'],
            "email"=>["required","email"],
            "password"=>["required"]

        ]);
        User::create([
            'name'=>$request->name,
            'email'=>$request->email,
            'password' => Hash::make($request->password)
        ]);
      return redirect()->route('home')
                 ->with('success', 'you can login');


    }

     public function userinLogin(){
        return view("Auth.user");
    }
    public function userCheckLogin(Request $request){
        $credential=$request->validate([
            "email"=>["required","email"],
            "password"=>["required"]
        ]);
        $user=User::where('email',$credential['email'])->first();
        if($user && Hash::check($credential['password'],$user->password)) {
        Auth::guard('web')->login($user);
        return redirect(route('user.books.index'))->with('success','Login Successfully');
    }

        return redirect()->back()->with('error','invalid email or password');
       
    }


    
}
