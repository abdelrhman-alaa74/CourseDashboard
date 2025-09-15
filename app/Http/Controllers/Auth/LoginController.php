<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function loginIndex(){
        return view('login.login');
    }
    public function registerIndex(){
        return view('login.register');
    }
    public function login(Request $request){
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string|min:8|max:32'
        ]);

        if(!Auth::attempt($credentials)){
            return back()->withErrors([
                'email' => 'The provided credentials do not match our records.',
            ]);
        }
        if(Auth::user()->role === 'admin'){
            return redirect()->route('user.dashboard');
        }
        if(Auth::user()->role === 'user'){
            return redirect()->route('student.index');
        }
    }
    public function create(Request $request){
        $validated = $request->validate([
            'name'=> 'required|string|max:255',
            'email'=> 'required|string|email|max:255|unique:users,email',
            'password'=> 'required|string|min:8|max:32'
        ]);
        $validated['password'] = bcrypt($validated['password']);
        $user = User::create($validated);
        return redirect()->route('login')->with('success', 'User registered successfully. Please login.');
    }

    public function logout(){
        Auth::logout();
        return redirect()->route('loginIndex');
    }
}
