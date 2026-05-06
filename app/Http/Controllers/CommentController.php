<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;

class CommentController extends Controller
{
    public function store(Request $request, Post $post)
    {
        $validated = $request->validate([
            'body'      => 'required|string|max:1000',
            'parent_id' => 'nullable|exists:comments,id',  // <-- validate parent exists
        ]);

        $comment = $post->comments()->create([
            'user_id'   => Auth::id(),
            'body'      => $validated['body'],
            'parent_id' => $validated['parent_id'] ?? null,
        ]);

        // Load the user relationship so the view can use e.g. $comment->user->username
        $comment->load('user');

        // Modern way to detect AJAX
        if ($request->wantsJson()) {
            // Return JSON with the rendered HTML – cleaner for frontend
            return response()->json([
                'html' => view('components.comment', compact('comment'))->render(),
            ]);
        }

        return back()->with('success', 'Comment added.');
    }

    public function destroy(Comment $comment)
    {
        Gate::authorize('delete', $comment); // requires a CommentPolicy

        $comment->delete();

        if (request()->wantsJson()) {
            return response()->json(['message' => 'Comment deleted.']);
        }

        return back()->with('success', 'Comment deleted.');
    }
}
