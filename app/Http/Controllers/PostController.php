<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\PostMedia;
use App\Models\Hashtag;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;

class PostController extends Controller
{
    public function create()
    {
        return view('Post.create');
    }

    public function store(Request $request)
    {
        // ── Validate ───────────────────────────────────────────
        $validated = $request->validate([
            'media'            => 'required|array|min:1',
            'media.*'          => 'required|file|mimes:jpg,jpeg,png,gif,webp,mp4,mov,avi|max:51200',
            'caption'          => 'nullable|string|max:2200',
            'location'         => 'nullable|string|max:100',
            'disable_comments' => 'nullable',
            'hide_like_count'  => 'nullable',
        ], [
            'media.required'   => 'Please select at least one photo or video.',
            'media.*.mimes'    => 'Only JPG, PNG, GIF, WEBP, MP4, MOV files are allowed.',
            'media.*.max'      => 'Each file must be under 50MB.',
        ]);

        // ── Ensure storage directory exists ────────────────────
        Storage::disk('public')->makeDirectory('posts');

        // ── Create post record ─────────────────────────────────
        $files     = $request->file('media');
        $fileCount = count($files);

        $post = Post::create([
            'user_id'          => auth()->id(),
            'caption'          => $request->caption,
            'location'         => $request->location,
            'type'             => $fileCount > 1 ? 'carousel' : 'image',
            'disable_comments' => $request->has('disable_comments') ? 1 : 0,
            'hide_like_count'  => $request->has('hide_like_count')  ? 1 : 0,
            // 'views_count' => 0 → removed until column exists in DB
        ]);

        // ── Store each media file ──────────────────────────────
        foreach ($files as $index => $file) {
            $ext      = strtolower($file->getClientOriginalExtension());
            $filename = time() . '_' . $index . '_' . uniqid() . '.' . $ext;

            // Store in storage/app/public/posts/
            $file->storeAs('posts', $filename, 'public');

            PostMedia::create([
                'post_id' => $post->id,
                'path'    => $filename,
                'type'    => in_array($ext, ['mp4','mov','avi']) ? 'video' : 'image',
                'order'   => $index,
            ]);
        }

        // ── Extract hashtags from caption ──────────────────────
        if ($request->filled('caption')) {
            preg_match_all('/#([a-zA-Z0-9_]+)/', $request->caption, $matches);
            foreach (array_unique($matches[1]) as $tagName) {
                $tag = Hashtag::firstOrCreate(
                    ['name' => strtolower($tagName)],
                    ['posts_count' => 0]
                );
                $tag->increment('posts_count');
                $post->hashtags()->syncWithoutDetaching([$tag->id]);
            }
        }

        return redirect()
            ->route('Post.show', $post->id)
            ->with('success', '🎉 Post shared successfully!');
    }

    public function show(Post $post)
    {
        $post->load([
            'user',
            'media',
            'comments' => fn($q) => $q->whereNull('parent_id')
                                      ->with(['user','replies.user','likes'])
                                      ->latest(),
            // 'taggedUsers' → removed (relationship not defined)
            'likes',
        ]);

        // $post->increment('views_count'); → removed until column exists

        $user = auth()->user();                    // ← Pass logged-in user to view
        return view('Post.show', compact('post', 'user'));
    }

    public function destroy(Post $post)
    {
        abort_if($post->user_id !== auth()->id(), 403, 'Unauthorized');

        // Delete media files from storage
        foreach ($post->media as $media) {
            if (!str_starts_with($media->path, 'http')) {
                Storage::disk('public')->delete('posts/' . $media->path);
            }
        }

        $post->delete();

        return redirect()->route('feed')->with('success', 'Post deleted.');
    }

    public function like(Post $post)
    {
        $user     = auth()->user();
        $existing = $post->likes()->where('user_id', $user->id)->first();

        if ($existing) {
            $existing->delete();
            $liked = false;
        } else {
            $post->likes()->create(['user_id' => $user->id]);
            $liked = true;

            if ($post->user_id !== $user->id) {
                try {
                    $post->user->notify(new \App\Notifications\PostLiked($post, $user));
                } catch (\Exception $e) {
                    Log::warning('Notification failed: ' . $e->getMessage());
                }
            }
        }

        return response()->json([
            'liked' => $liked,
            'count' => $post->likes()->count(),
        ]);
    }

    public function bookmark(Post $post)
    {
        $user   = auth()->user();
        $exists = $user->bookmarks()->where('post_id', $post->id)->exists();

        if ($exists) {
            $user->bookmarks()->detach($post->id);
        } else {
            $user->bookmarks()->attach($post->id);
        }

        return response()->json(['saved' => !$exists]);
    }
}
