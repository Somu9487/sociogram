<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class FollowController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    // Follow a user
    public function store(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
        ]);

        $userToFollow = User::findOrFail($request->user_id);
        $currentUser = Auth::user();

        // Prevent self‑follow
        if ($currentUser->id === $userToFollow->id) {
            return back()->with('error', 'You cannot follow yourself.');
        }

        // Attach without detaching existing follows
        $currentUser->following()->syncWithoutDetaching([$userToFollow->id]);

        // Optional: log activity
        // $this->logActivity('follow', 'started following ' . $userToFollow->username);

        return back()->with('success', 'You are now following ' . $userToFollow->username . '.');
    }

    // Unfollow a user
    public function destroy(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
        ]);

        $userToUnfollow = User::findOrFail($request->user_id);
        Auth::user()->following()->detach($userToUnfollow->id);

        return back()->with('success', 'You unfollowed ' . $userToUnfollow->username . '.');
    }
}
