<?php

namespace App\Http\Controllers;

use App\Models\Story;
use App\Models\StoryView;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class StoryController extends Controller
{
    public function store(Request $request)
    {
        $request->validate(['media' => 'required|file|mimes:jpg,jpeg,png,mp4|max:20480']);
        $path = $request->file('media')->store('stories', 'public');
        Story::create([
            'user_id' => Auth::id(),
            'media_path' => $path,
            'type' => str_starts_with($request->file('media')->getMimeType(), 'video') ? 'video' : 'image',
            'expires_at' => now()->addDay(),
        ]);
        return back();
    }

    public function show(User $user)
    {
        $stories = Story::where('user_id', $user->id)->where('expires_at', '>', now())->get();
        return view('stories.show', compact('stories', 'user'));
    }

    public function view(Story $story)
    {
        StoryView::firstOrCreate(['story_id' => $story->id, 'user_id' => Auth::id()]);
        return response()->json(['status' => 'ok']);
    }
}
