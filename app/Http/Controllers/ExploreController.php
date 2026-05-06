<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\User;
use App\Models\Hashtag;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Routing\Controller as BaseController; // Laravel 11+ Fix

class ExploreController extends BaseController
{
    public function __construct()
    {
        // Explore sab dekh sakte hain, lekin search aur suggestions ke liye login zaroori hai
        $this->middleware('auth')->except(['index', 'search', 'hashtag']);
    }

    public function index()
    {
        $userId = Auth::id();

        // ✅ FIX: Privacy Scope use karein taaki private/blocked posts na dikhein
        // Humne Post model mein 'visibleTo' scope banaya tha uska use karein
        $posts = Post::visibleTo(Auth::user())
            ->with(['media', 'user'])
            ->latest()
            ->paginate(30);

        $trendingHashtags = Hashtag::withCount('posts')
            ->orderBy('posts_count', 'desc')
            ->limit(10)
            ->get();

        // Suggested users logic (Jo aap follow nahi karte)
        $suggestedUsers = User::where('id', '!=', $userId)
            ->when($userId, function ($query) use ($userId) {
                $query->whereDoesntHave('followers', function ($q) use ($userId) {
                    $q->where('follower_id', $userId);
                });
            })
            ->inRandomOrder()
            ->limit(5)
            ->get();

        return view('explore.index', compact('posts', 'trendingHashtags', 'suggestedUsers'));
    }

    public function search(Request $request)
    {
        $query = $request->get('q');

        // Validation fix
        if (!$query || strlen(trim($query)) < 2) {
            return $request->ajax()
                ? response()->json(['users' => [], 'posts' => [], 'hashtags' => []])
                : redirect()->route('explore');
        }

        // Users search
        $users = User::where('username', 'LIKE', "%{$query}%")
            ->orWhere('name', 'LIKE', "%{$query}%")
            ->limit(10)
            ->get(['id', 'username', 'name', 'avatar']); // Performance fix: only select needed columns

        // Posts search (Sirf wahi jo visible hon)
        $posts = Post::visibleTo(Auth::user())
            ->where('caption', 'LIKE', "%{$query}%")
            ->with(['media', 'user'])
            ->limit(20)
            ->get();

        $hashtags = Hashtag::where('name', 'LIKE', "%{$query}%")
            ->withCount('posts')
            ->limit(10)
            ->get();

        if ($request->ajax()) {
            return response()->json(compact('users', 'posts', 'hashtags'));
        }

        return view('explore.search', compact('users', 'posts', 'hashtags', 'query'));
    }

    public function hashtag($name)
    {
        // Hashtag model check
        $tag = Hashtag::where('name', str_replace('#', '', $name))->firstOrFail();

        $posts = $tag->posts()
            ->visibleTo(Auth::user()) // Privacy check
            ->with(['media', 'user'])
            ->latest()
            ->paginate(30);

        return view('explore.hashtag', compact('tag', 'posts'));
    }

    public function searchUsers(Request $request)
    {
        $query = $request->get('q');

        $users = User::where('username', 'LIKE', "%{$query}%")
                    ->orWhere('name', 'LIKE', "%{$query}%")
                    ->paginate(20);

        if ($request->ajax()) {
            // View check: Ensure partials/user-list.blade.php exists
            $html = view('explore.partials.user-list', compact('users'))->render();
            return response()->json(['html' => $html]);
        }

        return view('explore.users', compact('users'));
    }
}
