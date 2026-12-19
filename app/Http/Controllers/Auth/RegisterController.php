<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class RegisterController extends Controller
{
    public function create() {
        return view('auth.register');
    }

    public function store(Request $request) {
        $validated = $request->validate([
            'username'=>'required|string|min:3|max:16|unique:users',
            'email'=>'required|email|unique:users',
            'password'=>'required|string|min:8|max:50|confirmed',
        ]);
        $user = User::create([
            'username' => $validated['username'],
            'email' => $validated['email'],
            'password' => $validated['password']
        ]);
        Auth::login($user);
        return redirect('/');   
        
    }
}