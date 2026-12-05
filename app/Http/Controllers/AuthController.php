<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function reg(Request $request){
        $validate = $request->validate([
            "name" => "string|required|min:5",
            "email" => "email|required|min:5|unique:users,email",
            "password" => "string|required|min:8",
        ]);

        $user = User::create($validate);
        Auth::login($user);
        return redirect('/');
    }
    public function auth(Request $request){
        $validate = $request->validate([
            "email" => "email|required",
            "password" => "string|required",
        ]);

        if(Auth::attempt($validate)){
            return redirect('/');
        }
        return back();
    }

    public function logout(){
        Auth::logout();
        return redirect('/');
    }
}
