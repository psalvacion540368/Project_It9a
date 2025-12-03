<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\Admin; // Assuming you have an Admin model

class AdminController extends Controller
{
    public function showLoginForm()
    {
        return view('admin.index'); // Points to resources/views/admin/index.blade.php
    }

    public function login(Request $request)
    {
        $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ]);

        $credentials = [
            'username' => $request->username,
            'password' => $request->password,
        ];

        // Assuming custom admin guard; adjust if using default
        if (Auth::guard('admin')->attempt($credentials)) {
            return redirect()->intended('/admin/dashboard');
        } else {
            return back()->withErrors(['login' => 'Invalid Details']);
        }
    }

    public function dashboard()
    {
        // Your dashboard logic here
        return view('admin.dashboard');
    }
}
