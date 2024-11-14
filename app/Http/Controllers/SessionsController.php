<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;



class SessionsController extends Controller
{
    public function login(Request $request)
    {
        $request->validate([
            'email'=>'required|email|max:250',
            'password'=>'required|max:250',
        ]);
    if (Auth::attempt($request->only('email','password'),$request->remember)){
        if(Auth::user()->role === 'pelanggan')return redirect('/index');
        return redirect('/Dashboard');
    }
    return back()->with('failed','email atau password salah');
}
    // }
    // public function create()
    // {
    //     return view('session.login-session');
    // }

    // public function store()
    // {
    //     $attributes = request()->validate([
    //         'email'=>'required|email',
    //         'password'=>'required'
    //     ]);

    //     if(Auth::attempt($attributes))
    //     {
    //         session()->regenerate();
    //         return redirect('Dashboard')->with(['success'=>'You are logged in.']);
    //     }
    //     else{

    //         return back()->withErrors(['email'=>'Email or password invalid.']);
    //     }
    // }

    public function logout()
    {

        Auth::logout(Auth::user());
            return redirect('/login');
    }
}
