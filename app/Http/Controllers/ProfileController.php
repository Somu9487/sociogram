<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    // Show a user profile. If no username given, show the authenticated user's profile.
    public function show($username = null)
    {
        // If username is not provided, use the logged-in user's profile.
        if ($username === null) {
            if (!Auth::check()) {
                abort(401); // Not logged in? Return unauthorized
            }
            return redirect()->route('profile.show', Auth::user()->username);
        }

        // Fetch the requested user
        $user = User::where('username', $username)->firstOrFail();

        $posts = $user->posts()->with('media')->latest()->paginate(12);
        $followersCount = $user->followers()->count();
        $followingCount = $user->followings()->count();
        $isFollowing = Auth::check()
            ? Auth::user()->followings()->where('following_id', $user->id)->exists()
            : false;

        return view('Profile.show', compact('user', 'posts', 'followersCount', 'followingCount', 'isFollowing'));
    }

    public function edit()
    {
        return view('Profile.edit', ['user' => Auth::user()]);
    }

    public function update(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'name'      => 'required|string|max:255',
            'bio'       => 'nullable|string|max:150',
            'website'   => 'nullable|url',
            'avatar'    => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $data = $request->only('name', 'bio', 'website', 'is_private');

        if ($request->hasFile('avatar')) {
            if ($user->avatar) {
                Storage::disk('public')->delete($user->avatar);
            }
            $data['avatar'] = $request->file('avatar')->store('avatars', 'public');
        }

        $user->update($data);

        // Redirect to the user's own profile (using the named route 'profile.show')
        return redirect()->route('profile.show', $user->username)
                         ->with('success', 'Profile updated.');
    }

    public function followers($username)
    {
        $user = User::where('username', $username)->firstOrFail();
        $followers = $user->followers()->paginate(20);
        return view('Profile.followers', compact('user', 'followers'));
    }

    public function following($username)
    {
        $user = User::where('username', $username)->firstOrFail();
        $followings = $user->followings()->paginate(20);
        return view('Profile.following', compact('user', 'followings'));
    }

    public function saved()
    {
        $posts = Auth::user()->bookmarks()->with('media')->latest()->paginate(12);
        return view('Profile.saved', compact('posts'));
    }
}
