<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;

// AuthController manually handles user authentication without using scaffolding
class AuthController extends Controller
{
    // Part 7: Required View - auth/register.blade.php
    public function showRegister()
    {
        return view('auth.register');
    }

    // Part 3: Registration Logic (Manual Coding)
    public function register(Request $request)
    {
        // 1. Validate Input
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:6|confirmed'
        ]);

        // 2. Create User and apply Password Hashing
        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password) // Password Hashing
        ]);

        return redirect('/login')->with('success', 'Registration successful! Please login.');
    }

    // Part 7: Required View - auth/login.blade.php
    public function showLogin()
    {
        return view('auth.login');
    }

    // Part 3: Login Logic (Manual Coding)
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        // 3. Find user and verify password manually
        $user = User::where('email', $request->email)->first();

        // 4. Session-based authentication
        if ($user && Hash::check($request->password, $user->password)) {
            Session::put('user_id', $user->id); // Put User ID in Session
            return redirect('/tasks')->with('success', 'Login successful!');
        }

        return back()->with('error', 'Invalid credentials');
    }

    // Part 3: Logout Logic (Manual Coding)
    public function logout()
    {
        Session::forget('user_id'); // Clear Session-based authentication
        return redirect('/login')->with('success', 'Logged out successfully');
    }
}
