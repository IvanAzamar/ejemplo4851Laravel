<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User3;

class AuthController extends Controller
{

    public function showlogin(){
        return view('login');
    }

    public function login(Request $request){
        $user=User3::where('username',$request->username)->first();
    
        if($user && $user->password === $request->password){
        session(['user_id'=>$user->id]);
        return redirect('/dashboard');
    }else{
        return back()->with('error','usuario o contraseña incorrectos');
    }
    }

    public function dashboard(){
if(!session()->has('user_id')){
    return redirect('/login');
}else{
    return view('dashboard');
}
    }

    public function logout(){
        session()->forget('user_id');
        return redirect('/login');
    }
}
