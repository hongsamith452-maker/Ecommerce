<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

class AdminAuthController extends Controller
{
    public function register(Request $request)
    {
        $request->validate([
            'Name' => 'required',
            'Username' => 'required|unique:users,Username',
            'Password' => 'required|min:6|confirmed'
        ]);

        // Create admin user
        $user = User::create([
            'Name' => $request->Name,
            'Username' => $request->Username,
            'Password' => Hash::make($request->Password),
            'Type' => 'admin'
        ]);

        return redirect()->route('admin.register')
            ->with('success', 'Admin registered successfully!');
    }

    public function login(Request $request)
    {
        $request->validate([
            'Username' => 'required',
            'Password' => 'required'
        ]);

        $user = User::where('Username', $request->Username)->first();

        if (!$user || !Hash::check($request->Password, $user->Password)) {
            return back()->withErrors(['error' => 'Invalid username or password']);
        }

        if ($user->Type !== 'admin') {
            return back()->withErrors(['error' => 'Access denied']);
        }

        // Create login session
        Auth::loginUsingId($user->User_id);

        return redirect()->route('dashboard.products')
            ->with('success', 'Admin login successfully!');
    }
    //function for logout
    public function logout(Request $request)
    {
        Auth::logout(); // Remove user session

        $request->session()->invalidate(); // Invalidate the session
        $request->session()->regenerateToken(); // Regenerate CSRF token

        return redirect()->route('auth.login') // Redirect back to login page
            ->with('success', 'You have been logged out successfully.');
    }

}
