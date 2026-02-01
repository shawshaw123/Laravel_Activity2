<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Hash;

class ProfileController extends Controller
{
    // Part 5: Step 3 - Profile Controller Logic: show authenticated user profile
    public function show()
    {
        // View authenticated user profile using Session-based User ID
        $user = User::find(Session::get('user_id'));
        return view('profile.show', compact('user'));
    }

    // Part 5: Step 3 - Profile Controller Logic: update profile
    public function update(Request $request)
    {
        $user = User::find(Session::get('user_id'));
        
        // Validation for Name and Email
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'password' => 'nullable|min:6|confirmed' // Optional password update
        ]);

        // Edit user name and email
        $user->name = $request->name;
        $user->email = $request->email;
        
        // Apply Password Hashing to new password if provided
        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }
        
        $user->save();

        return back()->with('success', 'Profile updated successfully');
    }
}
