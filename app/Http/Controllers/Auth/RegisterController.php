<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class RegisterController extends Controller
{
    public function __construct()
    {
        $this->middleware('guest')->except(['show', 'store']);
    }

    // ✅ Show register form
    public function show()
    {
        return view('auth.register');
    }

    // ✅ Handle registration
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'username' => 'required|string|max:255|unique:users',
            'email' => 'required|email|max:255|unique:users',
            'password' => 'required|min:6|confirmed',
        ]);

        $user = User::create([
            'name' => $request->name,
            'username' => $request->username,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        // ✅ Option 1: Auto login after register
        Auth::login($user);
        return redirect()->route('feed');

        // ❌ If you want manual login instead:
        // return redirect()->route('login');
    }

    protected function redirectTo()
    {
        return '/feed';
    }
}
