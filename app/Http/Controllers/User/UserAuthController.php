<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class UserAuthController extends Controller
{
    // User Register
    public function register(Request $request)
    {
        $request->validate([
            'Name' => 'required',
            'Username' => 'required|unique:users,Username',
            'Password' => 'required|min:6|confirmed' // expects Password_confirmation field
        ]);

        // Insert user into DB
        $userId = DB::table('users')->insertGetId([
            'Name' => $request->Name,
            'Username' => $request->Username,
            'Password' => Hash::make($request->Password),
            'Type' => 'customer'
        ]);

        // Fetch inserted user
        $user = DB::table('users')->where('User_id', $userId)->first();

        // return response()->json([
        //     'message' => 'User registered successfully',
        //     'user' => $user
        // ]);
        return redirect('/Auth/register')->with('success', 'User registered successfully!');
    }

    public function edit($id)
    {
        $userEdit = DB::table('users')->where('User_id', $id)->first();
        $users = DB::table('users')->get();
        $totalItems = $users->count();
        $totalAmount = DB::table('order_details')->selectRaw('SUM(Quantity * Price) as total_amount')->value('total_amount');

        return view('dashboard.show_user', compact('userEdit', 'users', 'totalItems', 'totalAmount'));
    }


    // User Login
    public function login(Request $request)
    {
        $request->validate([
            'Username' => 'required',
            'Password' => 'required'
        ]);

        // Find user in DB
        $user = DB::table('users')->where('Username', $request->Username)->first();

        if (!$user || !Hash::check($request->Password, $user->Password)) {
            return back()->withErrors(['error' => 'Invalid username or password']);
        }

        if (($user->Type ?? null) !== 'customer') {
            return redirect()->route('admin.login')->withErrors(['error' => 'Access denied: please use admin login']);
        }

        Auth::loginUsingId($user->User_id);

        return redirect()->route('customer.index')->with('success', 'Login successful');
    }

    public function showUser()
    {
        $users = DB::table('users')->get();
        $totalItems = $users->count();
        $totalAmount = DB::table('order_details')->selectRaw('SUM(Quantity * Price) as total_amount')->value('total_amount');

        return view('dashboard.show_user', compact('users', 'totalItems', 'totalAmount'));
    }
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('auth.login')->with('success', 'Logged out successfully');
    }
    // Update user (admin)
    public function update(Request $request, $id)
    {
        $request->validate([
            'Name' => 'required',
            'Username' => 'required|unique:users,Username,' . $id . ',User_id',
            'Password' => 'nullable|min:6',
            'Type' => 'nullable|in:admin,customer'
        ]);

        $data = [
            'Name' => $request->Name,
            'Username' => $request->Username,
        ];

        if ($request->Password) {
            $data['Password'] = Hash::make($request->Password);
        }
        if ($request->filled('Type')) {
            $data['Type'] = $request->Type;
        }

        DB::table('users')->where('User_id', $id)->update($data);
        return redirect()->route('dashboard.users')->with('success', 'User updated successfully!');
    }
    // Delete user (admin)
    public function delete($id)
    {
        DB::table('users')->where('User_id', $id)->delete();
        return redirect()->route('dashboard.users')->with('success', 'User deleted successfully!');
    }
}
