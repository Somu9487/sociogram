<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    // ================= VIEW =================

    public function showLogin()
    {
        return view('auth.login');
    }

    public function showRegister()
    {
        return view('auth.register');
    }

    // ================= REGISTER =================

    public function register(Request $request)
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
            'password' => Hash::make($request->password), // ✅ hash important
        ]);

        Auth::login($user);

        return redirect()->route('feed');
    }

    // ================= LOGIN =================

    public function login(Request $request)
    {
        $request->validate([
            'login' => 'required|string',
            'password' => 'required|string',
        ]);

        $login = trim($request->input('login'));

        // 🔥 detect email or username
        $field = filter_var($login, FILTER_VALIDATE_EMAIL) ? 'email' : 'username';

        // 🔥 attempt login
        if (Auth::attempt([
            $field => $login,
            'password' => $request->password
        ])) {

            $request->session()->regenerate(); // ✅ security

            return redirect()->intended(route('feed'));
        }

        return back()->withErrors([
            'login' => 'Invalid username/email or password'
        ])->withInput();
    }

    // ================= LOGOUT =================

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
    // In AuthController.php

public function editProfile()
{
    return view('Profile.edit', [
        'user' => auth()->user(),
    ]);
}

public function updateProfile(Request $request)
{
    // validation and update logic here
    $user = auth()->user();
    $user->update($request->only('name', 'email', 'bio' /* etc */));

    return redirect()->route('Profile.show')->with('status', 'Profile updated!');
}
}
