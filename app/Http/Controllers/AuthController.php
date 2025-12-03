<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str; // Add this line
use Session;
use DB;

class AuthController extends Controller
{
    public function login()
    {
        return view('auth.login');
    }

    public function register()
    {
        return view('auth.register');
    }

    public function showResetForm()
    {
        return view('auth.reset-password');
    }

    public function loginPost(Request $request)
    {
        $request->validate([
            'email' => 'required',
            'password' => 'required'
        ]);

        if (Auth::attempt(['email' => $request->email, 'password' => $request->password])) 
    {
        return redirect()->route('dashboard')->with('success', 'You are now logged in.');
    } else {
        return back()->withErrors(['email' => 'Invalid credentials.']);
    }
    }

    public function registerPost(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users',
            'password' => 'required'
        ]);

        $data['name'] = $request->name;
        $data['email'] = $request->email;
        $data['password'] = Hash::make($request->password);
        return redirect()->route('login')->with("success", "Registration success, Login to access the car rental services.");
    }

    public function logout(){
        Session::flush();
        Auth::logout();
    return redirect('/')->with('success', 'You have been logged out.');
    }

    public function resetPassword(Request $request)
    {
        return view('auth.reset-password');
        $request->validate([
            'email' => 'required|email',
        ]);

        $user = User::where('email', $request->email)->first();

        $newPassword = Str::random(10);
        $user->password = Hash::make($newPassword);
        $user->save();

        if (!$user) {
            return redirect()->back()->withErrors(['email' => 'User not found']);
        }


        DB::table('password_resets')->updateOrInsert(
            ['email' => $user->email],
            ['password' => $user->password, ]
        );
        $data['email'] = $request->email;
        $data['password'] = Hash::make($request->password);

        return redirect()->route('login')->with('success', 'Password reset link sent to your email.');
    }
}
