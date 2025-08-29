<?php

namespace App\Http\Controllers;
use App\Models\User;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
class LoginController extends Controller
{
    public function login(){
        return view('login.login');
    }


    public function check(Request $request){
            $request->validate([
            'email' => 'required',
            'password' => 'required',
        ]);
        $credentials = $request->only('email', 'password');
        if (Auth::attempt($credentials)) {
            return redirect()->intended(route('user.dashboard'))
                     ->withSuccess('You have Successfully loggedin');
        }
        return redirect()->route("user.login")->withSuccess('Oppes! You have entered invalid credentials');
    }

    public function dashboard(){
        return view('dashboard');
    }
}
