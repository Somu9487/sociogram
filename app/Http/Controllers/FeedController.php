<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\Story;
use App\Models\User;

class FeedController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        // IDs of accepted follows + own ID
        $followingIds = $user->following()
            ->wherePivot('status', 'accepted')
            ->pluck('users.id')
            ->push($user->id)
            ->unique()
            ->values();

        // Feed posts
        $posts = Post::with([
                'user',
                'media',
                'likes',
                'comments' => fn($q) => $q->whereNull('parent_id')
                    ->with('user')->latest()->limit(2),
            ])
            ->whereIn('user_id', $followingIds)
            ->latest()
            ->paginate(12);

        // Stories
        $stories = Story::with(['user','views'])
            ->whereIn('user_id', $followingIds)
            ->where('expires_at', '>', now())
            ->where('is_highlight', false)
            ->latest()
            ->get()
            ->groupBy('user_id');

        // Suggested users
        $suggested = User::whereNotIn('id', $followingIds)
            ->where('id', '!=', $user->id)
            ->inRandomOrder()
            ->limit(5)
            ->get();

        return view('feed.index', compact('posts', 'stories', 'suggested'));
    }
}
